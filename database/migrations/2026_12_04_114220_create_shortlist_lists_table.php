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
        Schema::create('shortlist_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_id')
                ->constrained('hr_profiles')
                ->restrictOnDelete();
            $table->string('nama_shortlist', 100);
            $table->text('deskripsi')->nullable();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shortlist_lists');
    }
};
