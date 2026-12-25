<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()->orderBy('id')->get();

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create', ['program' => new StudyProgram]);
    }

    public function store(Request $request): RedirectResponse
    {
        StudyProgram::create($this->validated($request));

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program_studi): View
    {
        return view('admin.study-programs.edit', ['program' => $program_studi]);
    }

    public function update(Request $request, StudyProgram $program_studi): RedirectResponse
    {
        $program_studi->update($this->validated($request));

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program_studi): RedirectResponse
    {
        $program_studi->delete();

        return redirect()->route('admin.program-studi.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
