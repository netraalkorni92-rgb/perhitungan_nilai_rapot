<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    protected $table = 'mapel';
    protected $guarded = [];

    public function tujuanPembelajaran(): HasMany
    {
        return $this->hasMany(TujuanPembelajaran::class);
    }

    public function lingkupMateri(): HasMany
    {
        return $this->hasMany(LingkupMateri::class);
    }
}
