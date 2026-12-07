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
        Schema::create('interview_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_shortlist_id')
                ->nullable()
                ->constrained('candidate_shortlists')
                ->restrictOnDelete();
            $table->foreignId('hr_id')
                ->constrained('hr_profiles')
                ->restrictOnDelete();
            $table->foreignId('student_id')
                ->constrained('student_profiles')
                ->restrictOnDelete();
            $table->string('posisi_magang', 100);
            $table->timestampTz('jadwal_wawancara');
            $table->string('metode_wawancara', 30);
            $table->text('lokasi_atau_link')->nullable();
            $table->timestampTz('batas_respons');
            $table->text('pesan_hr')->nullable();
            $table->text('catatan_mahasiswa')->nullable();
            $table->string('status_undangan', 30);
            $table->string('hasil_akhir', 20)
                ->default('Pending');
            $table->timestampTz('responded_at')->nullable();
            $table->timestampTz('decided_at')->nullable();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_invitations');
    }
};
