<?php

namespace Tests\Unit;

use App\Services\Penilaian\KalkulatorCapaian;
use PHPUnit\Framework\TestCase;

class KalkulatorCapaianTest extends TestCase
{
    public function test_satu_rentang_ditulis_sekali(): void
    {
        $hasil = (new KalkulatorCapaian())->susun([
            ['nama' => 'Materi A.', 'nilai' => 86],
            ['nama' => 'Materi B.', 'nilai' => 88],
            ['nama' => 'Materi C.', 'nilai' => 80],
        ]);

        $this->assertSame('Baik dalam hal Materi A. Materi B. Materi C.', $hasil);
    }

    public function test_dua_rentang_digabung_tertinggi_lalu_terendah(): void
    {
        $hasil = (new KalkulatorCapaian())->susun([
            ['nama' => 'Materi A.', 'nilai' => 95],
            ['nama' => 'Materi B.', 'nilai' => 60],
            ['nama' => 'Materi C.', 'nilai' => 92],
        ]);

        $this->assertSame(
            'Sangat baik dalam hal Materi A. Materi C. Perlu penguatan dalam hal Materi B.',
            $hasil
        );
    }

    public function test_materi_kosong_dilewati(): void
    {
        $hasil = (new KalkulatorCapaian())->susun([
            ['nama' => 'Materi A.', 'nilai' => 80],
            ['nama' => 'Materi B.', 'nilai' => null],
        ]);

        $this->assertSame('Baik dalam hal Materi A.', $hasil);
    }

    public function test_nol_yang_diketik_dihitung_sebagai_nilai(): void
    {
        $hasil = (new KalkulatorCapaian())->susun([
            ['nama' => 'Materi A.', 'nilai' => 80],
            ['nama' => 'Materi B.', 'nilai' => 0],
        ]);

        $this->assertSame(
            'Baik dalam hal Materi A. Perlu pendampingan dalam hal Materi B.',
            $hasil
        );
    }

    public function test_semua_kosong_hasilnya_null(): void
    {
        $hasil = (new KalkulatorCapaian())->susun([
            ['nama' => 'Materi A.', 'nilai' => null],
        ]);

        $this->assertNull($hasil);
    }
}
