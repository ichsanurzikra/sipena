<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMapel = $this->mapelBoleh();

        $kelas = $mapel = $siswa = null;

        if ($request->filled('kelas_id') && $request->filled('mapel_id')) {
            $kelas = Kelas::findOrFail($request->kelas_id);
            $mapel = $daftarMapel->firstWhere('id', (int) $request->mapel_id);

            abort_if(! $mapel, 403, 'Anda tidak mengampu mata pelajaran tersebut.');

            $siswa = Siswa::where('kelas_id', $kelas->id)
                ->with(['nilai' => fn ($q) => $q->where('mapel_id', $mapel->id)])
                ->orderBy('nama')
                ->get();
        }

        return view('nilai.index', compact('daftarKelas', 'daftarMapel', 'kelas', 'mapel', 'siswa'));
    }

    // Simpan nilai satu kelas sekaligus
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'       => ['required', 'exists:kelas,id'],
            'mapel_id'       => ['required', 'exists:mata_pelajaran,id'],
            'nilai'          => ['required', 'array'],
            'nilai.*.tugas'  => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uts'    => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uas'    => ['nullable', 'numeric', 'between:0,100'],
        ], [
            'nilai.*.tugas.numeric' => 'Nilai tugas harus berupa angka.',
            'nilai.*.tugas.between' => 'Nilai tugas harus antara 0 sampai 100.',
            'nilai.*.uts.numeric'   => 'Nilai UTS harus berupa angka.',
            'nilai.*.uts.between'   => 'Nilai UTS harus antara 0 sampai 100.',
            'nilai.*.uas.numeric'   => 'Nilai UAS harus berupa angka.',
            'nilai.*.uas.between'   => 'Nilai UAS harus antara 0 sampai 100.',
        ]);

        $mapel = $this->mapelBoleh()->firstWhere('id', (int) $request->mapel_id);
        abort_if(! $mapel, 403, 'Anda tidak mengampu mata pelajaran tersebut.');

        $idSiswaKelas = Siswa::where('kelas_id', $request->kelas_id)->pluck('id')->all();
        $tersimpan = 0;

        foreach ($request->nilai as $siswaId => $n) {
            // Hanya siswa yang memang ada di kelas ini
            if (! in_array((int) $siswaId, $idSiswaKelas, true)) {
                continue;
            }

            // Baris yang semuanya kosong dilewati
            if (($n['tugas'] ?? null) === null && ($n['uts'] ?? null) === null && ($n['uas'] ?? null) === null) {
                continue;
            }

            $tugas = (float) ($n['tugas'] ?? 0);
            $uts   = (float) ($n['uts'] ?? 0);
            $uas   = (float) ($n['uas'] ?? 0);
            $akhir = Nilai::hitung($tugas, $uts, $uas);

            Nilai::updateOrCreate(
                ['siswa_id' => $siswaId, 'mapel_id' => $mapel->id],
                [
                    'guru_id'     => auth()->id(),
                    'tugas'       => $tugas,
                    'uts'         => $uts,
                    'uas'         => $uas,
                    'nilai_akhir' => $akhir,
                    'predikat'    => Nilai::predikat($akhir),
                ]
            );
            $tersimpan++;
        }

        return redirect()
            ->route('nilai.index', ['kelas_id' => $request->kelas_id, 'mapel_id' => $mapel->id])
            ->with('success', "Nilai {$tersimpan} siswa berhasil disimpan.");
    }

    // Hapus satu nilai siswa
    public function destroy(Nilai $nilai)
    {
        $mengampu = auth()->user()->mapel()->where('mata_pelajaran.id', $nilai->mapel_id)->exists();
        abort_if(! $mengampu, 403, 'Anda tidak mengampu mata pelajaran tersebut.');

        $kelasId = $nilai->siswa->kelas_id;
        $mapelId = $nilai->mapel_id;
        $nilai->delete();

        return redirect()
            ->route('nilai.index', ['kelas_id' => $kelasId, 'mapel_id' => $mapelId])
            ->with('success', 'Nilai siswa berhasil dihapus.');
    }

    // Admin: semua mapel. Guru: hanya mapel yang diampu.
    private function mapelBoleh()
    {
        $user = auth()->user();

        return $user->isAdmin()
            ? MataPelajaran::orderBy('nama_mapel')->get()
            : $user->mapel()->orderBy('nama_mapel')->get();
    }
}