<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    /**
     * Get the human-readable label for the priority.
     */
    public function label(): string
    {
        return match ($this) {
            self::Low => 'Low',
            self::Medium => 'Medium',
            self::High => 'High',
            self::Urgent => 'Urgent',
        };
    }

    /**
     * Get the Bootstrap badge class for the priority.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Low => 'bg-success',
            self::Medium => 'bg-info text-dark',
            self::High => 'bg-warning text-dark',
            self::Urgent => 'bg-danger',
        };
    }

    /**
     * Get all priority options as value => label pairs for forms.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $priority) => [$priority->value, $priority->label()], self::cases()),
            1,
            0
        );
    }
}
