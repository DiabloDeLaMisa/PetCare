<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Кто задал вопрос
            $table->foreignId('support_id')->nullable()->constrained('users')->onDelete('set null'); // Кто ответил
            
            $table->string('subject'); // Тема
            $table->text('question'); // Вопрос
            $table->text('answer')->nullable(); // Ответ
            $table->string('status', 20)->default('open'); // open, in_progress, closed
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};