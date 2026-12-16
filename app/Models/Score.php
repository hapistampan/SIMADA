<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'criterion_id', 'score'])]
class Score extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}
