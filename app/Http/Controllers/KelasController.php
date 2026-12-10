<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::withCount('siswa')
            ->when($request->filled('q'), fn ($q) => $q->where('nama_kelas', 'like', "%{$request->q}%"))
            ->when($request->filled('tingkat'), fn ($q) => $q->where('tingkat', $request->tingkat))
            ->orderBy('tingkat')->orderBy('nama_kelas')
            ->paginate(10)->withQueryString();

        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.form');
    }

    public function store(Request $request)
    {
        Kelas::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.form', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $kelas->update($request->validate($this->rules($kelas->id), $this->messages()));

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->siswa()->exists()) {
            return back()->with('error', "Kelas {$kelas->nama_kelas} masih memiliki siswa dan tidak bisa dihapus.");
        }

        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'nama_kelas' => ['required', 'string', 'max:30', Rule::unique('kelas', 'nama_kelas')->ignore($id)],
            'tingkat'    => ['required', Rule::in(['X', 'XI', 'XII'])],
            'jurusan'    => ['required', Rule::in(['IPA', 'IPS'])],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas sudah ada.',
            'tingkat.required'    => 'Tingkat wajib dipilih.',
            'jurusan.required'    => 'Jurusan wajib dipilih.',
        ];
    }
}