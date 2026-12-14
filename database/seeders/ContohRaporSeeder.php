<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\LingkupMateri;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\NilaiSumatif;
use App\Models\NilaiUjian;
use App\Models\Penugasan;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TujuanPembelajaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContohRaporSeeder extends Seeder
{
      public function run(): void
    {
        $ta = TahunAjaran::firstOrCreate(['nama' => '2026/2027'], ['aktif' => true]);
        $semester = Semester::firstOrCreate(['tahun_ajaran_id' => $ta->id, 'jenis' => 'ganjil']);

        $guru = User::firstOrCreate(
            ['email' => 'guru.contoh@rapor.test'],
            ['name' => 'Guru Contoh', 'password' => 'Rapor12345']
        );

        $mapel = Mapel::firstOrCreate(
            ['kode' => 'BIN'],
            ['nama' => 'Bahasa Indonesia', 'urutan_cetak' => 1]
        );

        $kelas = Kelas::firstOrCreate([
            'tahun_ajaran_id' => $ta->id, 'tingkat' => 'IX', 'rombel' => 'B',
        ]);

        $penugasan = Penugasan::firstOrCreate([
            'guru_id' => $guru->id, 'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id, 'tahun_ajaran_id' => $ta->id,
        ]);

        $siswa = Siswa::firstOrCreate(
            ['nama' => 'AGENG PUTRA MARSELINO'],
            ['nis' => '6026', 'nisn' => '0119501066', 'jenis_kelamin' => 'L']
        );

        AnggotaKelas::firstOrCreate(
            ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $ta->id],
            ['kelas_id' => $kelas->id, 'no_absen' => 1]
        );

        $kunci = [
            'siswa_id' => $siswa->id,
            'penugasan_id' => $penugasan->id,
            'semester_id' => $semester->id,
        ];

        // TP-1 sampai TP-5 (TP-5 sengaja kosong, seperti di Excel)
        $nilaiTp = [1 => 100, 2 => 85, 3 => 100, 4 => 82, 5 => null];
        foreach ($nilaiTp as $urutan => $nilai) {
            $tp = TujuanPembelajaran::firstOrCreate(
                ['mapel_id' => $mapel->id, 'tingkat' => 'IX', 'jenis_semester' => 'ganjil', 'urutan' => $urutan],
                ['teks' => "Tujuan pembelajaran $urutan"]
            );
            NilaiFormatif::updateOrCreate(
                $kunci + ['tujuan_pembelajaran_id' => $tp->id],
                ['nilai' => $nilai]
            );
        }

        // M-1 sampai M-3
        $nilaiMateri = [1 => 86, 2 => 88, 3 => 80];
        foreach ($nilaiMateri as $urutan => $nilai) {
            $lm = LingkupMateri::firstOrCreate(
                ['mapel_id' => $mapel->id, 'tingkat' => 'IX', 'jenis_semester' => 'ganjil', 'urutan' => $urutan],
                ['nama' => "Materi $urutan."]
            );
            NilaiSumatif::updateOrCreate(
                $kunci + ['lingkup_materi_id' => $lm->id],
                ['nilai' => $nilai]
            );
        }

        NilaiUjian::updateOrCreate($kunci + ['jenis' => 'STS'], ['nilai' => 80]);
        NilaiUjian::updateOrCreate($kunci + ['jenis' => 'SAS'], ['nilai' => 0]);
    }
}
