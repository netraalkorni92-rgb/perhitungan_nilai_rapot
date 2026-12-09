<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\Penilaian\KalkulatorNilai;
class KalkulatorNilaiTest extends TestCase
{
   public function test_na_adalah_rata_rata_nilai_yang_terisi(): void
    {
        $k = new KalkulatorNilai();

        $this->assertSame(80.0, $k->hitungNa([80, 70, 90]));
        $this->assertSame(80.0, $k->hitungNa([80, null, '', 80]));
    }

    public function test_na_kosong_semua_hasilnya_null(): void
    {
        $this->assertNull((new KalkulatorNilai())->hitungNa([null, '']));
    }

    public function test_nilai_rapor_memakai_bobot_2_1_2(): void
    {
        // (80*2 + 70*1 + 90*2) / 5 = 82
        $this->assertSame(82.0, (new KalkulatorNilai())->hitungNilaiRapor(80, 70, 90));
    }

    public function test_nilai_rapor_dibulatkan_satu_desimal(): void
    {
        // (80.3*2 + 70 + 75*2) / 5 = 76.12 -> 76.1
        $this->assertSame(76.1, (new KalkulatorNilai())->hitungNilaiRapor(80.3, 70, 75));
    }

    public function test_nilai_rapor_null_jika_belum_lengkap(): void
    {
        $k = new KalkulatorNilai();

        $this->assertNull($k->hitungNilaiRapor(null, 70, 90));
        $this->assertNull($k->hitungNilaiRapor(80, null, 90));
        $this->assertNull($k->hitungNilaiRapor(80, 70, null));
    }

    public function test_rentang_bersambung_untuk_desimal(): void
    {
        $k = new KalkulatorNilai();

        $this->assertSame('perlu_pendampingan', $k->rentang(50.0));
        $this->assertSame('perlu_penguatan', $k->rentang(50.5));
        $this->assertSame('perlu_penguatan', $k->rentang(70.0));
        $this->assertSame('baik', $k->rentang(70.1));
        $this->assertSame('baik', $k->rentang(90.0));
        $this->assertSame('sangat_baik', $k->rentang(90.1));
    }


        public function test_nilai_nol_dihitung_bukan_dianggap_kosong(): void
    {
        // 0 yang diketik guru adalah nilai, berbeda dari kolom kosong
        $this->assertSame(51.5, (new KalkulatorNilai())->hitungNilaiRapor(88.7142857, 80, 0));
    }

    public function test_cocok_dengan_excel_baris_ageng(): void
    {
        $k = new KalkulatorNilai();

        // Excel INPUT NILAI SUMATIF baris 6: TP-5 kosong, STS 80, SAS 0
        $na = $k->hitungNa([100, 85, 100, 82, null, 86, 88, 80]);

        $this->assertEqualsWithDelta(88.7142857, $na, 0.0000001);
        $this->assertSame(51.5, $k->hitungNilaiRapor($na, 80, 0));
    }

    public function test_cocok_dengan_excel_baris_desta(): void
    {
        $k = new KalkulatorNilai();

        // Excel baris 8: STS 0, SAS 0
        $na = $k->hitungNa([90, 70, 80, 80, 80, 100]);

        $this->assertEqualsWithDelta(83.3333333, $na, 0.0000001);
        $this->assertSame(33.3, $k->hitungNilaiRapor($na, 0, 0));
    }
}
