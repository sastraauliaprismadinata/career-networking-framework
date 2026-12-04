<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interview_reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_invitation_id')
                ->constrained('interview_invitations')
                ->restrictOnDelete();
            $table->smallInteger('urutan_pengajuan');
            $table->timestampTz('jadwal_usulan');
            $table->text('catatan_mahasiswa')->nullable();
            $table->string('status_reschedule', 20)
                ->default('Pending');
            $table->text('catatan_hr')->nullable();
            $table->timestampTz('reviewed_at')->nullable();
            $table->timestampsTz();
            $table->unique([
                'interview_invitation_id',
                'urutan_pengajuan'
            ]);
        });

        DB::statement("
            ALTER TABLE interview_reschedules
            ADD CONSTRAINT chk_reschedule_urutan
            CHECK (urutan_pengajuan IN (1, 2))
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_reschedules');
    }
};
