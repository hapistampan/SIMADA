<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\JadwalAkademis;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // --- SUBJECTS ---
    public function subjectsIndex()
    {
        $subjects = Subject::orderBy('nama_mapel')->get();
        return view('admin.subjects', compact('subjects'));
    }

    public function subjectsStore(Request $request)
    {
        $data = $request->validate([
            'nama_mapel' => 'required|string|max:100|unique:subjects,nama_mapel',
        ]);
        Subject::create($data);
        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function subjectsUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'nama_mapel' => 'required|string|max:100|unique:subjects,nama_mapel,'.$id,
        ]);
        Subject::findOrFail($id)->update($data);
        return back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function subjectsDestroy($id)
    {
        Subject::destroy($id);
        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    // --- SCHEDULES ---
    public function schedulesIndex()
    {
        $schedules = JadwalAkademis::with(['teacher', 'kelas.jurusan', 'subject'])
            ->orderBy('hari')
            ->orderBy('start_time')
            ->get();
            
        $teachers = User::where('role', 'guru')->orderBy('name')->get();
        $classes = Kelas::with('jurusan')->orderBy('nama_kelas')->get();
        $subjects = Subject::orderBy('nama_mapel')->get();
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('admin.schedules', compact('schedules', 'teachers', 'classes', 'subjects', 'days'));
    }

    private function checkConflict($request, $ignoreId = null)
    {
        $queryBase = JadwalAkademis::where('hari', $request->day)
            ->where(function($q) use ($request) {
                $q->where('start_time', '<', $request->end_time)
                  ->where('end_time', '>', $request->start_time);
            });

        if ($ignoreId) {
            $queryBase->where('id', '!=', $ignoreId);
        }

        // Clone queries for teacher and class check
        $teacherConflict = (clone $queryBase)->where('guru_id', $request->teacher_id)->first();
        if ($teacherConflict) {
            return "Guru sudah memiliki jadwal pada hari {$request->day} jam tersebut di kelas " . ($teacherConflict->kelas->nama_kelas ?? 'lain') . ".";
        }

        $classConflict = (clone $queryBase)->where('kelas_id', $request->class_id)->first();
        if ($classConflict) {
            return "Kelas sudah memiliki jadwal mata pelajaran " . ($classConflict->subject->nama_mapel ?? 'lain') . " pada hari {$request->day} jam tersebut.";
        }

        return false; // No conflict
    }

    public function schedulesStore(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:kelas,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $conflict = $this->checkConflict($request);
        if ($conflict) {
            return back()->with('error', $conflict)->withInput();
        }

        JadwalAkademis::create([
            'guru_id' => $data['teacher_id'],
            'kelas_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'hari' => $data['day'],
            'jam_ke' => 1, // Default value as UI doesn't have it
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);
        return back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function schedulesUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:kelas,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $conflict = $this->checkConflict($request, $id);
        if ($conflict) {
            return back()->with('error', $conflict)->withInput();
        }

        JadwalAkademis::findOrFail($id)->update([
            'guru_id' => $data['teacher_id'],
            'kelas_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'hari' => $data['day'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);
        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function schedulesDestroy($id)
    {
        JadwalAkademis::destroy($id);
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
