<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LaporanController extends Controller
{
    // Halaman utama laporan
    public function index(Request $request)
    {
        $user = auth()->user();
        $mapelGuru = $user->isGuru() ? $user->mapel()->pluck('mata_pelajaran.id') : null;

        $siswa = Siswa::with('kelas')
            ->withCount(['nilai as nilai_count' => fn ($q) =>
                $q->when($mapelGuru !== null, fn ($w) => $w->whereIn('mapel_id', $mapelGuru))])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('nis', 'like', "%{$q}%"));
            })
            ->when($request->filled('kelas_id'), fn ($query) => $query->where('kelas_id', $request->kelas_id))
            ->orderBy('nama')
            ->paginate(10)->withQueryString();

        return view('laporan.index', [
            'siswa'       => $siswa,
            'daftarKelas' => Kelas::orderBy('nama_kelas')->get(),
            'daftarMapel' => $this->mapelBoleh(),
        ]);
    }

    // Laporan hasil belajar satu siswa
    public function rapor(Request $request, Siswa $siswa)
    {
        $user = auth()->user();
        $siswa->load('kelas');

        $nilai = Nilai::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->when($user->isGuru(), fn ($q) =>
                $q->whereIn('mapel_id', $user->mapel()->pluck('mata_pelajaran.id')))
            ->get()
            ->sortBy(fn ($n) => $n->mapel->nama_mapel)
            ->values();

        if ($nilai->isEmpty()) {
            return back()->with('error', "Siswa {$siswa->nama} belum memiliki nilai untuk dicetak.");
        }

        $rata = round($nilai->avg('nilai_akhir'), 2);

        // QR Code berisi tautan verifikasi bertanda tangan digital
        $urlVerifikasi = URL::signedRoute('laporan.verifikasi', ['siswa' => $siswa->id]);
        $qr = base64_encode((string) QrCode::format('svg')->size(120)->margin(0)->generate($urlVerifikasi));

        $pdf = Pdf::loadView('laporan.rapor', [
            'siswa'        => $siswa,
            'nilai'        => $nilai,
            'rata'         => $rata,
            'predikatRata' => Nilai::predikat($rata),
            'qr'           => $qr,
            'tahunAjaran'  => $this->tahunAjaran(),
            'tanggal'      => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan_' . Str::slug($siswa->nama, '_') . '_' . $siswa->nis . '.pdf';

        return $request->boolean('unduh') ? $pdf->download($namaFile) : $pdf->stream($namaFile);
    }

    // Rekap nilai satu kelas untuk satu mata pelajaran
    public function rekap(Request $request)
    {
        $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => ['required', 'exists:mata_pelajaran,id'],
        ], [
            'kelas_id.required' => 'Pilih kelas terlebih dahulu.',
            'mapel_id.required' => 'Pilih mata pelajaran terlebih dahulu.',
        ]);

        $mapel = $this->mapelBoleh()->firstWhere('id', (int) $request->mapel_id);
        abort_if(! $mapel, 403, 'Anda tidak mengampu mata pelajaran tersebut.');

        $kelas = Kelas::findOrFail($request->kelas_id);

        $siswa = Siswa::where('kelas_id', $kelas->id)
            ->with(['nilai' => fn ($q) => $q->where('mapel_id', $mapel->id)])
            ->orderBy('nama')
            ->get();

        $dinilai = $siswa->filter(fn ($s) => $s->nilai->isNotEmpty());

        if ($dinilai->isEmpty()) {
            return back()->with('error', "Belum ada nilai {$mapel->nama_mapel} untuk kelas {$kelas->nama_kelas}.");
        }

        $akhir = $dinilai->map(fn ($s) => (float) $s->nilai->first()->nilai_akhir);

        $ringkas = [
            'rata'      => round($akhir->avg(), 2),
            'tertinggi' => $akhir->max(),
            'terendah'  => $akhir->min(),
            'dinilai'   => $dinilai->count(),
            'total'     => $siswa->count(),
            'sebaran'   => $dinilai->countBy(fn ($s) => $s->nilai->first()->predikat),
        ];

        $pdf = Pdf::loadView('laporan.rekap', [
            'kelas'       => $kelas,
            'mapel'       => $mapel,
            'siswa'       => $siswa,
            'ringkas'     => $ringkas,
            'tahunAjaran' => $this->tahunAjaran(),
            'tanggal'     => now()->translatedFormat('d F Y'),
            'pencetak'    => auth()->user()->name,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Rekap_' . Str::slug($mapel->nama_mapel, '_') . '_' . Str::slug($kelas->nama_kelas, '_') . '.pdf';

        return $request->boolean('unduh') ? $pdf->download($namaFile) : $pdf->stream($namaFile);
    }

    // Halaman publik tujuan QR Code (dilindungi tanda tangan digital)
    public function verifikasi(Siswa $siswa)
    {
        $siswa->load('kelas');
        $jumlah = $siswa->nilai()->count();
        $rata = $jumlah ? round($siswa->nilai()->avg('nilai_akhir'), 2) : null;

        return view('laporan.verifikasi', compact('siswa', 'jumlah', 'rata'));
    }

    private function mapelBoleh()
    {
        $user = auth()->user();

        return $user->isAdmin()
            ? MataPelajaran::orderBy('nama_mapel')->get()
            : $user->mapel()->orderBy('nama_mapel')->get();
    }

    // Tahun ajaran dimulai bulan Juli
    private function tahunAjaran(): string
    {
        $now = now();
        $y = $now->year;

        return $now->month >= 7 ? $y . '/' . ($y + 1) : ($y - 1) . '/' . $y;
    }
}