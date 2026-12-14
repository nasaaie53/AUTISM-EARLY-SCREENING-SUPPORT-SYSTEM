<?php

namespace App\Http\Controllers;

use App\Models\Screening;
use App\Services\MChatScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScreeningController extends Controller
{
    public function __construct(private readonly MChatScoringService $scorer) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $selectedRisk = $request->string('risk')->toString();

        $query = Screening::withCount([
            'answers as flagged_count' => fn ($q) => $q->where('risk_response', true),
        ])->latest('screening_date');

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('child_name', 'like', "%{$search}%")
                  ->orWhere('screening_code', 'like', "%{$search}%")
                  ->orWhere('my_kid_no', 'like', "%{$search}%");
            });
        }

        if (in_array($selectedRisk, ['Low Risk', 'Medium Risk', 'High Risk'], true)) {
            $query->where('risk_level', $selectedRisk);
        }

        $screenings = $query->get();
        $latestScreening = $screenings->first();

        return view('screening.index', [
            'screenings' => $screenings,
            'latestScreening' => $latestScreening,
            'search' => $search,
            'selectedRisk' => $selectedRisk,
        ]);
    }

    public function create(): View
    {
        return view('screening.create', [
            'questions' => $this->scorer->getQuestions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'child_name' => ['required', 'string', 'max:120'],
            'my_kid_no' => ['nullable', 'string', 'max:30'],
            'child_age_months' => ['required', 'integer', 'min:12', 'max:144'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
            'answers' => ['required', 'array', 'size:20'],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $rules["answers.{$i}"] = ['required', Rule::in(['yes', 'no'])];
        }

        $validated = $request->validate($rules, [
            'answers.required' => 'Please answer all 20 M-CHAT-R questions before submitting.',
            'answers.size' => 'Please answer all 20 M-CHAT-R questions before submitting.',
            'answers.*.required' => 'Every question (Q1 to Q20) must be answered Yes or No.',
        ]);

        $evaluation = $this->scorer->evaluate($validated['answers']);

        $code = 'SCR-' . date('Y') . '-' . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        while (Screening::where('screening_code', $code)->exists()) {
            $code = 'SCR-' . date('Y') . '-' . Str::upper(Str::random(4));
        }

        $screening = DB::transaction(function () use ($request, $validated, $evaluation, $code) {
            $record = Screening::create([
                'user_id' => $request->user()?->id,
                'screening_code' => $code,
                'child_name' => $validated['child_name'],
                'my_kid_no' => $validated['my_kid_no'] ?? null,
                'child_age_months' => $validated['child_age_months'],
                'gender' => $validated['gender'],
                'total_score' => $evaluation['total_score'],
                'risk_level' => $evaluation['risk_level'],
                'developmental_notes' => $validated['developmental_notes'] ?? null,
                'screening_date' => now(),
            ]);

            $record->answers()->createMany($evaluation['answer_rows']);

            return $record;
        });

        return to_route('screening.show', $screening)
            ->with('status', "M-CHAT-R screening completed ({$screening->screening_code}) — Result: {$screening->risk_level}.");
    }

    public function show(Screening $screening): View
    {
        $screening->load('answers');
        $answersByQuestion = $screening->answers->keyBy('question_number');

        return view('screening.show', [
            'screening' => $screening,
            'questions' => $this->scorer->getQuestions(),
            'answersByQuestion' => $answersByQuestion,
        ]);
    }

    public function destroy(Screening $screening): RedirectResponse
    {
        $code = $screening->screening_code;
        $screening->delete();

        return to_route('screening.index')->with('status', "Screening record {$code} deleted.");
    }
}