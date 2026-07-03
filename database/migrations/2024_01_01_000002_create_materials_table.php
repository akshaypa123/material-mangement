<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the "materials" table.
     * Each material belongs to a category and has an opening balance.
     * The auto-incrementing "id" itself acts as the "Internal material id"
     * mentioned in Step 1, point 3 (unique & auto-incrementing).
     */
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id(); // Internal material id (unique, auto-incrementing)
            $table->foreignId('category_id')
                ->constrained('categories') // FK relation to categories table
                ->onDelete('cascade');
            $table->string('name', 150); // Material name - alpha numeric value
            $table->decimal('opening_balance', 12, 2)->default(0); // floating point, 2 decimal places
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // adds "deleted_at" column -> enables soft delete (Step 3, point 6)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
