<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_pharmacy', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')
                ->constrained('pharmacies')
                ->cascadeOnDelete();
            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(0);
            $table->decimal('price', 10, 2);
            $table->date('expiration_date');
            $table->string('batch_number');

            $table->timestamps();

            // same pharmacy can't have duplicate stock rows for the same
            // medicine + batch (re-stocking the same batch updates quantity instead)
            $table->unique(['pharmacy_id', 'medicine_id', 'batch_number'], 'pharmacy_medicine_batch_unique');

            // used heavily by "available / out of stock" filters
            $table->index(['medicine_id', 'quantity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_pharmacy');
    }
};
