<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('stage_name')->nullable();
            $table->text('description')->nullable();
            $table->string('genre')->nullable();
            $table->boolean('status')->default(true);

            // Foreign key: artist belongs to record_label
            $table->foreignId('record_label_id')
                  ->nullable()
                  ->constrained('record_labels')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artists');
    }
};
