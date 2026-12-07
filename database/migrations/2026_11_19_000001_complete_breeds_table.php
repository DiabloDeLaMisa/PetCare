<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
   Schema::table('breeds', function (Blueprint $t) {
     $t->string('name',100)->nullable();
     $t->string('species',70)->nullable();
     $t->unsignedSmallInteger('lifespan')->nullable();
     $t->text('care_features')->nullable();
     $t->text('description')->nullable();
     $t->string('image')->nullable();
   });
 }
 public function down(): void {
   Schema::table('breeds', fn (Blueprint $t) => $t->dropColumn(['name','species','lifespan','care_features','description','image']));
 }
};
