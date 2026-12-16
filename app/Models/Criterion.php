<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'type', 'weight'])]
class Criterion extends Model
{
    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
