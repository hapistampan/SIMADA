<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankingResult extends Model
{
    protected $table = 'ranking_results';

    protected $fillable = [
        'user_id',
        'tingkat',
        'kelas',
        'jurusan',
        'final_score',
        'rank',
        'rank_kelas',
        'rank_jurusan_tingkat',
        'rank_tingkat',
        'rank_juara_umum',
        'rekomendasi_karir',
        'batch_id',
    ];

    protected $casts = [
        'final_score' => 'float',
        'rank' => 'integer',
        'rank_kelas' => 'integer',
        'rank_jurusan_tingkat' => 'integer',
        'rank_tingkat' => 'integer',
        'rank_juara_umum' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
