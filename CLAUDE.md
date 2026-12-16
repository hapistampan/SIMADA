# Project Guidelines & Architecture (CLAUDE.md)

## 1. Project Overview & Identity
- **Name:** Sistem Informasi Akademik, Absensi Siswa & SPK SMART — SMK Darul Amal
- **Stack:** Laravel 11 / PHP 8.3 / MySQL / Blade Templates / Tailwind & Vanilla CSS / BoxIcons / Maatwebsite Excel
- **Philosophy:** Practical, high-utility, educational management software. Built with extreme craft, zero AI slop, and rock-solid code efficiency.

---

## 2. Installed Agent Skills & Standards

### A. Taste Skill (`skills/taste/SKILL.md`)
- **Strict Anti-AI-Slop:** Ban all generic purple/indigo/violet gradients (`#4f46e5`, `#7c3aed`, `#6366f1`), glowing glassmorphism bubbles, and overdone neon drop-shadows.
- **Design Tone:** Refined, authoritative, authentic institutional aesthetic for an Indonesian Vocational High School (SMK).
- **Palette System:**
  - Background: Crisp cool slate (`#f8fafc`, `#f1f5f9`) with rich dark mode (`#0f172a`, `#1e293b`).
  - Text: Deep Charcoal (`#0f172a`) and slate muted (`#475569`, `#64748b`).
  - Primary Accent: Deep Heritage Navy / Royal Blue (`#1e40af`, `#1d4ed8`) — represents authority and academic excellence.
  - Success / Attendance: Emerald Forest (`#15803d`, `#16a34a`).
  - Warning / Ranking: Refined Warm Amber (`#b45309`, `#d97706`).
  - Danger / Alfa: Crimson (`#b91c1c`, `#dc2626`).
  - Border: Subtle slate (`#e2e8f0` / dark `#334155`).

### B. UI/UX Pro Max Skill (`skills/ui-ux-pro-max/SKILL.md`)
- **Visual Hierarchy:** Distinct font scaling (Plus Jakarta Sans / Inter), tabular numbers for tables (`tabular-nums`), clear row zebra-striping or clean border dividers.
- **Micro-Interactions:** Snappy hover transitions (150ms ease), clear focus outlines (`2px solid #1d4ed8`), high accessibility contrast (WCAG AAA compliant).
- **Responsive Density:** Generous tap targets on mobile, compact dense tabular layout on desktop.

### C. Ponytail Protocol (`skills/ponytail/SKILL.md`)
- **"Laziest Senior Developer" Mindset:** Never build custom bloated abstractions when clean native browser elements or existing helpers already do the job.
- **No Unused Code:** Zero unnecessary wrappers, minimal CSS classes, no duplicate DOM elements.
- **YAGNI (You Aren't Gonna Need It):** Keep changes surgically clean, fast, and lightweight.

### D. Graphify (`skills/graphify/SKILL.md`)
- **Codebase Knowledge Graph:** Clear mapping of relations between:
  - Models: `User` $\leftrightarrow$ `Kelas` $\leftrightarrow$ `Jurusan` $\leftrightarrow$ `Certificate` $\leftrightarrow$ `SmartRawScore` $\leftrightarrow$ `RankingResult` $\leftrightarrow$ `AnggotaEkskul`.
  - Controllers: `SmartController`, `AdminController`, `GuruController`, `KepalaSekolahController`, `AiController`, `SiswaReportController`.

---

## 3. UI Redesign Rules (Zero AI Slop)
1. **NO PURPLE GRADIENTS:** Replace all `#4f46e5`, `#7c3aed`, `#ec4899` gradient backgrounds with solid, purposeful colors or subtle single-tint borders.
2. **NO TACKY BACKDROP-FILTER BUBBLES:** Remove circular glowing shapes behind cards (`card-bg radial-gradient`).
3. **CLEAN CARDS & TABLES:** White/slate surface, crisp 1px solid border (`#e2e8f0`), sharp subtle shadow (`0 1px 3px rgba(0,0,0,0.08)`).
4. **PROFESSIONAL BADGES:** Muted pastel backgrounds with dark high-contrast text (e.g. `background: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1;`).

