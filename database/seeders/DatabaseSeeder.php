<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun
        User::create([
            'name' => 'Administrator', 'email' => 'admin@sipena.test',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);
        $guru1 = User::create([
            'name' => 'Budi Hartono', 'email' => 'guru@sipena.test',
            'password' => Hash::make('password'), 'role' => 'guru',
        ]);
        $guru2 = User::create([
            'name' => 'Rina Marlina', 'email' => 'rina@sipena.test',
            'password' => Hash::make('password'), 'role' => 'guru',
        ]);

        // Kelas
        $daftarKelas = [
            ['X IPA 1', 'X', 'IPA'], ['XI IPA 1', 'XI', 'IPA'], ['XI IPS 1', 'XI', 'IPS'],
            ['XII IPA 1', 'XII', 'IPA'], ['XII IPS 1', 'XII', 'IPS'],
        ];
        $kelas = [];
        foreach ($daftarKelas as [$nama, $tingkat, $jurusan]) {
            $kelas[$nama] = Kelas::create([
                'nama_kelas' => $nama, 'tingkat' => $tingkat, 'jurusan' => $jurusan,
            ]);
        }

        // Mata pelajaran
        $mapel = [];
        foreach (['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia',
                  'Bahasa Inggris', 'Sejarah', 'Ekonomi', 'Geografi', 'Sosiologi'] as $nama) {
            $mapel[$nama] = MataPelajaran::create(['nama_mapel' => $nama]);
        }

        // Guru mengampu mapel
        $guru1->mapel()->attach([$mapel['Matematika']->id, $mapel['Fisika']->id, $mapel['Kimia']->id]);
        $guru2->mapel()->attach([$mapel['Bahasa Indonesia']->id, $mapel['Bahasa Inggris']->id]);

        // Siswa
        $namaSiswa = [
            ['Ahmad Rizki', 'XI IPA 1'], ['Siti Nurhaliza', 'XI IPA 1'],
            ['Budi Santoso', 'XI IPS 1'], ['Dewi Anggraini', 'XII IPA 1'],
            ['Rizky Pratama', 'XII IPS 1'], ['Andi Saputra', 'X IPA 1'],
            ['Nur Aisyah', 'X IPA 1'], ['Fajar Ramadhan', 'XI IPA 1'],
            ['Putri Maharani', 'XII IPA 1'], ['Hafiz Alfarizi', 'XII IPS 1'],
        ];
        $siswa = [];
        foreach ($namaSiswa as $i => [$nama, $namaKelas]) {
            $siswa[] = Siswa::create([
                'kelas_id' => $kelas[$namaKelas]->id,
                'nis' => str_pad((string) (1001 + $i), 6, '0', STR_PAD_LEFT),
                'nama' => $nama,
            ]);
        }

        // Nilai contoh untuk Matematika dan Fisika
        foreach ($siswa as $s) {
            foreach (['Matematika', 'Fisika'] as $namaMapel) {
                $t = rand(65, 95); $m = rand(65, 95); $a = rand(65, 95);
                $akhir = Nilai::hitung($t, $m, $a);
                Nilai::create([
                    'siswa_id' => $s->id,
                    'mapel_id' => $mapel[$namaMapel]->id,
                    'guru_id' => $guru1->id,
                    'tugas' => $t, 'uts' => $m, 'uas' => $a,
                    'nilai_akhir' => $akhir,
                    'predikat' => Nilai::predikat($akhir),
                ]);
            }
        }
    }
}