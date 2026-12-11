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
        Schema::create('bunnies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('breed', 100);
            $table->string('age', 50);
            $table->string('gender', 20);
            $table->text('description');
            $table->string('image_path', 255);
            $table->string('credit', 255)->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bunnies');
    }
};
