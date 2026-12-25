<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageTestController extends Controller
{
    public function index(): View
    {
        $tests = LanguageTest::query()->orderByDesc('test_date')->orderByDesc('id')->get();

        return view('admin.language-tests.index', compact('tests'));
    }

    public function create(): View
    {
        return view('admin.language-tests.create', ['test' => new LanguageTest]);
    }

    public function store(Request $request): RedirectResponse
    {
        LanguageTest::create($this->validated($request));

        return redirect()->route('admin.jadwal-tes.index')->with('status', 'Jadwal tes berhasil ditambahkan.');
    }

    public function edit(LanguageTest $jadwal_te): View
    {
        return view('admin.language-tests.edit', ['test' => $jadwal_te]);
    }

    public function update(Request $request, LanguageTest $jadwal_te): RedirectResponse
    {
        $jadwal_te->update($this->validated($request));

        return redirect()->route('admin.jadwal-tes.index')->with('status', 'Jadwal tes berhasil diperbarui.');
    }

    public function destroy(LanguageTest $jadwal_te): RedirectResponse
    {
        $jadwal_te->delete();

        return redirect()->route('admin.jadwal-tes.index')->with('status', 'Jadwal tes berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(LanguageTest::TYPES)],
            'test_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:20'],
            'end_time' => ['nullable', 'string', 'max:20'],
            'location' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:0'],
            'registered_count' => ['required', 'integer', 'min:0', 'lte:quota'],
            'registration_deadline' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(LanguageTest::STATUSES)],
            'description' => ['nullable', 'string'],
        ]);
    }
}
