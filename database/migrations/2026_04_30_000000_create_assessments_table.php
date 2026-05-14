<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedTinyInteger('mood');
            $table->unsignedTinyInteger('interest');
            $table->unsignedTinyInteger('sleep');
            $table->unsignedTinyInteger('energy');
            $table->unsignedTinyInteger('worry');
            $table->unsignedTinyInteger('focus');
            $table->unsignedTinyInteger('support');
            $table->unsignedTinyInteger('functioning');
            $table->unsignedTinyInteger('score');
            $table->string('level');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
