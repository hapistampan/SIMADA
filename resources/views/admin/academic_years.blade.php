@extends('layouts.app')
@section('title', 'Tahun Ajaran')

@section('content')
<div class="card mb-4" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 600;">Data Tahun Ajaran</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Kelola tahun ajaran dan semester aktif</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('ta-modal').classList.remove('hidden')">
        <i class='bx bx-plus'></i> Tambah Tahun Ajaran
    </button>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Tahun</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Semester</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Status</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahun_ajaran as $ta)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem; font-weight: 500;">{{ $ta->nama_tahun }}</td>
                    <td style="padding: 1rem;">{{ $ta->semester }}</td>
                    <td style="padding: 1rem;">
                        @if($ta->status_aktif)
                            <span style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">Aktif</span>
                        @else
                            <form action="{{ route('admin.tahun_ajaran.activate', $ta->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; color: var(--text-muted); background: var(--background); font-size: 0.875rem;">Set Aktif</button>
                            </form>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick="document.getElementById('edit-modal-{{ $ta->id }}').classList.remove('hidden')" class="btn" style="padding: 0.35rem 0.6rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);">
                                <i class='bx bx-edit'></i>
                            </button>
                            <form action="{{ route('admin.tahun_ajaran.destroy', $ta->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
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
                <tr><td colspan="4" style="text-align: center; padding: 1rem;">Belum ada data tahun ajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div id="ta-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 400px;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Tambah Tahun Ajaran</h3>
        <form action="{{ route('admin.tahun_ajaran.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Tahun Ajaran</label>
                <input type="text" name="nama_tahun" class="form-input" placeholder="Contoh: 2025/2026" required>
            </div>
            <div class="form-group">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-input" required>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('ta-modal').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modals -->
@foreach($tahun_ajaran as $ta)
<div id="edit-modal-{{ $ta->id }}" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 400px;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Edit Tahun Ajaran</h3>
        <form action="{{ route('admin.tahun_ajaran.update', $ta->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Tahun Ajaran</label>
                <input type="text" name="nama_tahun" class="form-input" value="{{ $ta->nama_tahun }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-input" required>
                    <option value="Ganjil" {{ $ta->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ $ta->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('edit-modal-{{ $ta->id }}').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
