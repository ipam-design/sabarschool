<?php

namespace App\Http\Controllers;

use App\Models\CurriculumPage;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    public function show(): View
    {
        $curriculum = CurriculumPage::query()->where('is_published', true)->first();

        return view('pages.curriculum', compact('curriculum'));
    }
}
