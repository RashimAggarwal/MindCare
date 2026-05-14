<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);
    }

    public function index(): View
    {
        $this->authorizeAdmin();

        return view('admin.dashboard', [
            'title' => 'Admin Analytics',
            'totalUsers' => User::count(),
            'totalAssessments' => Assessment::count(),
            'averageScore' => round((float) Assessment::avg('score'), 1),
            'commonIssues' => Assessment::query()
                ->selectRaw('test_type, count(*) as total')
                ->groupBy('test_type')
                ->orderByDesc('total')
                ->get(),
            'levels' => Assessment::query()
                ->selectRaw('level, count(*) as total')
                ->groupBy('level')
                ->orderByDesc('total')
                ->get(),
            'dailyAssessments' => Assessment::query()
                ->selectRaw('date(created_at) as day, count(*) as total')
                ->groupBy('day')
                ->orderBy('day')
                ->take(7)
                ->get(),
        ]);
    }

    public function users(): View
    {
        $this->authorizeAdmin();

        return view('admin.users', [
            'title' => 'Manage Users',
            'users' => User::latest()->paginate(15),
        ]);
    }

    public function reports(): View
    {
        $this->authorizeAdmin();

        return view('admin.reports', [
            'title' => 'Assessment Reports',
            'assessments' => Assessment::with('user')->latest()->paginate(15),
        ]);
    }

    public function questions(): View
    {
        $this->authorizeAdmin();

        return view('admin.questions', [
            'title' => 'Manage Questions',
            'questions' => Question::orderBy('category')->orderBy('sort_order')->get(),
        ]);
    }

    public function appointments(): View
    {
        $this->authorizeAdmin();

        return view('admin.appointments', [
            'title' => 'Counseling Requests',
            'appointments' => Appointment::latest()->paginate(15),
        ]);
    }

    public function storeQuestion(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        Question::create($request->validate([
            'category' => ['required', 'in:depression,anxiety,stress'],
            'question_text' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]));

        return back()->with('status', 'Question added.');
    }

    public function toggleQuestion(Question $question): RedirectResponse
    {
        $this->authorizeAdmin();

        $question->update(['is_active' => ! $question->is_active]);

        return back()->with('status', 'Question status updated.');
    }

    public function resources(): View
    {
        $this->authorizeAdmin();

        return view('admin.resources', [
            'title' => 'Manage Resources',
            'articles' => Article::latest()->get(),
        ]);
    }

    public function storeResource(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        Article::create($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
        ]));

        return back()->with('status', 'Resource added.');
    }
}
