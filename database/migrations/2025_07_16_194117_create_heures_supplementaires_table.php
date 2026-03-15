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
        Schema::create('heures_supplementaires', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');

            $table->unsignedSmallInteger('minutes_avant_0830')->default(0);
            $table->unsignedSmallInteger('minutes_pause_midi')->default(0);
            $table->unsignedSmallInteger('minutes_apres_1700')->default(0);

            $table->boolean('est_samedi')->default(false);
            $table->boolean('est_jour_ferie')->default(false);

            $table->unsignedTinyInteger('taux')->default(25);
            $table->decimal('heures_totales', 5, 2)->nullable();

            $table->text('commentaire')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heures_supplementaires');
    }
};
