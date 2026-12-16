<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $availableDates = \App\Models\Attendance::select('date')
            ->distinct()
            ->orderBy('date', 'desc')
            ->pluck('date');

        $kelasList = \App\Models\Kelas::with('jurusan')->orderBy('nama_kelas')->get();

        $selectedDate = $request->input('date');
        $selectedKelasId = $request->input('kelas_id');
        $showingAll = $request->boolean('show_all');

        if (!$request->has('date') && !$showingAll && !$selectedKelasId) {
            $selectedDate = $availableDates->first();
        }

        $query = \App\Models\Attendance::with(['user.kelas'])
            ->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc');

        if ($selectedDate) {
            $query->where('date', $selectedDate);
        }

        if ($selectedKelasId) {
            $query->whereHas('user', function ($q) use ($selectedKelasId) {
                $q->where('kelas_id', $selectedKelasId);
            });
        }

        $attendances = $query->get();
        $groupedByClass = $attendances->groupBy(function($item) {
            return $item->user && $item->user->kelas ? $item->user->kelas->nama_kelas : 'Tanpa Kelas';
        });

        return view('admin.attendance', compact(
            'groupedByClass',
            'availableDates',
            'kelasList',
            'selectedDate',
            'selectedKelasId',
            'showingAll'
        ));
    }

    public function guruClasses()
    {
        if (auth()->user()->role !== 'guru') abort(403);
        $teacherClassIds = \App\Models\JadwalAkademis::where('guru_id', auth()->id())->pluck('kelas_id')->unique();
        $classes = \App\Models\Kelas::whereIn('id', $teacherClassIds)->with('jurusan')->get();
        if ($classes->isEmpty()) {
            $classes = \App\Models\Kelas::with('jurusan')->get();
        }
        return view('guru.attendance_classes', compact('classes'));
    }

    public function guruDates($class_id)
    {
        if (auth()->user()->role !== 'guru') abort(403);
        $kelas = \App\Models\Kelas::findOrFail($class_id);
        
        $availableDates = \App\Models\Attendance::whereHas('user', function($q) use ($class_id) {
            $q->where('kelas_id', $class_id);
        })->select('date')->distinct()->orderBy('date', 'desc')->get();

        return view('guru.attendance_dates', compact('kelas', 'availableDates'));
    }

    public function guruAttendanceList($class_id, $date)
    {
        if (auth()->user()->role !== 'guru') abort(403);
        $kelas = \App\Models\Kelas::findOrFail($class_id);
        
        $attendances = \App\Models\Attendance::with('user')
            ->where('date', $date)
            ->whereHas('user', function($query) use ($class_id) {
                $query->where('kelas_id', $class_id);
            })
            ->orderBy('check_in', 'desc')->get();
            
        $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');

        return view('guru.attendance_list', compact('kelas', 'attendances', 'date', 'formattedDate'));
    }

    public function export($class_id, $date)
    {
        if (auth()->user()->role !== 'guru') abort(403);

        $kelas = \App\Models\Kelas::findOrFail($class_id);
        $attendances = \App\Models\Attendance::with('user')
            ->where('date', $date)
            ->whereHas('user', function($query) use ($class_id) {
                $query->where('kelas_id', $class_id);
            })
            ->orderBy('check_in', 'desc')->get();

        $filename = 'Data_Kehadiran_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $kelas->nama_kelas) . '_' . $date . '.xls';

        return response()
            ->view('guru.export_attendance', compact('attendances', 'kelas', 'date'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function generateQR()
    {
        // Shorter QR data so it's easier to scan
        $date = date('Y-m-d');
        $signature = substr(hash_hmac('sha256', $date, config('app.key')), 0, 16);
        $qrData = base64_encode($date . '|' . $signature);
        
        return view('admin.qr_generate', compact('qrData'));
    }

    public function scan()
    {
        return view('guru.scan_qr');
    }

    public function store(Request $request)
    {
        $request->validate([
            'qr_data' => 'required'
        ]);

        try {
            $id_siswa = trim($request->qr_data);
            \Illuminate\Support\Facades\Log::info('QR Scanned: ' . $id_siswa);
            
            // Cari siswa berdasarkan id_siswa
            $siswa = \App\Models\User::where('role', 'siswa')->where('id_siswa', $id_siswa)->first();
            
            if (!$siswa) {
                return response()->json(['success' => false, 'message' => 'Data Siswa tidak ditemukan. (Terscan: ' . $id_siswa . ')']);
            }
            
            // Cek apakah sudah absen hari ini
            $exists = \App\Models\Attendance::where('user_id', $siswa->id)
                        ->where('date', date('Y-m-d'))
                        ->exists();

            // Cek jadwal hari ini
            $hariMap = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu'
            ];
            $hariIni = $hariMap[date('l')];
            $currentTime = date('H:i:s');

            $schedulesToday = \App\Models\JadwalAkademis::where('hari', $hariIni)
                                ->where('kelas_id', $siswa->kelas_id)
                                ->get();
            
            // Jika tidak ada jadwal di hari ini untuk kelas tersebut atau waktu saat ini sudah melewati jam pelajaran terakhir
            if ($schedulesToday->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'maaf, tidak ada kelas hari ini untuk kelas Anda']);
            }
            
            $maxEndTime = $schedulesToday->max('end_time');
            if ($currentTime > $maxEndTime) {
                return response()->json(['success' => false, 'message' => 'maaf, tidak ada kelas hari ini (jam pelajaran sudah selesai)']);
            }

            // Tentukan status kehadiran
            // Karena user mengonfirmasi bahwa selama masih dalam jadwal (belum lewat end_time) dianggap hadir, 
            // dan pengecekan maxEndTime di atas sudah membatasi absen setelah jadwal selesai, maka:
            $statusKehadiran = 'hadir';

            if (!$exists) {
                \App\Models\Attendance::create([
                    'user_id' => $siswa->id,
                    'id_siswa' => $siswa->id_siswa,
                    'date' => date('Y-m-d'),
                    'check_in' => $currentTime,
                    'status' => $statusKehadiran
                ]);
            }

            // Kembalikan data siswa untuk ditampilkan di layar guru
            return response()->json([
                'success' => true, 
                'message' => $exists ? 'Siswa sudah absen hari ini.' : 'Absensi berhasil dicatat!',
                'siswa' => [
                    'id' => $siswa->id,
                    'name' => $siswa->name,
                    'id_siswa' => $siswa->id_siswa,
                    'kelas' => $siswa->kelas ? $siswa->kelas->nama_kelas : '-',
                ]
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Scan error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan sistem saat memproses absensi.']);
        }
    }

    public function createRequest()
    {
        return view('siswa.attendance_request');
    }

    public function storeRequest(Request $request)
    {
        $request->validate([
            'status' => 'required|in:izin,sakit',
            'keterangan' => 'required|string|max:500',
            'bukti_gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = auth()->user();
        
        $exists = \App\Models\Attendance::where('user_id', $user->id)
                    ->where('date', date('Y-m-d'))
                    ->exists();

        if ($exists) {
            return redirect()->route('siswa.attendance')->withErrors(['error' => 'Anda sudah memiliki catatan absen hari ini.']);
        }

        $imagePath = null;
        if ($request->hasFile('bukti_gambar')) {
            $imagePath = $request->file('bukti_gambar')->store('attendance_proofs', config('filesystems.upload_disk'));
        }

        \App\Models\Attendance::create([
            'user_id' => $user->id,
            'id_siswa' => $user->id_siswa,
            'date' => date('Y-m-d'),
            'check_in' => date('H:i:s'),
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'bukti_gambar' => $imagePath,
        ]);

        return redirect()->route('siswa.attendance')->with('success', 'Pengajuan ' . ucfirst($request->status) . ' berhasil dikirim.');
    }

    public function siswaAttendance()
    {
        $attendances = \App\Models\Attendance::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();
        return view('siswa.attendance', compact('attendances'));
    }

    public function approve($id)
    {
        if (auth()->user()->role !== 'guru') abort(403);
        $attendance = \App\Models\Attendance::findOrFail($id);
        $attendance->update(['is_approved' => true]);
        return back()->with('success', 'Status absensi berhasil disetujui.');
    }

    public function reject($id)
    {
        if (auth()->user()->role !== 'guru') abort(403);
        $attendance = \App\Models\Attendance::findOrFail($id);
        $attendance->update([
            'is_approved' => false,
            'status' => 'alpa'
        ]);
        return back()->with('success', 'Status absensi ditolak, siswa dianggap alpa.');
    }
}
