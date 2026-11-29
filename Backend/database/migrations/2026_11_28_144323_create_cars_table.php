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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('brand', 100);
            $table->string('model', 100)->nullable();
            $table->year('year')->nullable();

            $table->integer('seats');
            $table->string('transmission', 30);
            $table->string('fuel_type', 50)->nullable();

            $table->decimal('hourly_price', 12, 2);
            $table->decimal('daily_price', 12, 2);

            $table->text('description')->nullable();

            $table->string('status', 30)->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};