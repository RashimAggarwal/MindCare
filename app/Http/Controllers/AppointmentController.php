<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function create(): View
    {
        return view('appointment', [
            'title' => 'Counseling Request',
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'concern' => ['required', 'string', 'max:1200'],
        ]);

        Appointment::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        return back()->with('status', 'Your counseling request has been recorded.');
    }
}
