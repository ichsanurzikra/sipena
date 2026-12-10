<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Guru hanya melihat nilai dari mapel yang diampu
        $mapelIds = $user->isGuru() ? $user->mapel()->pluck('mata_pelajaran.id') : null;

        $nilai = fn () => Nilai::query()
            ->when($mapelIds !== null, fn ($q) => $q->whereIn('nilai.mapel_id', $mapelIds));

        // Kartu statistik
        if ($user->isAdmin()) {
            $stats = [
                ['label' => 'Total Siswa', 'value' => Siswa::count(), 'class' => 'c-blue', 'icon' => 'users'],
                ['label' => 'Total Guru', 'value' => User::where('role', 'guru')->count(), 'class' => 'c-green', 'icon' => 'user'],
                ['label' => 'Total Kelas', 'value' => Kelas::count(), 'class' => 'c-purple', 'icon' => 'grid'],
                ['label' => 'Mata Pelajaran', 'value' => MataPelajaran::count(), 'class' => 'c-teal', 'icon' => 'book'],
            ];
        } else {
            $stats = [
                ['label' => 'Total Siswa', 'value' => Siswa::count(), 'class' => 'c-blue', 'icon' => 'users'],
                ['label' => 'Total Kelas', 'value' => Kelas::count(), 'class' => 'c-purple', 'icon' => 'grid'],
                ['label' => 'Mapel Diampu', 'value' => $mapelIds->count(), 'class' => 'c-teal', 'icon' => 'book'],
                ['label' => 'Nilai Terinput', 'value' => $nilai()->count(), 'class' => 'c-green', 'icon' => 'edit'],
            ];
        }

        // Grafik 1: rata-rata nilai akhir per mata pelajaran
        $rataMapel = $nilai()
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'nilai.mapel_id')
            ->selectRaw('mata_pelajaran.nama_mapel as nama, ROUND(AVG(nilai.nilai_akhir), 2) as rata')
            ->groupBy('mata_pelajaran.nama_mapel')
            ->orderBy('nama')
            ->get();

        // Grafik 2: perbandingan rata-rata tugas, UTS, UAS per tingkat kelas
        $perTingkat = $nilai()
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->selectRaw('kelas.tingkat, ROUND(AVG(nilai.tugas), 2) as tugas, ROUND(AVG(nilai.uts), 2) as uts, ROUND(AVG(nilai.uas), 2) as uas')
            ->groupBy('kelas.tingkat')
            ->orderByRaw("FIELD(kelas.tingkat, 'X', 'XI', 'XII')")
            ->get();

        // Aktivitas terbaru
        $aktivitas = $nilai()->with(['siswa', 'mapel'])
            ->latest('nilai.updated_at')->take(5)->get();

        return view('dashboard', compact('stats', 'rataMapel', 'perTingkat', 'aktivitas'));
    }
}