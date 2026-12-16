<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['user_id', 'id_siswa', 'date', 'check_in', 'status', 'keterangan', 'bukti_gambar', 'is_approved'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
