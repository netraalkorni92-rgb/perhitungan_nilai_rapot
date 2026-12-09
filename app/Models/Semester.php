<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Semester extends Model
{
      protected $table = 'semester';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_rapor' => 'date',
            'batas_input_nilai' => 'date',
            'ditutup_pada' => 'datetime',
        ];
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function terbuka(): bool
    {
        return $this->status === 'terbuka';
    }
}
