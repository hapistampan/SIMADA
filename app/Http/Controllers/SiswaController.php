<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SiswaController extends Controller
{
    use AuthorizesRequests;

    public function show(User $user)
    {
        $this->authorize('view', $user);

        $criteria = Criterion::all();
        $scores = Score::where('user_id', $user->id)->pluck('score', 'criterion_id')->toArray();
        $subjectScores = \App\Models\SubjectScore::latestFinalPerSubjectForUser($user->id, true)
            ->sortBy(fn ($item) => $item->subject?->nama_mapel ?? '')
            ->values();

        return view('siswa.show', compact('user', 'criteria', 'scores', 'subjectScores'));
    }

    public function certificates()
    {
        $certificates = \App\Models\Certificate::where('siswa_id', auth()->id())->latest()->get();
        return view('siswa.certificates', compact('certificates'));
    }

    public function printCertificate($id)
    {
        $certificate = \App\Models\Certificate::where('id', $id)->where('siswa_id', auth()->id())->firstOrFail();
        return view('siswa.print_certificate', compact('certificate'));
    }
}
