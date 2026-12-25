<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tests = LanguageTest::query()->get(['quota', 'registered_count']);

        return view('admin.dashboard', [
            'totalTests' => LanguageTest::query()->count(),
            'openTests' => LanguageTest::query()->where('status', LanguageTest::STATUS_OPEN)->count(),
            'totalQuota' => $tests->sum('quota'),
            'remainingQuota' => $tests->sum(fn (LanguageTest $test) => max(0, $test->quota - $test->registered_count)),
            'totalPosts' => Post::query()->count(),
            'recentAnnouncements' => Post::query()->where('type', Post::TYPE_PENGUMUMAN)->count(),
            'upcomingTests' => LanguageTest::query()->ordered()->limit(5)->get(),
            'recentPosts' => Post::query()->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get(),
        ]);
    }
}
