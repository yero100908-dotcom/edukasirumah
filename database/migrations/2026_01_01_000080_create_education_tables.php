<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Diagnosa Masalah / Troubleshooting
        Schema::create('troubleshootings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('zone'); // Struktur & Pondasi, Lantai & Keramik, Pipa & Sanitasi, Atap & Plafon
            $table->string('zone_slug')->index(); // struktur, lantai, pipa, atap
            $table->string('urgency_level')->default('Sedang'); // Kritis, Sedang, Ringan
            $table->text('symptoms');
            $table->text('causes');
            $table->text('emergency_fix');
            $table->text('permanent_fix');
            $table->string('article_slug')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Glosarium Istilah Teknis
        Schema::create('glossaries', function (Blueprint $table) {
            $table->id();
            $table->string('term')->unique();
            $table->string('letter', 2)->index();
            $table->string('category');
            $table->text('definition');
            $table->text('example')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Checklist Perawatan Berkala
        Schema::create('maintenance_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('period')->index(); // bulanan, enam_bulanan, tahunan
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('guide_steps')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_checklists');
        Schema::dropIfExists('glossaries');
        Schema::dropIfExists('troubleshootings');
    }
};
