<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_instrument', function (Blueprint $table) {
            $table->id();

            $table->foreignId('artist_id')
                  ->constrained('artists')
                  ->cascadeOnDelete();

            $table->foreignId('instrument_id')
                  ->constrained('instruments')
                  ->cascadeOnDelete();

            // Extra columns (optional)
            $table->string('proficiency_level')->nullable(); 
            $table->boolean('is_primary')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_instrument');
    }
};
