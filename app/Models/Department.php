<?php

namespace App\Models;

use App\Models\Scopes\WorkspaceScope;
use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    /** @use HasFactory<DepartmentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
    ];

    /**
     * Restrict queries to the owning user's workspace.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new WorkspaceScope);
    }

    /**
     * Get the user that owns the department.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the employees that belong to the department.
     *
     * @return HasMany<Employee>
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Determine if the department has any employees.
     */
    public function hasEmployees(): bool
    {
        return $this->employees()->exists();
    }
}
