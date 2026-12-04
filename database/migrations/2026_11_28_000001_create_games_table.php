<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('games', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60)->unique();
            $t->string('currency_name', 40);          // contoh: Diamonds, UC, VP
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('games'); }
};
