<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'planning';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Planning => 'Planning',
            self::Active => 'Active',
            self::OnHold => 'On Hold',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * Get the Bootstrap badge class for the status.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Planning => 'bg-secondary',
            self::Active => 'bg-success',
            self::OnHold => 'bg-warning text-dark',
            self::Completed => 'bg-primary',
            self::Cancelled => 'bg-danger',
        };
    }

    /**
     * Get all status options as label => value pairs for forms.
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
