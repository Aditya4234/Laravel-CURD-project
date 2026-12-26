<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Restricts every query to the authenticated user's own workspace.
 *
 * Administrators bypass the scope so they can oversee the whole system,
 * while unauthenticated contexts (console, queue) match nothing at all,
 * keeping the default secure.
 */
class WorkspaceScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        if ($user?->isAdmin()) {
            return;
        }

        $builder->where($model->qualifyColumn('user_id'), $user?->id);
    }
}
