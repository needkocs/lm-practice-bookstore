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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title')->index();
            $table->text('description');
            $table->unsignedSmallInteger('publication_year')->index();
            $table->string('cover_path')->nullable();
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('rental_price_two_weeks', 10, 2);
            $table->decimal('rental_price_one_month', 10, 2);
            $table->decimal('rental_price_three_months', 10, 2);
            $table->string('status')->default('available')->index();
            $table->unsignedInteger('available_copies')->default(1);
            $table->timestamps();

            $table->index(['category_id', 'author_id', 'publication_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
