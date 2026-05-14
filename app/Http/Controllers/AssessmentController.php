<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function create(Request $request): View
    {
        $type = array_key_exists($request->query('type', 'depression'), Assessment::testTypes())
            ? $request->query('type', 'depression')
            : 'depression';

        return view('assessment.create', [
            'title' => 'Start Assessment',
            'type' => $type,
            'testTypes' => Assessment::testTypes(),
            'questions' => Assessment::questions($type),
            'options' => Assessment::options(),
        ]);
    }

    public function store(Request $request): View|RedirectResponse
    {
        $type = $request->validate([
            'test_type' => ['required', 'in:depression,anxiety,stress'],
        ])['test_type'];

        $questions = Assessment::questions($type);
        $rules = [];

        foreach (array_keys($questions) as $key) {
            $rules["answers.{$key}"] = ['required', 'integer', 'between:0,3'];
        }

        $validated = $request->validate($rules);
        $answers = array_map('intval', $validated['answers']);
        $result = Assessment::interpret($answers, $type);

        $assessment = Assessment::create([
            'user_id' => $request->boolean('anonymous') ? null : Auth::id(),
            'test_type' => $type,
            'mood' => 0,
            'interest' => 0,
            'sleep' => 0,
            'energy' => 0,
            'worry' => 0,
            'focus' => 0,
            'support' => 0,
            'functioning' => 0,
            'score' => $result['score'],
            'level' => $result['level'],
            'summary' => $result['summary'],
            'guidance' => $result['guidance'],
            'is_anonymous' => $request->boolean('anonymous'),
        ]);

        foreach ($answers as $questionId => $answer) {
            $assessment->responses()->create([
                'question_id' => is_numeric($questionId) ? (int) $questionId : null,
                'question_text' => $questions[$questionId] ?? 'Assessment question',
                'answer' => $answer,
            ]);
        }

        return view('assessment.result', [
            'title' => 'Your Guidance',
            'result' => $result,
            'assessment' => $assessment,
        ]);
    }
}
