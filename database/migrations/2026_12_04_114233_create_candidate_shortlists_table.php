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
        Schema::create('candidate_shortlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shortlist_list_id')
                ->constrained('shortlist_lists')
                ->restrictOnDelete();
            $table->foreignId('student_id')
                ->constrained('student_profiles')
                ->restrictOnDelete();
            $table->text('catatan_hr')->nullable();
            $table->timestampsTz();
            $table->unique([
                'shortlist_list_id',
                'student_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_shortlists');
    }
};
