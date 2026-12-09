<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiSumatif extends Model
{
     protected $table = 'nilai_sumatif';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['nilai' => 'decimal:2'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function lingkupMateri(): BelongsTo
    {
        return $this->belongsTo(LingkupMateri::class);
    }
}
