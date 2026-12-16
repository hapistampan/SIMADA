@extends('layouts.app')
@section('title', 'Kriteria & Bobot')

@section('content')
<div class="card mb-4" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 600;">Kriteria &amp; Bobot (SMART)</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">
            Atur kriteria penilaian dan bobot persentase (total ideal <strong>100%</strong>; sistem otomatis menormalisasi ke skala 100%).
        </p>
    </div>
    <button class="btn btn-primary" onclick="openCreateCriterionModal()">
        <i class='bx bx-plus'></i> Tambah Kriteria
    </button>
</div>

@if(abs($totalWeight - 100) > 0.01)
<div style="background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border); padding: 0.85rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
    <i class='bx bx-info-circle' style="font-size: 1.2rem;"></i>
    <span>Total bobot saat ini <strong>{{ $totalWeight }}%</strong> (belum 100%). Saat perhitungan dijalankan, bobot tetap dinormalisasi proporsional agar skor akhir tetap pada skala 0–100%.</span>
</div>
@endif

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Nama Kriteria</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Sifat</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Bobot (%)</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Proporsi Efektif</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($criteria as $crit)
                @php
                    $effectivePct = $totalWeight > 0 ? round(($crit->weight / $totalWeight) * 100, 2) : 0;
                @endphp
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem; font-weight: 500;">{{ $crit->name }}</td>
                    <td style="padding: 1rem;">
                        <span style="background: {{ $crit->type === 'benefit' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' }}; 
                                     color: {{ $crit->type === 'benefit' ? 'var(--secondary)' : 'var(--danger)' }}; 
                                     padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">
                            {{ strtoupper($crit->type) }}
                        </span>
                    </td>
                    <td style="padding: 1rem; font-weight: 600;">{{ $crit->weight }}%</td>
                    <td style="padding: 1rem; color: var(--text-muted);">{{ $effectivePct }}%</td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.35rem;">
                            <button type="button"
                                    onclick='openEditCriterionModal(@json($crit->id), @json($crit->name), @json($crit->type), @json($crit->weight))'
                                    class="btn"
                                    style="padding: 0.25rem 0.5rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);"
                                    title="Edit Bobot">
                                <i class='bx bx-edit'></i>
                            </button>
                            <form action="{{ route('admin.criteria.destroy', $crit->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);" title="Hapus">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; padding: 1rem;">Tidak ada kriteria.</td></tr>
                @endforelse
            </tbody>
            <tfoot style="border-top: 2px solid var(--border);">
                <tr>
                    <td colspan="2" style="padding: 1rem; font-weight: 600; text-align: right;">Total Bobot:</td>
                    <td style="padding: 1rem; font-weight: 700; color: {{ abs($totalWeight - 100) > 0.01 ? 'var(--danger)' : 'var(--secondary)' }};">{{ $totalWeight }}%</td>
                    <td style="padding: 1rem; font-weight: 600; color: var(--secondary);">{{ $totalWeight > 0 ? '100%' : '0%' }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit -->
<div id="criteria-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 420px;">
        <h3 id="criteria-modal-title" style="margin-bottom: 1rem; font-size: 1.125rem;">Tambah Kriteria</h3>
        <form id="criteria-form" action="{{ route('admin.criteria.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="criteria-method" value="POST">
            <div class="form-group">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" name="name" id="criteria-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Sifat (Benefit/Cost)</label>
                <select name="type" id="criteria-type" class="form-input" required>
                    <option value="benefit">Benefit (Semakin besar semakin baik)</option>
                    <option value="cost">Cost (Semakin kecil semakin baik)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Bobot (%)</label>
                <input type="number" name="weight" id="criteria-weight" class="form-input" min="0.01" max="100" step="0.01" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('criteria-modal').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateCriterionModal() {
        document.getElementById('criteria-modal-title').innerText = 'Tambah Kriteria';
        document.getElementById('criteria-form').action = "{{ route('admin.criteria.store') }}";
        document.getElementById('criteria-method').value = 'POST';
        document.getElementById('criteria-name').value = '';
        document.getElementById('criteria-type').value = 'benefit';
        document.getElementById('criteria-weight').value = '';
        document.getElementById('criteria-modal').classList.remove('hidden');
    }

    function openEditCriterionModal(id, name, type, weight) {
        document.getElementById('criteria-modal-title').innerText = 'Edit Kriteria & Bobot';
        document.getElementById('criteria-form').action = "{{ url('/admin/criteria') }}/" + id;
        document.getElementById('criteria-method').value = 'PUT';
        document.getElementById('criteria-name').value = name;
        document.getElementById('criteria-type').value = type;
        document.getElementById('criteria-weight').value = weight;
        document.getElementById('criteria-modal').classList.remove('hidden');
    }
</script>
@endsection
