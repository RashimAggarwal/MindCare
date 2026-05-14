<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'title' => 'MindCare - Mental Health Self Assessment',
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'title' => 'About MindCare',
        ]);
    }
}
