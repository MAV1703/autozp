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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->foreignId('car_model_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->string('part_number')->nullable()->index();
        $table->string('brand')->nullable();
        $table->enum('part_type', ['original', 'analog'])->default('analog');
        $table->unsignedInteger('price');
        $table->unsignedInteger('quantity')->default(1);
        $table->text('description')->nullable();
        $table->json('images')->nullable();
		$table->string('slug')->unique();
        $table->boolean('is_active')->default(true);
        $table->boolean('show_on_main')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
