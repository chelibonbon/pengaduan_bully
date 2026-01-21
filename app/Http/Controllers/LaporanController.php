<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\HistoriPengaduan;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PengaduanExport;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display dashboard with statistics
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->isSiswa()) {
            return $this->siswaDashboard();
        } elseif ($user->isGuru()) {
            return $this->guruDashboard();
        } else {
            return $this->adminDashboard();
        }
    }

    /**
     * Siswa dashboard
     */
    private function siswaDashboard()
    {
        $user = Auth::user();
        $siswaId = $user->siswa_id;

        $stats = [
            'total_pengaduan' => Pengaduan::where('siswa_id', $siswaId)->count(),
            'menunggu_persetujuan' => Pengaduan::where('siswa_id', $siswaId)
                ->where('status', Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS)->count(),
            'disetujui' => Pengaduan::where('siswa_id', $siswaId)
                ->where('status', Pengaduan::STATUS_DISETUJUI_WALI_KELAS)->count(),
            'ditindak' => Pengaduan::where('siswa_id', $siswaId)
                ->where('status', Pengaduan::STATUS_DITINDAK_KESISWAAN)->count(),
            'selesai' => Pengaduan::where('siswa_id', $siswaId)
                ->where('status', Pengaduan::STATUS_KASUS_SELESAI)->count(),
            'ditolak' => Pengaduan::where('siswa_id', $siswaId)
                ->where('status', Pengaduan::STATUS_TIDAK_DISETUJUI_WALI_KELAS)->count(),
        ];

        $recentPengaduans = Pengaduan::where('siswa_id', $siswaId)
            ->with(['waliKelas'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.siswa', compact('stats', 'recentPengaduans'));
    }

    /**
     * Guru dashboard
     */
    private function guruDashboard()
    {
        $user = Auth::user();
        $guruId = $user->guru_id;

        // Get rombel ID dari guru
        $guru = Guru::find($guruId);
        $rombelId = $guru ? $guru->rombel_id : null;

        $stats = [
            'total_pengaduan' => Pengaduan::where('wali_kelas_id', $guruId)->count(),
            'menunggu_persetujuan' => Pengaduan::where('wali_kelas_id', $guruId)
                ->where('status', Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS)->count(),
            'disetujui' => Pengaduan::where('wali_kelas_id', $guruId)
                ->where('status', Pengaduan::STATUS_DISETUJUI_WALI_KELAS)->count(),
            'ditolak' => Pengaduan::where('wali_kelas_id', $guruId)
                ->where('status', Pengaduan::STATUS_TIDAK_DISETUJUI_WALI_KELAS)->count(),
        ];

        $recentPengaduans = Pengaduan::where('wali_kelas_id', $guruId)
            ->with(['siswa'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.guru', compact('stats', 'recentPengaduans'));
    }

    /**
     * Admin dashboard
     */
    private function adminDashboard()
    {
        $stats = [
            'total_pengaduan' => Pengaduan::count(),
            'menunggu_persetujuan' => Pengaduan::where('status', Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS)->count(),
            'disetujui' => Pengaduan::where('status', Pengaduan::STATUS_DISETUJUI_WALI_KELAS)->count(),
            'ditindak' => Pengaduan::where('status', Pengaduan::STATUS_DITINDAK_KESISWAAN)->count(),
            'selesai' => Pengaduan::where('status', Pengaduan::STATUS_KASUS_SELESAI)->count(),
            'ditolak' => Pengaduan::where('status', Pengaduan::STATUS_TIDAK_DISETUJUI_WALI_KELAS)->count(),
        ];

        // Bulanan stats untuk chart
        $monthlyStats = Pengaduan::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('month')
            ->get();

        // Pengaduan per status
        $statusStats = Pengaduan::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $recentPengaduans = Pengaduan::with(['siswa', 'waliKelas'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'monthlyStats', 'statusStats', 'recentPengaduans'));
    }

    /**
     * Laporan bulanan
     */
    public function bulanan(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki izin mengakses laporan.');
        }

        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $pengaduans = Pengaduan::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with(['siswa', 'waliKelas', 'tindakLanjuts'])
            ->latest()
            ->get();

        $stats = [
            'total' => $pengaduans->count(),
            'menunggu' => $pengaduans->where('status', Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS)->count(),
            'disetujui' => $pengaduans->where('status', Pengaduan::STATUS_DISETUJUI_WALI_KELAS)->count(),
            'ditolak' => $pengaduans->where('status', Pengaduan::STATUS_TIDAK_DISETUJUI_WALI_KELAS)->count(),
            'ditindak' => $pengaduans->where('status', Pengaduan::STATUS_DITINDAK_KESISWAAN)->count(),
            'selesai' => $pengaduans->where('status', Pengaduan::STATUS_KASUS_SELESAI)->count(),
        ];

        return view('laporan.bulanan', compact('pengaduans', 'stats', 'bulan', 'tahun'));
    }

    /**
     * Histori pengaduan
     */
    public function histori(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isSiswa()) {
            // Siswa hanya bisa lihat histori pengaduan miliknya
            $histori = HistoriPengaduan::whereHas('pengaduan', function($query) use ($user) {
                $query->where('siswa_id', $user->siswa_id);
            })
            ->with(['pengaduan.siswa', 'user'])
            ->latest()
            ->paginate(20);
        } elseif ($user->isGuru()) {
            // Guru bisa lihat histori pengaduan di rombelnya
            $histori = HistoriPengaduan::whereHas('pengaduan', function($query) use ($user) {
                $query->where('wali_kelas_id', $user->guru_id);
            })
            ->with(['pengaduan.siswa', 'user'])
            ->latest()
            ->paginate(20);
        } else {
            // Admin bisa lihat semua histori
            $histori = HistoriPengaduan::with(['pengaduan.siswa', 'user'])
                ->latest()
                ->paginate(20);
        }

        // Filter options
        $aksiOptions = HistoriPengaduan::getAksiOptions();

        return view('laporan.histori', compact('histori', 'aksiOptions'));
    }

    /**
     * Filter histori
     */
    public function filterHistori(Request $request)
    {
        $user = Auth::user();
        $aksi = $request->get('aksi');
        $tanggal = $request->get('tanggal');

        $query = HistoriPengaduan::with(['pengaduan.siswa', 'user']);

        // Apply role-based filter
        if ($user->isSiswa()) {
            $query->whereHas('pengaduan', function($query) use ($user) {
                $query->where('siswa_id', $user->siswa_id);
            });
        } elseif ($user->isGuru()) {
            $query->whereHas('pengaduan', function($query) use ($user) {
                $query->where('wali_kelas_id', $user->guru_id);
            });
        }

        // Apply filters
        if ($aksi) {
            $query->where('aksi', $aksi);
        }

        if ($tanggal) {
            $query->whereDate('created_at', $tanggal);
        }

        $histori = $query->latest()->paginate(20);
        $aksiOptions = HistoriPengaduan::getAksiOptions();

        return view('laporan.histori', compact('histori', 'aksiOptions'));
    }
}
