@extends('layouts.app')

@section('content')
<div id="role-content">
    <div class="card" style="text-align: center; padding: 3rem;">
        <i class='bx bx-loader-alt bx-spin' style="font-size: 3rem; color: var(--primary);"></i>
        <p class="mt-4" style="color: var(--text-muted);">Memuat antarmuka...</p>
    </div>
</div>

<script type="module">
    import { renderUsersView } from '/js/views/admin/users.js';
    import { renderCriteriaView } from '/js/views/admin/criteria.js';
    import { renderSmartView } from '/js/views/admin/smart.js';
    import { renderValidasiPrestasiView } from '/js/views/admin/validasi-prestasi.js';
    import { renderInputView } from '/js/views/guru/input.js';
    import { renderPrestasiView } from '/js/views/guru/prestasi.js';
    import { renderRankingView } from '/js/views/siswa/ranking.js';

    let currentUser = null;
    let currentRole = null;

    window.addEventListener('user-loaded', (e) => {
        currentUser = e.detail.user;
        currentRole = e.detail.role;
        handleRoute();
    });

    window.addEventListener('hashchange', () => {
        if (currentUser && currentRole) {
            handleRoute();
        }
    });

    function handleRoute() {
        const container = document.getElementById('role-content');
        const hash = window.location.hash || '#';
        const pageTitle = document.getElementById('page-title');

        // Update active menu link
        document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
        const activeLink = document.querySelector(`.nav-link[href="${hash}"]`);
        if (activeLink) activeLink.classList.add('active');

        // Router
        if (currentRole === 'admin') {
            if (hash === '#admin/users') {
                pageTitle.textContent = "Kelola Pengguna";
                renderUsersView(container);
            } else if (hash === '#admin/criteria') {
                pageTitle.textContent = "Kelola Kriteria & Bobot";
                renderCriteriaView(container);
            } else if (hash === '#admin/prestasi') {
                pageTitle.textContent = "Data Bukti Prestasi";
                renderValidasiPrestasiView(container);
            } else if (hash === '#admin/smart') {
                pageTitle.textContent = "Perhitungan SMART";
                renderSmartView(container);
            } else {
                pageTitle.textContent = "Dashboard Admin";
                renderAdminDashboard(container);
            }
        } else if (currentRole === 'guru') {
            if (hash === '#guru/input') {
                pageTitle.textContent = "Input Nilai";
                renderInputView(container);
            } else if (hash === '#guru/prestasi') {
                pageTitle.textContent = "Upload Prestasi";
                renderPrestasiView(container);
            } else {
                pageTitle.textContent = "Dashboard Guru";
                renderGuruDashboard(container);
            }
        } else if (currentRole === 'siswa') {
            if (hash === '#siswa/ranking') {
                pageTitle.textContent = "Ranking SMART";
                renderRankingView(container);
            } else {
                pageTitle.textContent = "Dashboard Siswa";
                renderSiswaDashboard(container);
            }
        }
    }

    function renderAdminDashboard(container) {
        container.innerHTML = `
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <div class="card" style="border-left: 4px solid var(--royal-gold);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="color: var(--text-muted); font-size: 0.875rem; font-weight: 600;">Total Siswa</h3>
                            <p style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;" id="stat-siswa">-</p>
                        </div>
                        <div style="background: var(--gold-subtle); padding: 1rem; border-radius: 50%; border: 1px solid var(--gold-border);">
                            <i class='bx bxs-user-detail' style="font-size: 1.5rem; color: var(--royal-gold-hover);"></i>
                        </div>
                    </div>
                </div>
                
                <div class="card" style="border-left: 4px solid var(--success);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="color: var(--text-muted); font-size: 0.875rem; font-weight: 600;">Data Kriteria</h3>
                            <p style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;" id="stat-kriteria">-</p>
                        </div>
                        <div style="background: var(--success-subtle); padding: 1rem; border-radius: 50%; border: 1px solid var(--success-border);">
                            <i class='bx bx-list-check' style="font-size: 1.5rem; color: var(--success);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-6">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 600;">Panel Aksi Admin</h3>
                </div>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button class="btn btn-primary" onclick="window.location.hash='#admin/smart'">
                        <i class='bx bx-calculator'></i> Hitung Ranking SMART
                    </button>
                    <button class="btn" style="background: var(--warning); color: white; border: none;" id="btn-seed-data">
                        <i class='bx bx-data'></i> Generate Data Dummy
                    </button>
                    <button class="btn" style="background: var(--danger); color: white; border: none;" id="btn-clear-data">
                        <i class='bx bx-trash'></i> Hapus Semua Data
                    </button>
                </div>
            </div>
        `;
        const statSiswa = document.getElementById('stat-siswa');
        const statKriteria = document.getElementById('stat-kriteria');

        fetch('/api/admin/stats')
            .then(res => res.json())
            .then(data => {
                if(statSiswa) statSiswa.textContent = data.total_siswa;
                if(statKriteria) statKriteria.textContent = data.total_kriteria;
            })
            .catch(() => {
                if(statSiswa) statSiswa.textContent = "0";
                if(statKriteria) statKriteria.textContent = "0";
            });


    }

    function renderGuruDashboard(container) {
        container.innerHTML = `
            <div class="card">
                <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Dashboard Guru</h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Selamat datang, Anda dapat menginput nilai dan bukti prestasi siswa.</p>
                <a href="#guru/input" class="btn btn-primary"><i class='bx bx-edit'></i> Input Nilai</a>
            </div>
        `;
    }

    function renderSiswaDashboard(container) {
        container.innerHTML = `
            <div class="welcome-banner">
                <div>
                    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.5rem;">Selamat Datang!</h3>
                    <p style="opacity: 0.9; margin-bottom: 1.5rem;">Lihat performa akademik dan ranking akhir Anda di sini.</p>
                    <a href="#siswa/ranking" class="btn btn-gold"><i class='bx bx-trophy'></i> Lihat Ranking Saya</a>
                </div>
            </div>
        `;
    }
</script>
@endsection
