<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Akademik - SMK DARUL AMAL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="icon" type="image/png" href="{{ asset('images/branding/favicon-smk-darul-amal.webp') }}">
    <style>
        .auth-card .form-input[readonly] {
            background-color: var(--surface, #FFFFFF);
            cursor: text;
        }
        .auth-card input:-webkit-autofill,
        .auth-card input:-webkit-autofill:hover,
        .auth-card input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #FFFFFF inset !important;
            -webkit-text-fill-color: var(--text-main, #0A1E39) !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('images/branding/favicon-smk-darul-amal.webp') }}"
                     alt="Logo SMK Darul Amal"
                     onerror="this.src='{{ asset('images/logo.png') }}'">
                <h1>SMK DARUL AMAL</h1>
                <p>Portal Akademik, Presensi Digital &amp; SPK SMART</p>
                <div style="display: inline-block; margin-top: 0.5rem; padding: 0.15rem 0.65rem; border-radius: 9999px; background: rgba(213, 164, 58, 0.12); color: #B88926; border: 1px solid rgba(213, 164, 58, 0.35); font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
                    Terakreditasi "A" BAN-S/M
                </div>
            </div>
            
            @if($errors->any())
                <div style="color: var(--danger); font-size: 0.85rem; margin-bottom: 1.25rem; background: var(--danger-subtle); border: 1px solid var(--danger-border); padding: 0.75rem 1rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class='bx bx-error-circle' style="font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" autocomplete="off">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="login_id">NIP / NISN / Email</label>
                    <input type="text"
                           name="login_id"
                           id="login_id"
                           class="form-input"
                           placeholder="Masukkan NIP, NISN, atau Email"
                           autocomplete="off"
                           autocorrect="off"
                           autocapitalize="off"
                           spellcheck="false"
                           readonly
                           onfocus="this.removeAttribute('readonly');"
                           required
                           value="{{ old('login_id') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div style="position: relative;">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-input"
                               placeholder="••••••••"
                               autocomplete="new-password"
                               readonly
                               onfocus="this.removeAttribute('readonly');"
                               required
                               style="padding-right: 42px;">
                        <i class='bx bx-hide toggle-password'
                           data-target="password"
                           title="Lihat / Sembunyikan Password"
                           style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 1.25rem;"></i>
                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 0.95rem; font-weight: 700; background: var(--primary-navy); border-color: var(--primary-navy);">
                        <i class='bx bx-log-in-circle'></i> Masuk ke Portal
                    </button>
                </div>
            </form>

            <div style="margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border); text-align: center;">
                <a href="{{ route('home') }}" style="color: var(--royal-gold); text-decoration: none; font-size: 0.825rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.35rem;">
                    <i class='bx bx-arrow-back'></i> Kembali ke Halaman Utama Website
                </a>
            </div>
        </div>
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
</body>
</html>
