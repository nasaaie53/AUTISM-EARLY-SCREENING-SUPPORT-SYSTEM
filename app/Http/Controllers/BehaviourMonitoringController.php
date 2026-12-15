<?php

namespace App\Http\Controllers;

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
        $children = Child::where('parentID', auth()->id())->orderBy('childName')->get();
        $logs = $this->logs()
            ->when($request->filled('childID'), fn ($q) => $q->where('childID', $request->integer('childID')))
            ->when($request->filled('type'), fn ($q) => $q->where('logType', (string) $request->string('type')))
            ->latest('logDate')->latest('logTime')->paginate(10)->withQueryString();

        $allLogs = $this->logs()->get();
        $moodAverage = round((float) $allLogs->avg('moodRating'), 1);
        $incidentCount = $allLogs->whereIn('logType', ['Meltdown', 'Tantrum'])->count();
        $moodCounts = $allLogs->groupBy(fn ($log) => $log->logDate->format('Y-m'))->map(fn ($items) => round($items->avg('moodRating'), 1));
        $possibleTriggers = $allLogs->flatMap(fn ($log) => $log->observations)
            ->pluck('environmentalAntecedent')->filter()->countBy()->sortDesc()->take(5);

        return view('behaviour-monitoring.index', compact('children', 'logs', 'moodAverage', 'incidentCount', 'moodCounts', 'possibleTriggers'));
    }

    public function create(): View
    {
        $children = Child::where('parentID', auth()->id())->orderBy('childName')->get();
        abort_if($children->isEmpty(), 403, 'Add a child profile before creating a behaviour log.');
        return view('behaviour-monitoring.create', compact('children'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'childID' => ['required', 'integer', 'exists:children,childID'],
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

        $child = Child::where('parentID', auth()->id())->where('childID', $data['childID'])->firstOrFail();
        $log = BehaviourLog::create([
            'parentID' => auth()->id(), 'childID' => $child->childID,
            'logName' => $data['logName'], 'logDate' => $data['logDate'], 'logTime' => $data['logTime'],
            'logType' => $data['logType'], 'moodRating' => $data['moodRating'], 'notes' => $data['notes'] ?? null,
        ]);

        foreach ($data['observations'] as $item) {
            $files = [];
            foreach (($item['evidence'] ?? []) as $file) {
                $files[] = $file->store('behaviour-evidence/'.$log->logID, 'public');
            }
            $log->observations()->create([
                'developmentArea' => $item['developmentArea'], 'observedBehaviour' => $item['observedBehaviour'],
                'environmentalAntecedent' => $item['environmentalAntecedent'] ?? null,
                'durationMinutes' => $item['durationMinutes'] ?? null, 'intensityLevel' => $item['intensityLevel'],
                'reaction' => $item['reaction'] ?? null, 'evidenceFile' => $files ?: null,
            ]);
        }

        return to_route('behavior.index')->with('status', 'Behaviour record saved successfully.');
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
        $children = Child::where('parentID', auth()->id())->orderBy('childName')->get();
        return view('behaviour-monitoring.edit', compact('behaviourLog', 'children'));
    }

    public function update(Request $request, BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);
        $data = $request->validate([
            'logName' => ['required', 'string', 'max:100'], 'logDate' => ['required', 'date'],
            'logTime' => ['required', 'date_format:H:i'], 'logType' => ['required', 'in:Tantrum,Meltdown,Other'],
            'moodRating' => ['required', 'integer', 'between:1,5'], 'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $behaviourLog->update($data);
        return to_route('behavior.show', $behaviourLog)->with('status', 'Behaviour record updated.');
    }

    public function destroy(BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);
        foreach ($behaviourLog->observations as $observation) {
            foreach (($observation->evidenceFile ?? []) as $path) Storage::disk('public')->delete($path);
        }
        $behaviourLog->delete();
        return to_route('behavior.index')->with('status', 'Behaviour record deleted.');
    }

    public function addObservation(Request $request, BehaviourLog $behaviourLog): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);
        $data = $request->validate([
            'developmentArea' => ['required', 'string', 'max:100'], 'observedBehaviour' => ['required', 'string', 'max:500'],
            'environmentalAntecedent' => ['nullable', 'string', 'max:500'], 'durationMinutes' => ['nullable', 'integer', 'min:0'],
            'intensityLevel' => ['required', 'in:Low,Moderate,High'], 'reaction' => ['nullable', 'string', 'max:500'],
            'evidence.*' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ]);
        $files = [];
        foreach (($request->file('evidence') ?? []) as $file) $files[] = $file->store('behaviour-evidence/'.$behaviourLog->logID, 'public');
        $data['evidenceFile'] = $files ?: null;
        $behaviourLog->observations()->create($data);
        return back()->with('status', 'Observation added.');
    }

    public function deleteObservation(BehaviourLog $behaviourLog, ObservationLog $observation): RedirectResponse
    {
        $this->authorizeLog($behaviourLog);
        abort_unless($observation->logID === $behaviourLog->logID, 404);
        foreach (($observation->evidenceFile ?? []) as $path) Storage::disk('public')->delete($path);
        $observation->delete();
        return back()->with('status', 'Observation deleted.');
    }

    private function authorizeLog(BehaviourLog $log): void
    {
        abort_unless($log->parentID === auth()->id(), 403);
    }
}
