<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete(); // prevent deleting a category still in use

            $table->string('name');
            $table->string('scientific_name')->nullable();
            $table->string('barcode')->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('image')->nullable();
            $table->string('dosage')->nullable();
            $table->enum('type', [
                'tablet',
                'capsule',
                'syrup',
                'injection',
                'cream',
                'drops',
                'medical_device',
                'other',
            ])->index();

            $table->timestamps();

            // supports search by name / scientific_name
            $table->index('name');
            $table->index('scientific_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
