<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the "categories" master table.
     * Example values: Raw material, Finish goods, Spares, Machines, others
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // auto-incrementing primary key (internal category id)
            $table->string('name', 100)->unique(); // category name, must be unique
            $table->boolean('status')->default(1); // 1 = active, 0 = inactive (used instead of hard delete)
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
