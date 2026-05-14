<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'user_id',
        'test_type',
        'mood',
        'interest',
        'sleep',
        'energy',
        'worry',
        'focus',
        'support',
        'functioning',
        'score',
        'level',
        'summary',
        'guidance',
        'is_anonymous',
    ];

    protected function casts(): array
    {
        return [
            'guidance' => 'array',
            'is_anonymous' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function responses()
    {
        return $this->hasMany(AssessmentResponse::class);
    }

    public static function testTypes(): array
    {
        return [
            'depression' => 'Depression Test',
            'anxiety' => 'Anxiety Test',
            'stress' => 'Stress Assessment',
        ];
    }

    public static function questions(?string $type = null): array
    {
        $type ??= 'depression';

        if (class_exists(Question::class)) {
            $questions = Question::query()
                ->where('category', $type)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'question_text'])
                ->mapWithKeys(fn (Question $question) => [$question->id => $question->question_text])
                ->all();

            if ($questions !== []) {
                return $questions;
            }
        }

        return self::fallbackQuestions()[$type] ?? self::fallbackQuestions()['depression'];
    }

    public static function options(): array
    {
        return [
            0 => 'Not at all',
            1 => 'Several days',
            2 => 'More than half the days',
            3 => 'Nearly every day',
        ];
    }

    public static function interpret(array $answers, string $type = 'depression'): array
    {
        $score = array_sum($answers);
        $label = self::testTypes()[$type] ?? 'Mental Health Test';

        if ($score <= 4) {
            return [
                'score' => $score,
                'level' => 'Minimal',
                'tone' => 'steady',
                'summary' => "Your {$label} responses suggest minimal current concern. Keep protecting your routine, relationships, sleep, and healthy coping habits.",
                'guidance' => [
                    'Continue regular sleep, balanced meals, movement, and social connection.',
                    'Use a weekly mood check-in to notice changes early.',
                    'Practice five minutes of breathing, prayer, meditation, or quiet reflection daily.',
                ],
            ];
        }

        if ($score <= 9) {
            return [
                'score' => $score,
                'level' => 'Mild',
                'tone' => 'watch',
                'summary' => "Your {$label} responses suggest mild symptoms. Supportive habits and early conversations can help prevent symptoms from growing.",
                'guidance' => [
                    'Write a short journal entry each day about mood, sleep, and stress triggers.',
                    'Talk with a trusted friend, family member, teacher, or mentor.',
                    'Reduce overload where possible and choose one small recovery habit.',
                ],
            ];
        }

        if ($score <= 14) {
            return [
                'score' => $score,
                'level' => 'Moderate',
                'tone' => 'watch',
                'summary' => "Your {$label} responses suggest moderate symptoms. Consider structured support and professional consultation if symptoms continue.",
                'guidance' => [
                    'Schedule time with a counselor, mentor, doctor, or mental health professional.',
                    'Create a basic support plan: sleep, food, movement, study/work breaks, and a person to contact.',
                    'Track symptoms for one to two weeks and share the pattern with support.',
                ],
            ];
        }

        return [
            'score' => $score,
            'level' => 'Severe',
            'tone' => 'urgent',
            'summary' => "Your {$label} responses suggest severe symptoms. Professional support is strongly recommended, especially if daily life feels difficult to manage.",
            'guidance' => [
                'Contact a mental health professional, doctor, counselor, or crisis support service soon.',
                'Tell a trusted person what is happening and avoid staying alone with intense distress.',
                'If you may harm yourself or someone else, contact local emergency services immediately.',
            ],
        ];
    }

    private static function fallbackQuestions(): array
    {
        return [
            'depression' => [
                'mood' => 'Feeling down, depressed, or hopeless?',
                'interest' => 'Little interest or pleasure in doing things?',
                'sleep' => 'Trouble falling asleep, staying asleep, or sleeping too much?',
                'energy' => 'Feeling tired or having little energy?',
                'appetite' => 'Poor appetite or overeating?',
                'self_worth' => 'Feeling bad about yourself or that you have let yourself or family down?',
                'focus' => 'Trouble concentrating on study, work, or daily tasks?',
                'movement' => 'Moving or speaking slowly, or being restless more than usual?',
                'safety' => 'Thoughts that you would be better off not existing?',
            ],
            'anxiety' => [
                'nervous' => 'Feeling nervous, anxious, or on edge?',
                'control' => 'Not being able to stop or control worrying?',
                'worrying' => 'Worrying too much about different things?',
                'relax' => 'Trouble relaxing?',
                'restless' => 'Being so restless that it is hard to sit still?',
                'irritable' => 'Becoming easily annoyed or irritable?',
                'fear' => 'Feeling afraid as if something awful might happen?',
            ],
            'stress' => [
                'pressure' => 'Feeling overloaded by study, work, or family pressure?',
                'fatigue' => 'Feeling emotionally tired or burned out?',
                'body' => 'Having headaches, body tension, or stomach discomfort from stress?',
                'time' => 'Feeling there is not enough time to complete responsibilities?',
                'coping' => 'Finding it difficult to calm down after stressful events?',
                'social' => 'Withdrawing from friends, family, or usual activities?',
                'sleep' => 'Stress disturbing your sleep or rest?',
                'focus' => 'Stress reducing your concentration or productivity?',
            ],
        ];
    }
}
