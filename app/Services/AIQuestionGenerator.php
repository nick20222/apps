<?php

namespace App\Services;

use App\Enums\QuestionType;
use OpenAI\Laravel\Facades\OpenAI;

class AIQuestionGenerator
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function generate(
        string $topic,
        QuestionType $type,
        int $total = 5,
        ?string $difficulty = null
    ): array {
        $difficultyText = $difficulty ?? 'campuran';

        $prompt = <<<PROMPT
Buat {$total} soal dengan topik "{$topic}".
Jenis soal: {$type->label()} ({$type->value}).
Tingkat kesulitan: {$difficultyText}.

Kembalikan dalam JSON array dengan format:
[
  {
    "prompt": "...",
    "explanation": "...",
    "difficulty": "easy|medium|hard",
    "options": [{"content": "...", "is_correct": true}],
    "matching_pairs": [{"left_item": "...", "right_item": "..."}]
  }
]

Aturan:
- multiple_choice: hanya satu jawaban benar.
- multiple_choice_complex: boleh lebih dari satu jawaban benar.
- true_false: pakai dua opsi Benar/Salah.
- matching: isi matching_pairs minimal 3 pasang.
PROMPT;

        $response = OpenAI::chat()->create([
            'model' => config('services.openai.model', 'gpt-4o-mini'),
            'messages' => [
                ['role' => 'system', 'content' => 'Kamu pembuat soal profesional untuk kurikulum Indonesia.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'response_format' => ['type' => 'json_object'],
        ]);

        $decoded = json_decode($response->choices[0]->message->content ?? '{}', true);

        return $decoded['questions'] ?? [];
    }
}
