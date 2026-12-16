<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function indexTahunAjaran()
    {
        $tahun_ajaran = TahunAjaran::orderBy('nama_tahun', 'desc')->get();
        return view('admin.academic_years', compact('tahun_ajaran'));
    }

    public function storeTahunAjaran(Request $request)
    {
        $data = $request->validate([
            'nama_tahun' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        TahunAjaran::create($data);
        return back()->with('success', 'Tahun Ajaran berhasil ditambahkan.');
    }

    public function updateTahunAjaran(Request $request, $id)
    {
        $data = $request->validate([
            'nama_tahun' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        TahunAjaran::findOrFail($id)->update($data);
        return back()->with('success', 'Tahun Ajaran berhasil diperbarui.');
    }

    public function destroyTahunAjaran($id)
    {
        TahunAjaran::destroy($id);
        return back()->with('success', 'Tahun Ajaran berhasil dihapus.');
    }

    public function setActiveTahunAjaran($id)
    {
        // Deactivate all
        TahunAjaran::where('status_aktif', true)->update(['status_aktif' => false]);
        
        // Activate selected
        TahunAjaran::findOrFail($id)->update(['status_aktif' => true]);
        
        return back()->with('success', 'Tahun Ajaran aktif berhasil diubah.');
    }

    // --- JURUSAN ---
    public function indexJurusan()
    {
        $jurusans = \App\Models\Jurusan::orderBy('kode_jurusan', 'asc')->get();
        return view('admin.majors', compact('jurusans'));
    }

    public function storeJurusan(Request $request)
    {
        $data = $request->validate([
            'kode_jurusan' => 'required|string|max:10|unique:jurusan,kode_jurusan',
            'nama_jurusan' => 'required|string|max:100',
        ]);

        \App\Models\Jurusan::create($data);
        return back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function updateJurusan(Request $request, $id)
    {
        $data = $request->validate([
            'kode_jurusan' => 'required|string|max:10|unique:jurusan,kode_jurusan,'.$id,
            'nama_jurusan' => 'required|string|max:100',
        ]);

        \App\Models\Jurusan::findOrFail($id)->update($data);
        return back()->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroyJurusan($id)
    {
        \App\Models\Jurusan::destroy($id);
        return back()->with('success', 'Jurusan berhasil dihapus.');
    }

    // --- KELAS ---
    public function indexKelas()
    {
        $kelas = \App\Models\Kelas::with('jurusan')->orderBy('nama_kelas', 'asc')->get();
        $jurusans = \App\Models\Jurusan::all();
        return view('admin.classes', compact('kelas', 'jurusans'));
    }

    public function storeKelas(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'jurusan_id' => 'required|exists:jurusan,id',
        ]);

        \App\Models\Kelas::create($data);
        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function updateKelas(Request $request, $id)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,'.$id,
            'jurusan_id' => 'required|exists:jurusan,id',
        ]);

        \App\Models\Kelas::findOrFail($id)->update($data);
        return back()->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroyKelas($id)
    {
        \App\Models\Kelas::destroy($id);
        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // --- EKSTRAKURIKULER ---
    public function indexEkskul()
    {
        $ekskuls = \App\Models\Ekstrakurikuler::with('pembina')->orderBy('nama_ekskul', 'asc')->get();
        $gurus = \App\Models\User::where('role', 'guru')->orderBy('name')->get();
        return view('admin.extracurriculars', compact('ekskuls', 'gurus'));
    }

    public function storeEkskul(Request $request)
    {
        $data = $request->validate([
            'nama_ekskul' => 'required|string|max:100|unique:ekstrakurikuler,nama_ekskul',
            'pembina_id' => 'nullable|exists:users,id',
        ]);

        \App\Models\Ekstrakurikuler::create($data);
        return back()->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function updateEkskul(Request $request, $id)
    {
        $data = $request->validate([
            'nama_ekskul' => 'required|string|max:100|unique:ekstrakurikuler,nama_ekskul,'.$id,
            'pembina_id' => 'nullable|exists:users,id',
        ]);

        \App\Models\Ekstrakurikuler::findOrFail($id)->update($data);
        return back()->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroyEkskul($id)
    {
        \App\Models\Ekstrakurikuler::destroy($id);
        return back()->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
