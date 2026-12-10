<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $guru = User::where('role', 'guru')->with('mapel')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
            })
            ->when($request->filled('mapel_id'), fn ($query) =>
                $query->whereHas('mapel', fn ($m) => $m->where('mata_pelajaran.id', $request->mapel_id)))
            ->orderBy('name')
            ->paginate(10)->withQueryString();

        $daftarMapel = MataPelajaran::orderBy('nama_mapel')->get();

        return view('guru.index', compact('guru', 'daftarMapel'));
    }

    public function create()
    {
        return view('guru.form', ['daftarMapel' => MataPelajaran::orderBy('nama_mapel')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $guru = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'guru',
        ]);
        $guru->mapel()->sync($data['mapel'] ?? []);

        return redirect()->route('guru.index')->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function edit(User $guru)
    {
        abort_if($guru->role !== 'guru', 404);

        return view('guru.form', [
            'guru'        => $guru->load('mapel'),
            'daftarMapel' => MataPelajaran::orderBy('nama_mapel')->get(),
        ]);
    }

    public function update(Request $request, User $guru)
    {
        abort_if($guru->role !== 'guru', 404);

        $data = $request->validate($this->rules($guru->id), $this->messages());

        $guru->name  = $data['name'];
        $guru->email = $data['email'];
        if (! empty($data['password'])) {
            $guru->password = Hash::make($data['password']);
        }
        $guru->save();
        $guru->mapel()->sync($data['mapel'] ?? []);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_if($guru->role !== 'guru', 404);

        $guru->delete(); // nilai yang pernah diinput tetap ada (guru_id menjadi NULL)

        return redirect()->route('guru.index')->with('success', 'Akun guru berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:6'],
            'mapel'    => ['nullable', 'array'],
            'mapel.*'  => ['exists:mata_pelajaran,id'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'     => 'Nama guru wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ];
    }
}