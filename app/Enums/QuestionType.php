<?php

namespace App\Enums;

enum QuestionType: string
{
    case MCQ_SINGLE = 'mcq_single';
    case MCQ_MULTI = 'mcq_multi';
    case OPEN = 'open';

    public function label(): string
    {
        return match ($this) {
            self::MCQ_SINGLE => 'MCQ Single',
            self::MCQ_MULTI => 'MCQ Multi',
            self::OPEN => 'Open',
        };
    }

    public function value(): string
    {
        return $this->value;
    }

    public static function options(): array
    {
        return array_map(
            fn($type) => [
                'label' => $type->label(),
                'value' => $type->value(),
            ],
            self::cases()
        );
    }
}
