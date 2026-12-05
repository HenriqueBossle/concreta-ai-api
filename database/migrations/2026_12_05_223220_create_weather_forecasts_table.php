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
        Schema::create('weather_forecasts', function (Blueprint $table) {
            $table->id();
            $table->string('municipality_ibge');
            $table->date('date');
            $table->enum('shift', ['DAWN', 'MORNING', 'AFTERNOON', 'NIGHT']);
            $table->decimal('temp_max', 5, 1);
            $table->decimal('temp_min', 5, 1);
            $table->decimal('rain', 10, 2);
            $table->decimal('wind', 10, 2);
            $table->enum('source', ['INMET', 'OPEN_METEO']);
            $table->timestamp('queried_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_forecasts');
    }
};
