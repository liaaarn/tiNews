<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id('newsID');
            $table->foreignId('userID')->constrained('users')->onDelete('cascade');
            $table->string('title', 200);
            $table->boolean('editableContent')->default(false);
            $table->text('konten');
            $table->string('image', 255)->nullable();
            $table->timestamp('postDate')->useCurrent();
            $table->integer('likes')->default(0);
            $table->integer('share')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};