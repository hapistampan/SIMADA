<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAkademis extends Model
{
    protected $table = 'jadwal_akademis';
    protected $guarded = [];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function getDayAttribute()
    {
        return $this->hari;
    }

    public function getTeacherIdAttribute()
    {
        return $this->guru_id;
    }

    public function getClassIdAttribute()
    {
        return $this->kelas_id;
    }
}
