<?php

namespace App\Http\Controllers;

use App\Models\LanguageTest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageTestController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string', Rule::in(['all', ...LanguageTest::TYPES])],
            'status' => ['nullable', 'string', Rule::in(['all', ...LanguageTest::STATUSES])],
        ]);

        $type = $validated['type'] ?? 'all';
        $status = $validated['status'] ?? 'all';

        $tests = LanguageTest::query()
            ->ofType($type === 'all' ? null : $type)
            ->ofStatus($status === 'all' ? null : $status)
            ->ordered()
            ->get();

        $typeOptions = array_merge(
            ['all' => 'Semua'],
            array_map(
                fn (string $value): string => LanguageTest::TYPE_LABELS[$value] ?? $value,
                array_combine(LanguageTest::TYPES, LanguageTest::TYPES)
            )
        );

        $statusOptions = ['all' => 'Semua', ...array_combine(LanguageTest::STATUSES, LanguageTest::STATUSES)];

        return view('jadwal-tes', compact('tests', 'type', 'status', 'typeOptions', 'statusOptions'));
    }
}
