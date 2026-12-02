<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ramadan_days', function (Blueprint $table) {
            $table->id();
            $table->string('day_label');
            $table->date('fast_on')->nullable();
            $table->string('suhur_time');
            $table->string('iftar_time');
            $table->boolean('kept')->default(false);
            $table->boolean('qada')->default(false);
            $table->text('family_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ramadan_days');
    }
};
