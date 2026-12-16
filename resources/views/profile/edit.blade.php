@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<div class="card mb-4">
    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">Edit Profil</h3>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" class="form-input" value="{{ $user->name }}" disabled style="background: rgba(0,0,0,0.05); cursor: not-allowed;">
                <small style="color: var(--text-muted);">Nama tidak bisa diubah.</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" required value="{{ old('email', $user->email) }}">
                @error('email')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}">
                @error('phone')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
            </div>


        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">
                <i class='bx bx-save'></i> Simpan Profil
            </button>
        </div>
    </form>
</div>

<div class="card mb-4">
    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">Ubah Password</h3>

    <form action="{{ route('profile.password') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Password Lama</label>
                <div style="position: relative;">
                    <input type="password" name="current_password" id="current_password" class="form-input" required style="padding-right: 40px;">
                    <i class='bx bx-hide toggle-password' data-target="current_password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                </div>
                @error('current_password')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="new_password" class="form-input" required style="padding-right: 40px;">
                    <i class='bx bx-hide toggle-password' data-target="new_password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                </div>
                @error('password')<span style="color: red; font-size: 0.8rem;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <div style="position: relative;">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required style="padding-right: 40px;">
                    <i class='bx bx-hide toggle-password' data-target="password_confirmation" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="background: var(--warning); border-color: var(--warning); color: #000;">
                <i class='bx bx-key'></i> Ubah Password
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('bx-hide');
                this.classList.add('bx-show');
            } else {
                input.type = 'password';
                this.classList.remove('bx-show');
                this.classList.add('bx-hide');
            }
        });
    });
</script>
@endsection
