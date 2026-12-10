<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    // READ: daftar + pencarian + filter + pagination
    public function index(Request $request)
    {
        $siswa = Siswa::with('kelas')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")
                                           ->orWhere('nis', 'like', "%{$q}%"));
            })
            ->when($request->filled('kelas_id'), fn ($query) => $query->where('kelas_id', $request->kelas_id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.index', compact('siswa', 'daftarKelas'));
    }

    // CREATE: form
    public function create()
    {
        return view('siswa.create', [
            'daftarKelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    // CREATE: simpan
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // UPDATE: form
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', [
            'siswa'       => $siswa,
            'daftarKelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    // UPDATE: simpan
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate($this->rules($siswa->id), $this->messages());

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'nis'      => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($id)],
            'nama'     => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'foto'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nis.required'      => 'NIS wajib diisi.',
            'nis.unique'        => 'NIS sudah terdaftar.',
            'nama.required'     => 'Nama siswa wajib diisi.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'foto.image'        => 'File harus berupa gambar.',
            'foto.mimes'        => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'          => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}