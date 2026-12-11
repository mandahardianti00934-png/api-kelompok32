<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forensic_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_code', 20)->unique();
            $table->string('title', 120);
            $table->unsignedBigInteger('id_category');
            $table->decimal('ambient_temp', 5, 2);
            $table->decimal('body_weight', 5, 2);
            $table->decimal('rectal_temp', 5, 2);
            $table->decimal('correction_factor', 4, 2)->default(1.00);
            $table->decimal('true_pmi_hours', 5, 2);
            $table->string('cause_of_death', 150);
            $table->text('scenario_desc');
            $table->text('forensic_note')->nullable();
            $table->longText('image_base64')->nullable();
            $table->timestamps();

            $table->foreign('id_category')
                ->references('id_category')
                ->on('category_product')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forensic_cases');
    }
};
