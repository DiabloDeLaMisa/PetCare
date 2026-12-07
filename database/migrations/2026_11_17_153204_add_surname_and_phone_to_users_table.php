<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Добавляем фамилию и телефон. nullable() значит, что поле может быть пустым (для старых юзеров)
            $table->string('surname', 50)->nullable()->after('name');
            $table->string('phone', 20)->nullable()->after('surname');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['surname', 'phone']);
        });
    }
};