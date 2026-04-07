<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('title', 100);
        $table->string('author', 60);
        $table->string('publisher', 60);
        $table->string('year', 10);
        $table->integer('price'); 
        $table->integer('stock');
        $table->text('description');
        $table->string('image', 255)->nullable(); 
        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
