<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SubjectScore extends Model
{
    protected $fillable = ['user_id', 'subject_id', 'tahun_ajaran_id', 'tipe_nilai', 'score'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /**
     * Ambil satu nilai final representatif per mata pelajaran untuk satu siswa,
     * dengan prioritas tipe_nilai = 'nilai_akhir'.
     */
    public static function latestFinalPerSubjectForUser(int $userId, bool $withSubject = false): Collection
    {
        $query = static::where('user_id', $userId)->orderBy('id');
        if ($withSubject) {
            $query->with('subject');
        }

        return static::collapseRowsByKey($query->get(), 'subject_id');
    }

    /**
     * Ambil nilai akhir per siswa [user_id => score] untuk satu mata pelajaran.
     */
    public static function latestFinalScoresByUserForSubject(int $subjectId): array
    {
        $rows = static::where('subject_id', $subjectId)
            ->orderBy('id')
            ->get(['id', 'user_id', 'tipe_nilai', 'score']);

        return static::collapseRowsByKey($rows, 'user_id')
            ->map(fn ($row) => $row->score)
            ->toArray();
    }

    /**
     * Ambil peta nilai akhir [user_id => [subject_id => score]] untuk banyak siswa.
     */
    public static function finalScoresByStudent(iterable $userIds): Collection
    {
        $rows = static::whereIn('user_id', $userIds)
            ->orderBy('id')
            ->get(['id', 'user_id', 'subject_id', 'tipe_nilai', 'score']);

        return $rows->groupBy('user_id')->map(function (Collection $group) {
            return static::collapseRowsByKey($group, 'subject_id')
                ->map(fn ($row) => $row->score)
                ->toArray();
        });
    }

    /**
     * Pilih satu baris representatif per key dengan mengutamakan 'nilai_akhir'.
     */
    private static function collapseRowsByKey(Collection $rows, string $keyField): Collection
    {
        $picked = [];
        foreach ($rows as $row) {
            $key = $row->{$keyField};
            if (!isset($picked[$key])) {
                $picked[$key] = $row;
                continue;
            }

            $currentIsFinal = $picked[$key]->tipe_nilai === 'nilai_akhir';
            $nextIsFinal = $row->tipe_nilai === 'nilai_akhir';

            if ($nextIsFinal || !$currentIsFinal) {
                $picked[$key] = $row;
            }
        }

        return collect($picked);
    }
}
