<?php

namespace App\Http\Requests;

use App\Enums\QuestionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $questions = $this->input('questions');

        if (! $questions && $this->filled('questions_json')) {
            $decoded = json_decode((string) $this->input('questions_json'), true);
            $questions = is_array($decoded) ? $decoded : [];
        }

        $this->merge([
            'questions' => $questions,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'subject' => ['required', 'string', 'max:100'],
            'grade_level' => ['nullable', 'string', 'max:100'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.type' => ['required', new Enum(QuestionType::class)],
            'questions.*.prompt' => ['required', 'string'],
            'questions.*.explanation' => ['nullable', 'string'],
            'questions.*.difficulty' => ['nullable', 'in:easy,medium,hard'],
            'questions.*.options' => ['nullable', 'array'],
            'questions.*.options.*.content' => ['required_with:questions.*.options', 'string'],
            'questions.*.options.*.is_correct' => ['nullable', 'boolean'],
            'questions.*.matching_pairs' => ['nullable', 'array'],
            'questions.*.matching_pairs.*.left_item' => ['required_with:questions.*.matching_pairs', 'string'],
            'questions.*.matching_pairs.*.right_item' => ['required_with:questions.*.matching_pairs', 'string'],
        ];
    }
}
