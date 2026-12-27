<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The workspace tables that gained a user_id ownership column, mapped to
     * the column that used to carry a global unique index.
     *
     * @var array<string, string|null>
     */
    protected array $tables = [
        'departments' => 'name',
        'employees' => 'email',
        'projects' => null,
        'tasks' => null,
    ];

    /**
     * Run the migrations.
     *
     * The per-user workspace isolation columns were added directly to the
     * original create-table migrations, so databases migrated before that
     * change never received them. This migration repairs those databases.
     */
    public function up(): void
    {
        $ownerId = $this->resolveOwner();

        foreach ($this->tables as $table => $globallyUniqueColumn) {
            if (Schema::hasColumn($table, 'user_id')) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });

            if ($ownerId !== null) {
                DB::table($table)->whereNull('user_id')->update(['user_id' => $ownerId]);
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table, $globallyUniqueColumn): void {
                $legacyIndex = "{$table}_{$globallyUniqueColumn}_unique";

                if ($globallyUniqueColumn !== null && Schema::hasIndex($table, $legacyIndex)) {
                    $blueprint->dropUnique($legacyIndex);
                }

                if ($globallyUniqueColumn !== null) {
                    $blueprint->unique(['user_id', $globallyUniqueColumn]);
                }
            });
        }
    }

    /**
     * Pick the account that should own the pre-existing, unscoped rows.
     *
     * The demo workspace belongs to the seeded administrator; fall back to the
     * oldest account when no administrator exists yet.
     */
    protected function resolveOwner(): ?int
    {
        $query = DB::table('users');

        if (Schema::hasColumn('users', 'role')) {
            $query->orderByRaw("case when role = 'admin' then 0 else 1 end");
        }

        $id = $query->orderBy('id')->value('id');

        return $id === null ? null : (int) $id;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_keys($this->tables) as $table) {
            if (! Schema::hasColumn($table, 'user_id')) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->dropConstrainedForeignId('user_id');
            });
        }
    }
};
