<?php

namespace Tests\Unit;

use App\Models\Kelas;
use App\Models\Penugasan;
use App\Models\Semester;
use App\Models\User;
use App\Services\Akses\AksesNilai;
use Tests\TestCase;


class AksesNilaiTest extends TestCase
{
    private function user(int $id, bool $admin = false, bool $kepsek = false): User
    {
        $u = new User();
        $u->id = $id;
        $u->is_admin = $admin;
        $u->is_kepala_sekolah = $kepsek;

        return $u;
    }

    private function penugasan(int $guruId, int $waliId): Penugasan
    {
        $p = new Penugasan(['guru_id' => $guruId]);
        $p->setRelation('kelas', new Kelas(['wali_kelas_id' => $waliId]));

        return $p;
    }

    private function semester(string $status): Semester
    {
        return new Semester(['status' => $status]);
    }

    public function test_guru_pemilik_boleh_mengisi_saat_semester_terbuka(): void
    {
        $akses = new AksesNilai();

        $this->assertTrue($akses->bisaMengisi(
            $this->user(2), $this->penugasan(2, 9), $this->semester('terbuka')
        ));
    }

    public function test_guru_lain_tidak_boleh_mengisi(): void
    {
        $akses = new AksesNilai();

        $this->assertFalse($akses->bisaMengisi(
            $this->user(3), $this->penugasan(2, 9), $this->semester('terbuka')
        ));
    }

    public function test_guru_pemilik_tidak_boleh_mengisi_saat_semester_ditutup(): void
    {
        $akses = new AksesNilai();

        $this->assertFalse($akses->bisaMengisi(
            $this->user(2), $this->penugasan(2, 9), $this->semester('ditutup')
        ));
    }

    public function test_admin_tidak_mengisi_nilai(): void
    {
        $akses = new AksesNilai();

        $this->assertFalse($akses->bisaMengisi(
            $this->user(1, admin: true), $this->penugasan(2, 9), $this->semester('terbuka')
        ));
    }

    public function test_siapa_yang_boleh_melihat(): void
    {
        $akses = new AksesNilai();
        $penugasan = $this->penugasan(2, 9);

        $this->assertTrue($akses->bisaMelihat($this->user(1, admin: true), $penugasan));
        $this->assertTrue($akses->bisaMelihat($this->user(4, kepsek: true), $penugasan));
        $this->assertTrue($akses->bisaMelihat($this->user(2), $penugasan));   // guru pemilik
        $this->assertTrue($akses->bisaMelihat($this->user(9), $penugasan));   // wali kelas
    }

    public function test_guru_lain_tidak_boleh_melihat(): void
    {
        $akses = new AksesNilai();

        $this->assertFalse($akses->bisaMelihat($this->user(3), $this->penugasan(2, 9)));
    }
}
