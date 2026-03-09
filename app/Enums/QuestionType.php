<?php

namespace App\Enums;

enum QuestionType: string
{
    case MULTIPLE_CHOICE = 'multiple_choice';
    case MULTIPLE_CHOICE_COMPLEX = 'multiple_choice_complex';
    case TRUE_FALSE = 'true_false';
    case MATCHING = 'matching';

    public function label(): string
    {
        return match ($this) {
            self::MULTIPLE_CHOICE => 'Pilihan Ganda',
            self::MULTIPLE_CHOICE_COMPLEX => 'Pilihan Ganda Kompleks',
            self::TRUE_FALSE => 'Benar / Salah',
            self::MATCHING => 'Menjodohkan',
        };
    }
}
