<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\MoodEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        return view('dashboard', [
            'title' => 'User Dashboard',
            'assessments' => $user->assessments()->latest()->take(5)->get(),
            'moods' => $user->moodEntries()->latest('entry_date')->take(7)->get()->reverse(),
            'appointments' => Appointment::query()->where('user_id', $user->id)->latest()->take(3)->get(),
        ]);
    }

    public function history(): View
    {
        return view('history', [
            'title' => 'Assessment History',
            'assessments' => Auth::user()->assessments()->latest()->paginate(12),
        ]);
    }

    public function profile(): View
    {
        return view('profile', [
            'title' => 'Profile Settings',
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'between:10,100'],
            'gender' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        Auth::user()->update($validated);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        Auth::user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('status', 'Password updated successfully.');
    }
}
