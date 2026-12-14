<?php

namespace App\Services\Akademik;

use App\Models\LogAktivitas;
use App\Models\Semester;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

final class PengelolaSemester
{
    public function tutup(Semester $semester, User $user): void
    {
        $this->pastikanAdmin($user);

        if (! $semester->terbuka()) {
            throw new DomainException('Semester ini sudah ditutup.');
        }

        DB::transaction(function () use ($semester, $user) {
            $semester->update([
                'status' => 'ditutup',
                'ditutup_pada' => now(),
            ]);

            $this->catat($user, 'semester.tutup', $semester, null, 'terbuka', 'ditutup');
        });
    }

    public function buka(Semester $semester, User $user, string $alasan): void
    {
        $this->pastikanAdmin($user);

        if ($semester->terbuka()) {
            throw new DomainException('Semester ini sudah terbuka.');
        }

        if (trim($alasan) === '') {
            throw new DomainException('Alasan membuka kembali semester wajib diisi.');
        }

        DB::transaction(function () use ($semester, $user, $alasan) {
            $semester->update([
                'status' => 'terbuka',
                'ditutup_pada' => null,
            ]);

            $this->catat($user, 'semester.buka', $semester, trim($alasan), 'ditutup', 'terbuka');
        });
    }

    private function pastikanAdmin(User $user): void
    {
        if (! $user->is_admin) {
            throw new DomainException('Hanya admin yang boleh menutup atau membuka semester.');
        }
    }

    private function catat(User $user, string $aksi, Semester $semester, ?string $alasan, string $lama, string $baru): void
    {
        LogAktivitas::create([
            'user_id' => $user->id,
            'aksi' => $aksi,
            'subjek_tipe' => 'semester',
            'subjek_id' => $semester->id,
            'keterangan' => $alasan,
            'nilai_lama' => ['status' => $lama],
            'nilai_baru' => ['status' => $baru],
        ]);
    }
}