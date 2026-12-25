<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(): View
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

        return view('admin.profiles.edit', compact('profiles'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_judul' => ['required', 'string', 'max:255'],
            'hero_deskripsi' => ['required', 'string'],
            'sambutan_nama' => ['required', 'string', 'max:255'],
            'sambutan_jabatan' => ['required', 'string', 'max:255'],
            'sambutan_pesan' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
        ]);

        foreach ($data as $key => $content) {
            Profile::updateOrCreate(['key' => $key], ['content' => $content]);
        }

        return redirect()->route('admin.profil.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}
