@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="card mb-4" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 600;">Data Kelas</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Kelola rombongan belajar / kelas</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-modal').classList.remove('hidden')">
        <i class='bx bx-plus'></i> Tambah Kelas
    </button>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Kelas</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Jurusan</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $kls)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem; font-weight: 500;">{{ $kls->nama_kelas }}</td>
                    <td style="padding: 1rem;">
                        @if($kls->jurusan)
                            <span style="background: var(--background); padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">{{ $kls->jurusan->kode_jurusan }} - {{ $kls->jurusan->nama_jurusan }}</span>
                        @else
                            <span style="color: var(--danger);">Tanpa Jurusan</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick="document.getElementById('edit-modal-{{ $kls->id }}').classList.remove('hidden')" class="btn" style="padding: 0.35rem 0.6rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);">
                                <i class='bx bx-edit'></i>
                            </button>
                            <form action="{{ route('admin.kelas.destroy', $kls->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align: center; padding: 1rem;">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div id="add-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 400px;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Tambah Kelas</h3>
        <form action="{{ route('admin.kelas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-input" placeholder="Contoh: X RPL 1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="jurusan_id" class="form-input" required>
                    <option value="" disabled selected>-- Pilih Jurusan --</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}">{{ $jur->kode_jurusan }} - {{ $jur->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('add-modal').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modals -->
@foreach($kelas as $kls)
<div id="edit-modal-{{ $kls->id }}" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 400px;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Edit Kelas</h3>
        <form action="{{ route('admin.kelas.update', $kls->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-input" value="{{ $kls->nama_kelas }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="jurusan_id" class="form-input" required>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}" {{ $kls->jurusan_id == $jur->id ? 'selected' : '' }}>
                            {{ $jur->kode_jurusan }} - {{ $jur->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('edit-modal-{{ $kls->id }}').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
