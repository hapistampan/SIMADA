<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $guarded = [];

    public function getTahunAttribute()
    {
        return $this->nama_tahun;
    }

    public function getIsActiveAttribute()
    {
        return (bool) $this->status_aktif;
    }
}
