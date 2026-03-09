<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use App\Services\AIQuestionGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizBuilderController extends Controller
{
    public function __construct(private readonly AIQuestionGenerator $generator)
    {
    }

    public function index(): View
    {
        return view('quiz-builder.index', [
            'types' => array_map(
                static fn (QuestionType $type) => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ],
                QuestionType::cases()
            ),
        ]);
    }

    public function store(StoreQuizRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $quiz = Quiz::create($request->safe()->only(['title', 'description', 'subject', 'grade_level']));

            foreach ($request->validated('questions') as $index => $questionData) {
                $question = $quiz->questions()->create([
                    'type' => $questionData['type'],
                    'prompt' => $questionData['prompt'],
                    'explanation' => $questionData['explanation'] ?? null,
                    'difficulty' => $questionData['difficulty'] ?? 'medium',
                    'answer_key' => $this->buildAnswerKey($questionData),
                ]);

                foreach ($questionData['options'] ?? [] as $optIndex => $option) {
                    $question->options()->create([
                        'content' => $option['content'],
                        'is_correct' => (bool) ($option['is_correct'] ?? false),
                        'position' => $optIndex + 1,
                    ]);
                }

                foreach ($questionData['matching_pairs'] ?? [] as $pairIndex => $pair) {
                    $question->matchingPairs()->create([
                        'left_item' => $pair['left_item'],
                        'right_item' => $pair['right_item'],
                        'position' => $pairIndex + 1,
                    ]);
                }
            }
        });

        return back()->with('status', 'Bank soal berhasil disimpan.');
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'total' => ['nullable', 'integer', 'min:1', 'max:20'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
        ]);

        $questions = $this->generator->generate(
            topic: $validated['topic'],
            type: QuestionType::from($validated['type']),
            total: (int) ($validated['total'] ?? 5),
            difficulty: $validated['difficulty'] ?? null,
        );

        return response()->json([
            'message' => 'Soal AI berhasil dibuat.',
            'questions' => $questions,
        ]);
    }

    /**
     * @param array<string, mixed> $questionData
     * @return array<string, mixed>
     */
    private function buildAnswerKey(array $questionData): array
    {
        if (($questionData['type'] ?? null) === QuestionType::MATCHING->value) {
            return ['matching_pairs' => $questionData['matching_pairs'] ?? []];
        }

        $correctOptions = collect($questionData['options'] ?? [])
            ->filter(static fn (array $option): bool => (bool) ($option['is_correct'] ?? false))
            ->values()
            ->all();

        return ['correct_options' => $correctOptions];
    }
}
