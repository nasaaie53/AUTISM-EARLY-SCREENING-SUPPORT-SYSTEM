<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\BehaviourLog;
use App\Models\Child;
use App\Models\ObservationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BehaviourMonitoringController extends Controller
{
    private function logs()
    {
        return BehaviourLog::with(['child', 'observations'])
            ->where('parentID', auth()->id());
    }

    public function index(Request $request): View
    {
        $children = Child::where('parent_id', auth()->id())
            ->orderBy('name')
            ->get();

        $logs = $this->logs()
            ->when($request->filled('childID'), fn ($q) =>
                $q->where('childID', $request->integer('childID'))
            )
            ->when($request->filled('type'), fn ($q) =>
                $q->where('logType', (string) $request->string('type'))
            )
            ->latest('logDate')
            ->latest('logTime')
            ->paginate(10)
            ->withQueryString();

        $allLogs = $this->logs()->get();

        $moodAverage = round((float) $allLogs->avg('moodRating'), 1);

        $incidentCount = $allLogs
            ->whereIn('logType', ['Meltdown', 'Tantrum'])
            ->count();

        $moodCounts = $allLogs
            ->groupBy(fn ($log) => $log->logDate->format('Y-m'))
            ->map(fn ($items) => round($items->avg('moodRating'), 1));

        $possibleTriggers = $allLogs
            ->flatMap(fn ($log) => $log->observations)
            ->flatMap(fn ($observation) =>
                $observation->environmentalAntecedent ?? []
            )
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(5);

        return view('behaviour-monitoring.index', compact(
            'children',
            'logs',
            'moodAverage',
            'incidentCount',
            'moodCounts',
            'possibleTriggers'
        ));
    }

    public function createDaily(): View
    {
        $children = Child::where('parent_id', auth()->id())
            ->orderBy('name')
            ->get();

        abort_if(
            $children->isEmpty(),
            403,
            'Add a child profile before creating a daily observation.'
        );

        return view('behaviour-monitoring.daily-create', compact('children'));
    }

    public function createIncident(): View
    {
        $children = Child::where('parent_id', auth()->id())
            ->orderBy('name')
            ->get();

        abort_if(
            $children->isEmpty(),
            403,
            'Add a child profile before creating an incident log.'
        );

        return view('behaviour-monitoring.incident-create', compact('children'));
    }

    public function storeDaily(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'childID' => [
                'required',
                'integer',
                Rule::exists('children', 'id')
                    ->where('parent_id', auth()->id()),
            ],
            'logDate' => ['required', 'date'],
            'logTime' => ['required', 'date_format:H:i'],
            'mood' => ['required', 'in:Good,Neutral,Difficult'],
            'notes' => ['nullable', 'string', 'max:500'],

            'observations' => ['required', 'array'],
            'observations.*.developmentArea' => ['required', 'string', 'max:100'],
            'observations.*.observedBehaviour' => ['nullable', 'array'],
            'observations.*.observedBehaviour.*' => ['required', 'string', 'max:100'],
            'observations.*.environmentalAntecedent' => ['nullable', 'array'],
            'observations.*.environmentalAntecedent.*' => ['string', 'max:100'],
            'observations.*.reaction' => ['nullable', 'array'],
            'observations.*.reaction.*' => ['string', 'max:100'],
            'evidence' => ['nullable', 'array'],
            'evidence.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $data['observations'] = array_values(array_filter(
            $data['observations'],
            fn ($item) => !empty($item['observedBehaviour'])
        ));

        if (empty($data['observations'])) {
            return back()
                ->withErrors([
                    'observations' => 'Please select at least one behaviour.',
                ])
                ->withInput();
        }

        $child = Child::where('parent_id', auth()->id())
            ->where('id', $data['childID'])
            ->firstOrFail();

        $moodRating = match ($data['mood']) {
            'Good' => 5,
            'Neutral' => 3,
            'Difficult' => 1,
        };

        $log = BehaviourLog::create([
            'parentID' => auth()->id(),
            'childID' => $child->id,
            'logName' => 'Daily Behaviour Observation',
            'logDate' => $data['logDate'],
            'logTime' => $data['logTime'],
            'logType' => 'Other',
            'moodRating' => $moodRating,
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($data['observations'] as $item) {
            $log->observations()->create([
                'developmentArea' => $item['developmentArea'],
                'observedBehaviour' => $item['observedBehaviour'],
                'environmentalAntecedent' => $item['environmentalAntecedent'] ?? null,
                'reaction' => $item['reaction'] ?? null,
                'durationMinutes' => null,
                'intensityLevel' => 'Not applicable',
                'evidenceFile' => null,
            ]);
        }

        $files = [];

        foreach (($data['evidence'] ?? []) as $file) {
            $files[] = $file->store(
                'behaviour-evidence/' . $log->logID,
                'public'
            );
        }

        if (!empty($files) && $log->observations()->exists()) {
            $log->observations()->first()->update([
                'evidenceFile' => $files,
            ]);
        }

        return to_route('behavior.index')
            ->with('status', 'Daily behaviour observation saved successfully.');
    }

    public function storeIncident(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'childID' => [
                'required',
                'integer',
                Rule::exists('children', 'id')
                    ->where('parent_id', auth()->id()),
            ],
            'incidentType' => ['required', 'in:Meltdown,Tantrum'],
            'logDate' => ['required', 'date'],
            'logTime' => ['required', 'date_format:H:i'],
            'triggers' => ['nullable', 'array'],
            'triggers.*' => ['string', 'max:100'],
            'observedBehaviours' => ['required', 'array', 'min:1'],
            'observedBehaviours.*' => ['required', 'string', 'max:100'],
            'severity' => ['required', 'in:Low,Moderate,High'],
            'durationMinutes' => ['required', 'integer', 'min:0'],
            'reactions' => ['nullable', 'array'],
            'reactions.*' => ['string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'evidence' => ['nullable', 'array'],
            'evidence.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $child = Child::where('parent_id', auth()->id())
            ->where('id', $data['childID'])
            ->firstOrFail();

        $log = BehaviourLog::create([
            'parentID' => auth()->id(),
            'childID' => $child->id,
            'logName' => $data['incidentType'] . ' Incident',
            'logDate' => $data['logDate'],
            'logTime' => $data['logTime'],
            'logType' => $data['incidentType'],
            'moodRating' => 3,
            'notes' => $data['description'] ?? null,
        ]);

        $files = [];

        foreach (($data['evidence'] ?? []) as $file) {
            $files[] = $file->store(
                'behaviour-evidence/' . $log->logID,
                'public'
            );
        }

        $log->observations()->create([
            'developmentArea' => 'Incident',
            'observedBehaviour' => $data['observedBehaviours'],
            'environmentalAntecedent' => $data['triggers'] ?? null,
            'durationMinutes' => $data['durationMinutes'],
            'intensityLevel' => $data['severity'],
            'reaction' => $data['reactions'] ?? null,
            'evidenceFile' => $files ?: null,
        ]);

        return to_route('behavior.index')
            ->with('status', 'Incident log saved successfully.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'childID' => [
                'required',
                'integer',
                Rule::exists('children', 'id')
                    ->where('parent_id', auth()->id()),
            ],
            'logName' => ['required', 'string', 'max:100'],
            'logDate' => ['required', 'date'],
            'logTime' => ['required', 'date_format:H:i'],
            'logType' => ['required', 'in:Tantrum,Meltdown,Other'],
            'moodRating' => ['required', 'integer', 'between:1,5'],
            'notes' => ['nullable', 'string', 'max:500'],
            'observations' => ['required', 'array', 'min:1'],
            'observations.*.developmentArea' => ['required', 'string', 'max:100'],
            'observations.*.observedBehaviour' => ['required', 'string', 'max:500'],
            'observations.*.environmentalAntecedent' => ['nullable', 'string', 'max:500'],
            'observations.*.durationMinutes' => ['nullable', 'integer', 'min:0'],
            'observations.*.intensityLevel' => ['required', 'in:Low,Moderate,High'],
            'observations.*.reaction' => ['nullable', 'string', 'max:500'],
            'observations.*.evidence' => ['nullable', 'array'],
            'observations.*.evidence.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $child = Child::where('parent_id', auth()->id())
            ->where('id', $data['childID'])
            ->firstOrFail();

        $log = BehaviourLog::create([
            'parentID' => auth()->id(),
            'childID' => $child->id,
            'logName' => $data['logName'],
            'logDate' => $data['logDate'],
            'logTime' => $data['logTime'],
            'logType' => $data['logType'],
            'moodRating' => $data['moodRating'],
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($data['observations'] as $item) {
            $files = [];

            foreach (($item['evidence'] ?? []) as $file) {
                $files[] = $file->store(
                    'behaviour-evidence/' . $log->logID,
                    'public'
                );
            }

            $log->observations()->create([
                'developmentArea' => $item['developmentArea'],
                'observedBehaviour' => [$item['observedBehaviour']],
                'environmentalAntecedent' => !empty($item['environmentalAntecedent'])
                    ? [$item['environmentalAntecedent']] : null,
                'durationMinutes' => $item['durationMinutes'] ?? null,
                'intensityLevel' => $item['intensityLevel'],
                'reaction' => !empty($item['reaction']) ? [$item['reaction']] : null,
                'evidenceFile' => $files ?: null,
            ]);
        }

        return to_route('behavior.index')
            ->with('status', 'Behaviour record saved successfully.');
    }

    public function show(BehaviourLog $behaviourLog): View
    {
        $this->authorizeLog($behaviourLog);
        $behaviourLog->load(['child', 'observations']);

        return view('behaviour-monitoring.show', compact('behaviourLog'));
    }

    public function edit(BehaviourLog $behaviourLog): View
    {
        $this->authorizeLog($behaviourLog);
        $behaviourLog->load('observations');

        $children = Child::where('parent_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('behaviour-monitoring.edit', compact('behaviourLog', 'children'));
    }

    public function update(Request $request, BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);

        $data = $request->validate([
            'logName' => ['required', 'string', 'max:100'],
            'logDate' => ['required', 'date'],
            'logTime' => ['required', 'date_format:H:i'],
            'logType' => ['required', 'in:Tantrum,Meltdown,Other'],
            'moodRating' => ['required', 'integer', 'between:1,5'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $behaviourLog->update($data);

        return to_route('behavior.show', $behaviourLog)
            ->with('status', 'Behaviour record updated.');
    }

    public function destroy(BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);

        foreach ($behaviourLog->observations as $observation) {
            foreach (($observation->evidenceFile ?? []) as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $behaviourLog->delete();

        return to_route('behavior.index')
            ->with('status', 'Behaviour record deleted.');
    }

    public function addObservation(Request $request, BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);

        $data = $request->validate([
            'developmentArea' => ['required', 'string', 'max:100'],
            'observedBehaviour' => ['required', 'string', 'max:500'],
            'environmentalAntecedent' => ['nullable', 'string', 'max:500'],
            'durationMinutes' => ['nullable', 'integer', 'min:0'],
            'intensityLevel' => ['required', 'in:Low,Moderate,High'],
            'reaction' => ['nullable', 'string', 'max:500'],
            'evidence.*' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $files = [];

        foreach (($request->file('evidence') ?? []) as $file) {
            $files[] = $file->store(
                'behaviour-evidence/' . $behaviourLog->logID,
                'public'
            );
        }

        $behaviourLog->observations()->create([
            'developmentArea' => $data['developmentArea'],
            'observedBehaviour' => [$data['observedBehaviour']],
            'environmentalAntecedent' => !empty($data['environmentalAntecedent'])
                ? [$data['environmentalAntecedent']] : null,
            'durationMinutes' => $data['durationMinutes'] ?? null,
            'intensityLevel' => $data['intensityLevel'],
            'reaction' => !empty($data['reaction']) ? [$data['reaction']] : null,
            'evidenceFile' => $files ?: null,
        ]);

        return back()->with('status', 'Observation added.');
    }

    public function deleteObservation(
        BehaviourLog $behaviourLog,
        ObservationLog $observation
    ): RedirectResponse {
        $this->authorizeLog($behaviourLog);

        abort_unless(
            (int) $observation->logID === (int) $behaviourLog->logID,
            404
        );

        foreach (($observation->evidenceFile ?? []) as $path) {
            Storage::disk('public')->delete($path);
        }

        $observation->delete();

        return back()->with('status', 'Observation deleted.');
    }

    private function authorizeLog(BehaviourLog $log): void
    {
        abort_unless(
            (int) $log->parentID === (int) auth()->id(),
            403
        );
    }
}
