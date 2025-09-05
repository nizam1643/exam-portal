<?php

namespace App\Enums;

enum ExamAttemptStatus: string
{
    case IN_PROGRESS = 'in_progress';
    case SUBMITTED = 'submitted';
    case TIMED_OUT = 'timed_out';
    case COMPLETED = 'completed';
    case GRADED = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::IN_PROGRESS => 'In Progress',
            self::SUBMITTED => 'Submitted',
            self::TIMED_OUT => 'Timed Out',
            self::COMPLETED => 'Completed',
            self::GRADED => 'Graded',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn($status) => [
                'value' => $status->value,
                'label' => $status->label(),
            ],
            self::cases()
        );
    }
}
