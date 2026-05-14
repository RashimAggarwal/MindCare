<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->text('summary');
            $table->longText('content')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('articles')->insert([
            [
                'title' => 'Managing Anxiety Before Exams',
                'category' => 'Anxiety',
                'summary' => 'Simple breathing, planning, and grounding techniques for students.',
                'content' => 'Break tasks into smaller blocks, use a five-minute breathing practice, and speak with someone supportive before stress becomes overwhelming.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Better Sleep for Better Mental Health',
                'category' => 'Sleep',
                'summary' => 'A practical evening routine for improving sleep quality.',
                'content' => 'Keep a consistent sleep time, reduce screen use before bed, avoid heavy caffeine late in the day, and create a calming wind-down habit.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Study Stress Reset Plan',
                'category' => 'Study stress',
                'summary' => 'A quick plan for pressure, fatigue, and emotional overload.',
                'content' => 'Use focused study blocks, hydration breaks, movement, and short reflection notes to reduce overload.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
