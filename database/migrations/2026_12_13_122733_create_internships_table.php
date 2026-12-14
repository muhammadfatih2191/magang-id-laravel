<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category');
            $table->string('city');
            $table->enum('work_type', ['WFH', 'WFO', 'Hybrid'])->default('Hybrid');
            $table->boolean('is_paid')->default(true);
            $table->string('allowance')->default('Rp 2.500.000 / bln');
            $table->string('duration')->default('3 Bulan');
            $table->string('deadline')->default('30 Des 2026');
            $table->json('skills')->nullable();
            $table->text('description');
            $table->text('requirements');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};