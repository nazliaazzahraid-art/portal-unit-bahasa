<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()->orderBy('id')->get();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(Request $request): RedirectResponse
    {
        Facility::create($this->validated($request));

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $fasilita): View
    {
        return view('admin.facilities.edit', ['facility' => $fasilita]);
    }

    public function update(Request $request, Facility $fasilita): RedirectResponse
    {
        $fasilita->update($this->validated($request));

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $fasilita): RedirectResponse
    {
        $fasilita->delete();

        return redirect()->route('admin.fasilitas.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
