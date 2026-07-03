<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the "material_transactions" table used for Step 2
     * (inward / outward quantity entries against a material).
     * A positive "quantity" = inward, a negative "quantity" = outward.
     * The auto-incrementing "id" acts as the "Internal inward id".
     */
    public function up(): void
    {
        Schema::create('material_transactions', function (Blueprint $table) {
            $table->id(); // Internal inward id (unique, auto-incrementing)
            $table->foreignId('material_id')
                ->constrained('materials') // FK relation to materials table
                ->onDelete('cascade');
            $table->date('transaction_date'); // Date field (calendar picker on the form)
            $table->decimal('quantity', 12, 2); // can be positive (inward) or negative (outward)
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_transactions');
    }
};
