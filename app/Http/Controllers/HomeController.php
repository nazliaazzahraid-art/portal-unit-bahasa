<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Profile;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profiles = Profile::valuesFor([
            'hero_judul',
            'hero_deskripsi',
            'sambutan_nama',
            'sambutan_jabatan',
            'sambutan_pesan',
            'visi',
            'misi',
        ]);

        $tests = LanguageTest::query()
            ->where('test_date', '>=', now()->toDateString())
            ->ordered()
            ->limit(3)
            ->get();

        $berita = Post::query()
            ->published()
            ->ofType(Post::TYPE_BERITA)
            ->ordered()
            ->limit(3)
            ->get();

        $pengumuman = Post::query()
            ->published()
            ->ofType(Post::TYPE_PENGUMUMAN)
            ->ordered()
            ->limit(3)
            ->get();

        $programs = StudyProgram::query()->orderBy('id')->get();
        $facilities = Facility::query()->orderBy('id')->get();

        return view('home', compact('profiles', 'tests', 'berita', 'pengumuman', 'programs', 'facilities'));
    }
}
