<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('email', 100)->nullable()->unique();
            $t->string('phone', 20)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('customers'); }
};
