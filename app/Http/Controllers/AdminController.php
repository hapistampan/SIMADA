<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Criterion;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(\App\Services\Ai\AiAnalyticsService $analytics)
    {
        $stats = [
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_kriteria' => Criterion::count(),
        ];
        $earlyWarning = $analytics->getEarlyWarningSummary();
        return view('admin.dashboard', compact('stats', 'earlyWarning'));
    }

    public function users()
    {
        $users = User::where('role', '!=', 'admin')->with(['kelas.jurusan', 'jurusan', 'subject'])->get();
        $kelas = \App\Models\Kelas::with('jurusan')->get();
        $jurusans = \App\Models\Jurusan::all();
        $subjects = \App\Models\Subject::all();
        return view('admin.users', compact('users', 'kelas', 'jurusans', 'subjects'));
    }

    /**
     * Sinkronkan kolom relasi dan ID berdasarkan role sebelum validasi.
     */
    private function normalizeRoleFields(Request $request): void
    {
        if ($request->role === 'siswa') {
            $jurusanId = $request->filled('kelas_id')
                ? \App\Models\Kelas::where('id', $request->kelas_id)->value('jurusan_id')
                : null;

            $request->merge([
                'id_guru' => null,
                'id_admin' => null,
                'jenis_guru' => null,
                'subject_id' => null,
                'jurusan_id' => $jurusanId,
            ]);
        } elseif ($request->role === 'guru') {
            $request->merge([
                'id_siswa' => null,
                'id_admin' => null,
                'kelas_id' => null,
            ]);
        } elseif ($request->role === 'admin' || $request->role === 'kepala_sekolah') {
            $request->merge([
                'id_siswa' => null,
                'id_guru' => null,
                'jenis_guru' => null,
                'kelas_id' => null,
                'jurusan_id' => null,
                'subject_id' => null,
            ]);
        }
    }

    public function storeUser(Request $request)
    {
        $this->normalizeRoleFields($request);

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|string|unique:users,email',
            'role' => 'required|in:admin,guru,siswa,kepala_sekolah',
            'kelas_id' => 'nullable|exists:kelas,id',
            'jurusan_id' => 'nullable|exists:jurusan,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'password' => 'required|min:6',
            'id_siswa' => 'nullable|unique:users,id_siswa',
            'id_guru' => 'nullable|unique:users,id_guru',
            'id_admin' => 'nullable|unique:users,id_admin',
            'jenis_guru' => 'nullable|in:akademis,non_akademis',
        ]);

        $data['password'] = bcrypt($data['password']);
        User::create($data);
        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $this->normalizeRoleFields($request);

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|string|unique:users,email,'.$id,
            'role' => 'required|in:admin,guru,siswa,kepala_sekolah',
            'kelas_id' => 'nullable|exists:kelas,id',
            'jurusan_id' => 'nullable|exists:jurusan,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'password' => 'nullable|min:6',
            'id_siswa' => 'nullable|unique:users,id_siswa,'.$id,
            'id_guru' => 'nullable|unique:users,id_guru,'.$id,
            'id_admin' => 'nullable|unique:users,id_admin,'.$id,
            'jenis_guru' => 'nullable|in:akademis,non_akademis',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id() || $user->role === 'admin') {
            return back()->withErrors(['message' => 'Akun administrator atau akun yang sedang aktif tidak dapat dihapus.']);
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function printIdCard($id)
    {
        $user = User::with('kelas')->findOrFail($id);
        if ($user->role !== 'siswa' || !$user->id_siswa) {
            return back()->with('error', 'Hanya siswa dengan NIS/ID Siswa yang dapat dicetak ID Card-nya.');
        }
        return view('admin.print_id_card', compact('user'));
    }

    public function criteria()
    {
        $criteria = Criterion::all();
        $totalWeight = $criteria->sum('weight');
        return view('admin.criteria', compact('criteria', 'totalWeight'));
    }

    public function storeCriterion(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0.01|max:100',
        ]);

        Criterion::create($data);
        return back()->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function updateCriterion(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0.01|max:100',
        ]);

        Criterion::findOrFail($id)->update($data);
        return back()->with('success', 'Bobot kriteria berhasil diperbarui.');
    }

    public function deleteCriterion($id)
    {
        Criterion::destroy($id);
        return back()->with('success', 'Kriteria berhasil dihapus.');
    }
}

