<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function program(): View
    {
        $programs = StudyProgram::query()->orderBy('id')->get();

        return view('program', compact('programs'));
    }

    public function fasilitas(): View
    {
        $facilities = Facility::query()->orderBy('id')->get();

        return view('fasilitas', compact('facilities'));
    }
}
