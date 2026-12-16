<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';
    protected $guarded = [];

    public function pembina()
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }
}
