<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('name', 50);
            $table->string('species', 50);
            $table->string('breed', 50);
            $table->date('birth_date');
            $table->decimal('weight', 5, 2)->nullable();
            $table->string('color', 50)->nullable();
            $table->boolean('is_sterilized')->default(false);
            $table->string('image', 255)->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};