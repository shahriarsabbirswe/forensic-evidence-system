<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forensic_examinations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evidence_id')
                ->constrained('evidence')
                ->restrictOnDelete();

            $table->foreignId('examiner_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('examination_type', 150);
            $table->longText('examination_notes');
            $table->longText('findings');

            $table->dateTime('examined_at');

            $table->timestamps();

            $table->index(['evidence_id', 'examined_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forensic_examinations');
    }
};
