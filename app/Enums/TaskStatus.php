<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Todo => 'To Do',
            self::InProgress => 'In Progress',
            self::Review => 'In Review',
            self::Done => 'Done',
        };
    }

    /**
     * Get the Bootstrap badge class for the status.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Todo => 'bg-secondary',
            self::InProgress => 'bg-info text-dark',
            self::Review => 'bg-warning text-dark',
            self::Done => 'bg-success',
        };
    }

    /**
     * Get all status options as value => label pairs for forms.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $status) => [$status->value, $status->label()], self::cases()),
            1,
            0
        );
    }
}
