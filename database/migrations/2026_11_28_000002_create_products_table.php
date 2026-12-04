<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->string('name', 80);
            $t->unsignedInteger('price');
            $t->timestamps();
            $t->unique(['game_id', 'name']);
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
