---
name: graphify
description: Project structural knowledge graph mapping models, controllers, views, and data relationships.
---

# Graphify Knowledge Map

Adapted from `Graphify-Labs/graphify`.

## Codebase Architecture Graph

```
[Users Table] (role: admin, guru, siswa, kepala_sekolah)
   ├── belongsTo Kelas (nama_kelas: X.1 AKL ... XII.3 TMI)
   │      └── belongsTo Jurusan (AKL, TMI)
   ├── hasMany Attendances (status: hadir, izin, sakit, alfa)
   ├── hasMany Certificates (tingkat_lomba, peringkat_juara, poin)
   ├── hasMany AnggotaEkskul ── belongsTo Ekstrakurikuler
   ├── hasOne SmartRawScore (rata_rata_nilai, persentase_kehadiran, poin_prestasi)
   └── hasOne RankingResult (rank_kelas, rank_jurusan_tingkat, rank_tingkat, rank_juara_umum, rekomendasi_karir)
```

## Key Controller Nodes:
- **`SmartController`:** Handles multi-tier SMART SPK calculations (Class, Major, Grade, and Grade 12 Grand Champion) and Excel import (`DataNilaiFixImport`).
- **`GuruController`:** Attendance approvals, subject grading, and certificate submissions.
- **`AdminController`:** User management, school master data (classes, majors, subjects, schedules, criteria).
- **`KepalaSekolahController`:** Executive reports, attendance monitoring, and grade oversight.
- **`AiController`:** Academic assistant and student advisement.

