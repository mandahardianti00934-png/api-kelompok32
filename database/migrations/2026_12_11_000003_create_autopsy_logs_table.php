<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autopsy_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forensic_case_id')
                ->constrained('forensic_cases')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('room_code', 40)->default('PMI-GLOBAL');
            $table->string('slot', 30);
            $table->string('source', 40)->default('Unity AR');
            $table->string('finding_summary', 255);
            $table->decimal('measured_temp', 5, 2)->nullable();
            $table->decimal('estimated_pmi', 5, 2)->nullable();
            $table->unsignedTinyInteger('accuracy_score')->nullable();
            $table->longText('evidence_base64')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autopsy_logs');
    }
};
