<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BiodataController extends Controller
{
    public function index()
    {
        $biodatas = Biodata::latest()->get();
        return view('biodata.index', compact('biodatas'));
    }

    public function create()
    {
        return view('biodata.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'           => ['required', 'string', 'max:20', 'unique:biodatas,nim'],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'program_studi' => ['required', Rule::in(['TI', 'SI', 'MI'])],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date'],
            'no_hp'         => ['required', 'numeric', 'digits_between:8,15'],
            'alamat'        => ['required', 'string'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $validated['user_id'] = auth()->id();

        Biodata::create($validated);

        return redirect('/biodata')->with('success', 'Data biodata berhasil disimpan.');
    }

    public function edit($id)
    {
        $biodata = Biodata::findOrFail($id);
        return view('biodata.edit', compact('biodata'));
    }

    public function update(Request $request, $id)
    {
        $biodata = Biodata::findOrFail($id);

        $validated = $request->validate([
            'nim'           => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')->ignore($biodata->id)],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'program_studi' => ['required', Rule::in(['TI', 'SI', 'MI'])],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date'],
            'no_hp'         => ['required', 'numeric', 'digits_between:8,15'],
            'alamat'        => ['required', 'string'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
                Storage::disk('public')->delete($biodata->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($validated);

        return redirect('/biodata')->with('success', 'Data biodata berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $biodata = Biodata::findOrFail($id);

        if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
            Storage::disk('public')->delete($biodata->foto);
        }

        $biodata->delete();

        return redirect('/biodata')->with('success', 'Data biodata berhasil dihapus.');
    }
}
