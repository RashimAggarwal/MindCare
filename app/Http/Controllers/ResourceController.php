<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        return view('resources', [
            'title' => 'Support Resources',
            'articles' => Article::query()->where('is_published', true)->latest()->get(),
        ]);
    }
}
