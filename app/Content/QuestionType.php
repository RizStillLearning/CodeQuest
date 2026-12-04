<?php

namespace App\Content;

/**
 * The question types allowed in content/<language>/<level>/questions.yaml.
 */
enum QuestionType: string
{
    case PredictOutput = 'predict_output';
    case FillIn = 'fill_in';
    case MultipleChoice = 'multiple_choice';
    case CaseStudy = 'case_study';
    case WriteCode = 'write_code';

    /**
     * Name shown to learners.
     */
    public function label(): string
    {
        return match ($this) {
            self::PredictOutput => 'Tebak Output',
            self::FillIn => 'Lengkapi Kode',
            self::MultipleChoice => 'Pilihan Ganda',
            self::CaseStudy => 'Studi Kasus',
            self::WriteCode => 'Tulis Kode',
        };
    }

    /**
     * pixelarticons name (without the "pixelart-icons-font-" prefix).
     */
    public function icon(): string
    {
        return match ($this) {
            self::PredictOutput => 'terminal',
            self::FillIn => 'text-cursor-input',
            self::MultipleChoice => 'bulletlist',
            self::CaseStudy => 'briefcase',
            self::WriteCode => 'code',
        };
    }

    /**
     * Whether learners pick from `options` instead of typing an answer.
     */
    public function hasOptions(): bool
    {
        return $this === self::MultipleChoice || $this === self::CaseStudy;
    }

    /**
     * Whether learners write a whole program, which Piston runs, instead of an answer.
     * Its `code` is the program the editor starts with.
     */
    public function expectsProgram(): bool
    {
        return $this === self::WriteCode;
    }
}
