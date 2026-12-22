<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reports', 'archived_at')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->timestamp('archived_at')->nullable()->after('reported_at');
            });
        }

        if (! Schema::hasColumn('reports', 'archive_reason')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('archive_reason', 255)->nullable()->after('archived_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['archived_at', 'archive_reason'],
                fn (string $column) => Schema::hasColumn('reports', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};