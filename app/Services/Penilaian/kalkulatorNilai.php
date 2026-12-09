<?php

namespace App\Services\Penilaian;

final class KalkulatorNilai
{
    public function __construct(
        private int $bobotNa = 2,
        private int $bobotSts = 1,
        private int $bobotSas = 2,
    ) {}

    /**
     * NA = rata-rata semua nilai yang terisi. Kosong tidak dihitung.
     * Kalau semuanya kosong, hasilnya null.
     */
    public function hitungNa(array $nilai): ?float
    {
        $terisi = [];
        foreach ($nilai as $n) {
            if ($n !== null && $n !== '') {
                $terisi[] = (float) $n;
            }
        }

        if ($terisi === []) {
            return null;
        }

        return array_sum($terisi) / count($terisi);
    }

    /**
     * Nilai rapor = (NA*2 + STS*1 + SAS*2) / 5, dibulatkan 1 desimal.
     * Kalau salah satu belum terisi, hasilnya null ("belum lengkap").
     */
    public function hitungNilaiRapor(?float $na, ?float $sts, ?float $sas): ?float
    {
        if ($na === null || $sts === null || $sas === null) {
            return null;
        }

        $totalBobot = $this->bobotNa + $this->bobotSts + $this->bobotSas;

        $hasil = ($na * $this->bobotNa
                + $sts * $this->bobotSts
                + $sas * $this->bobotSas) / $totalBobot;

        return round($hasil, 1);
    }

    /**
     * Rentang bersambung: <=50, >50..<=70, >70..<=90, >90.
     */
    public function rentang(float $nilai): string
    {
        return match (true) {
            $nilai <= 50 => 'perlu_pendampingan',
            $nilai <= 70 => 'perlu_penguatan',
            $nilai <= 90 => 'baik',
            default      => 'sangat_baik',
        };
    }
}