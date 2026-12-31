<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('cars', function (Blueprint $t) {
            $t->id();
            foreach (['slug','brand','model','cat','trans','fuel'] as $c) $t->string($c);
            foreach (['price','seats','pop','year'] as $c) $t->unsignedInteger($c);
            $t->boolean('avail')->default(true);
        });
        Schema::create('reservations', function (Blueprint $t) {
            $t->id(); $t->string('ref')->unique(); $t->foreignId('car_id')->constrained();
            foreach (['pickup','dropoff','full_name','email','phone','license'] as $c) $t->string($c);
            $t->date('date_from'); $t->date('date_to'); $t->unsignedInteger('total');
            $t->string('status')->default('pending'); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); Schema::dropIfExists('cars'); }
};
