<?php

namespace App\Services\Penilaian;

use App\Models\NilaiFormatif;
use App\Models\NilaiSumatif;
use App\Models\NilaiUjian;
use App\Models\Penugasan;
use App\Models\Semester;

final class HitungRapor
{
    public function __construct(
        private KalkulatorNilai $nilai = new KalkulatorNilai(),
        private KalkulatorCapaian $capaian = new KalkulatorCapaian(),
    ) {}

    public function hitung(int $siswaId, Penugasan $penugasan, Semester $semester): array
    {
        $kunci = [
            'siswa_id' => $siswaId,
            'penugasan_id' => $penugasan->id,
            'semester_id' => $semester->id,
        ];

        $formatif = NilaiFormatif::where($kunci)
            ->with('tujuanPembelajaran')->get()
            ->sortBy('tujuanPembelajaran.urutan')->values()
            ->map(fn ($n) => [
                'nama' => 'TP-' . $n->tujuanPembelajaran->urutan,
                'nilai' => $n->nilai === null ? null : (float) $n->nilai,
            ])->all();

        $sumatif = NilaiSumatif::where($kunci)
            ->with('lingkupMateri')->get()
            ->sortBy('lingkupMateri.urutan')->values()
            ->map(fn ($n) => [
                'nama' => $n->lingkupMateri->nama,
                'nilai' => $n->nilai === null ? null : (float) $n->nilai,
            ])->all();

        $ujian = NilaiUjian::where($kunci)->pluck('nilai', 'jenis');
        $sts = isset($ujian['STS']) ? (float) $ujian['STS'] : null;
        $sas = isset($ujian['SAS']) ? (float) $ujian['SAS'] : null;

        $na = $this->nilai->hitungNa(
            array_column([...$formatif, ...$sumatif], 'nilai')
        );
        $nilaiRapor = $this->nilai->hitungNilaiRapor($na, $sts, $sas);

        return [
            'na' => $na,
            'sts' => $sts,
            'sas' => $sas,
            'nilai_rapor' => $nilaiRapor,
            'lengkap' => $nilaiRapor !== null,
            'capaian' => $this->capaian->susun($sumatif),
            // bahan untuk halaman "rincian perhitungan"
            'masukan' => ['formatif' => $formatif, 'sumatif' => $sumatif],
        ];
    }
}