<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('reports') && ! Schema::hasColumn('reports', 'photo_path')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('photo_path')->nullable()->after('description');
            });
        }

        if (Schema::hasTable('follow_ups') && ! Schema::hasColumn('follow_ups', 'proof_photo')) {
            Schema::table('follow_ups', function (Blueprint $table) {
                $table->string('proof_photo')->nullable()->after('note');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('reports') && Schema::hasColumn('reports', 'photo_path')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }

        if (Schema::hasTable('follow_ups') && Schema::hasColumn('follow_ups', 'proof_photo')) {
            Schema::table('follow_ups', function (Blueprint $table) {
                $table->dropColumn('proof_photo');
            });
        }
    }
};