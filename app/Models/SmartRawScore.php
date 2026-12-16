<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmartRawScore extends Model
{
    protected $table = 'smart_raw_scores';

    protected $fillable = [
        'user_id',
        'nis',
        'nama_siswa',
        'kelas',
        'jurusan',
        'rata_rata_nilai',
        'persentase_kehadiran',
        'poin_prestasi',
        'jumlah_ekskul',
        'sumber',
        'tahun_ajaran',
        'imported_at',
    ];

    protected $casts = [
        'rata_rata_nilai'      => 'float',
        'persentase_kehadiran' => 'float',
        'poin_prestasi'        => 'integer',
        'jumlah_ekskul'        => 'integer',
        'imported_at'          => 'datetime',
    ];

    // ─── Relasi ──────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scope helpers ───────────────────────────────────────

    /** Filter berdasarkan kelas */
    public function scopeKelas($query, string $kelas)
    {
        return $query->where('kelas', $kelas);
    }

    /** Filter berdasarkan jurusan */
    public function scopeJurusan($query, string $jurusan)
    {
        return $query->where('jurusan', $jurusan);
    }

    /** Filter berdasarkan tahun ajaran */
    public function scopeTahunAjaran($query, ?string $ta)
    {
        return $ta ? $query->where('tahun_ajaran', $ta) : $query;
    }
}

