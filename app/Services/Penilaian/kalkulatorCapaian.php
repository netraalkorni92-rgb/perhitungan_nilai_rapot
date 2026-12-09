<?php

namespace App\Services\Penilaian;

final class KalkulatorCapaian
{
    private const DESKRIPSI_SUMATIF = [
        'perlu_pendampingan' => 'Perlu pendampingan dalam hal',
        'perlu_penguatan'    => 'Perlu penguatan dalam hal',
        'baik'               => 'Baik dalam hal',
        'sangat_baik'        => 'Sangat baik dalam hal',
    ];

    public function __construct(
        private KalkulatorNilai $kalkulator = new KalkulatorNilai(),
    ) {}

    /**
     * @param array<int, array{nama: string, nilai: float|int|string|null}> $materi
     *        Daftar lingkup materi sumatif milik SATU siswa, berurutan.
     * Hasil null jika belum ada satu pun nilai materi yang terisi.
     */
    public function susun(array $materi): ?string
    {
        $terisi = [];
        foreach ($materi as $m) {
            if ($m['nilai'] === null || $m['nilai'] === '') {
                continue;
            }
            $terisi[] = ['nama' => $m['nama'], 'nilai' => (float) $m['nilai']];
        }

        if ($terisi === []) {
            return null;
        }

        $nilai = array_column($terisi, 'nilai');
        $rentangTinggi = $this->kalkulator->rentang(max($nilai));
        $rentangRendah = $this->kalkulator->rentang(min($nilai));

        $kalimat = [$this->kalimat($rentangTinggi, $terisi)];

        if ($rentangRendah !== $rentangTinggi) {
            $kalimat[] = $this->kalimat($rentangRendah, $terisi);
        }

        return implode(' ', $kalimat);
    }

    private function kalimat(string $rentang, array $terisi): string
    {
        $nama = [];
        foreach ($terisi as $m) {
            if ($this->kalkulator->rentang($m['nilai']) === $rentang) {
                $nama[] = $m['nama'];
            }
        }

        return self::DESKRIPSI_SUMATIF[$rentang] . ' ' . implode(' ', $nama);
    }
}