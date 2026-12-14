<?php

namespace App\Services\Akses;

use App\Models\Penugasan;
use App\Models\Semester;
use App\Models\User;

final class AksesNilai
{
    /** Hanya guru pemilik penugasan, dan hanya saat semester terbuka. */
    public function bisaMengisi(User $user, Penugasan $penugasan, Semester $semester): bool
    {
        return $semester->terbuka()
            && (int) $penugasan->guru_id === (int) $user->id;
    }

    /** Admin, kepala sekolah, guru pemilik, atau wali kelas dari kelas itu. */
    public function bisaMelihat(User $user, Penugasan $penugasan): bool
    {
        return $user->is_admin
            || $user->is_kepala_sekolah
            || (int) $penugasan->guru_id === (int) $user->id
            || (int) $penugasan->kelas->wali_kelas_id === (int) $user->id;
    }
}