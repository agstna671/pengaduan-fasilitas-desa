<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->foreignId('hamlet_id')->constrained('hamlets')->restrictOnDelete();
            $table->foreignId('report_category_id')->constrained('report_categories')->restrictOnDelete();
            $table->string('reporter_name');
            $table->string('reporter_phone', 25);
            $table->string('title');
            $table->string('location_detail');
            $table->text('description');
            $table->enum('report_source', ['online', 'langsung'])->default('online');
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};