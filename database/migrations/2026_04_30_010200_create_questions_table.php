<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table): void {
            $table->id();
            $table->string('category');
            $table->text('question_text');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $questions = [
            ['depression', 'Feeling down, depressed, or hopeless?'],
            ['depression', 'Little interest or pleasure in doing things?'],
            ['depression', 'Trouble falling asleep, staying asleep, or sleeping too much?'],
            ['depression', 'Feeling tired or having little energy?'],
            ['depression', 'Poor appetite or overeating?'],
            ['depression', 'Feeling bad about yourself or that you have let yourself or family down?'],
            ['depression', 'Trouble concentrating on study, work, or daily tasks?'],
            ['depression', 'Moving or speaking slowly, or being restless more than usual?'],
            ['depression', 'Thoughts that you would be better off not existing?'],
            ['anxiety', 'Feeling nervous, anxious, or on edge?'],
            ['anxiety', 'Not being able to stop or control worrying?'],
            ['anxiety', 'Worrying too much about different things?'],
            ['anxiety', 'Trouble relaxing?'],
            ['anxiety', 'Being so restless that it is hard to sit still?'],
            ['anxiety', 'Becoming easily annoyed or irritable?'],
            ['anxiety', 'Feeling afraid as if something awful might happen?'],
            ['stress', 'Feeling overloaded by study, work, or family pressure?'],
            ['stress', 'Feeling emotionally tired or burned out?'],
            ['stress', 'Having headaches, body tension, or stomach discomfort from stress?'],
            ['stress', 'Feeling there is not enough time to complete responsibilities?'],
            ['stress', 'Finding it difficult to calm down after stressful events?'],
            ['stress', 'Withdrawing from friends, family, or usual activities?'],
            ['stress', 'Stress disturbing your sleep or rest?'],
            ['stress', 'Stress reducing your concentration or productivity?'],
        ];

        DB::table('questions')->insert(array_map(
            fn (array $row, int $index) => [
                'category' => $row[0],
                'question_text' => $row[1],
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $questions,
            array_keys($questions)
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
