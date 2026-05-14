<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mood' => ['required', 'in:Happy,Neutral,Sad,Stressed,Calm'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        Auth::user()->moodEntries()->create([
            ...$validated,
            'entry_date' => now()->toDateString(),
        ]);

        return back()->with('status', 'Mood logged for today.');
    }
}
