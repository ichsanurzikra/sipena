<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $mapel = MataPelajaran::withCount(['guru', 'nilai'])
            ->when($request->filled('q'), fn ($q) => $q->where('nama_mapel', 'like', "%{$request->q}%"))
            ->orderBy('nama_mapel')
            ->paginate(10)->withQueryString();

        return view('mapel.index', compact('mapel'));
    }

    public function create()
    {
        return view('mapel.form');
    }

    public function store(Request $request)
    {
        MataPelajaran::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('mapel.form', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $mapel->update($request->validate($this->rules($mapel->id), $this->messages()));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        if ($mapel->nilai()->exists()) {
            return back()->with('error', "Mapel {$mapel->nama_mapel} sudah memiliki data nilai dan tidak bisa dihapus.");
        }

        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'nama_mapel' => ['required', 'string', 'max:100', Rule::unique('mata_pelajaran', 'nama_mapel')->ignore($id)],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.unique'   => 'Mata pelajaran sudah ada.',
        ];
    }
}