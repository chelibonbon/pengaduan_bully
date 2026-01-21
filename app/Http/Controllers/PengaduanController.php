<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\BuktiPengaduan;
use App\Models\HistoriPengaduan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isSiswa()) {
            // Siswa hanya bisa melihat pengaduan miliknya
            $pengaduans = Pengaduan::where('siswa_id', $user->siswa_id)
                ->with(['siswa', 'waliKelas', 'buktiPengaduans'])
                ->latest()
                ->paginate(10);
        } elseif ($user->isGuru()) {
            // Guru bisa melihat pengaduan siswa di rombelnya
            $guru = Guru::find($user->guru_id);
            $rombelId = $guru ? $guru->rombel_id : null;
            
            $pengaduans = Pengaduan::whereHas('siswa', function($query) use ($rombelId) {
                $query->where('rombel_id', $rombelId);
            })
            ->with(['siswa', 'waliKelas', 'buktiPengaduans'])
            ->latest()
            ->paginate(10);
        } else {
            // Admin bisa melihat semua pengaduan
            $pengaduans = Pengaduan::with(['siswa', 'waliKelas', 'buktiPengaduans'])
                ->latest()
                ->paginate(10);
        }

        return view('pengaduan.index', compact('pengaduans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user()->canCreatePengaduan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membuat pengaduan.');
        }

        return view('pengaduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->canCreatePengaduan()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membuat pengaduan.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'waktu_kejadian' => 'nullable|date_format:H:i',
            'tempat_kejadian' => 'required|string|max:255',
            'pelapor' => 'nullable|string|max:255',
            'is_anonim' => 'nullable|boolean',
            'bukti.*' => 'nullable|file|max:10240', // Max 10MB per file
            'keterangan_bukti.*' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $siswa = $user->siswa;

            // Dapatkan wali kelas dari siswa
            $waliKelasId = null;
            if ($siswa && $siswa->rombel) {
                $waliKelasId = $siswa->rombel->guru_id;
            }

            $pengaduan = Pengaduan::create([
                'siswa_id' => $siswa->id,
                'wali_kelas_id' => $waliKelasId,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'waktu_kejadian' => $request->waktu_kejadian,
                'tempat_kejadian' => $request->tempat_kejadian,
                'pelapor' => $request->is_anonim ? 'Anonim' : $request->pelapor ?? $siswa->nama,
                'is_anonim' => $request->boolean('is_anonim', false),
                'status' => Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS,
                'created_by' => $user->id,
            ]);

            // Upload bukti jika ada
            if ($request->hasFile('bukti')) {
                foreach ($request->file('bukti') as $index => $file) {
                    $path = $file->store('bukti_pengaduan', 'public');
                    
                    $jenisBukti = $this->getJenisBuktiFromFile($file);
                    $keterangan = $request->keterangan_bukti[$index] ?? null;

                    BuktiPengaduan::create([
                        'pengaduan_id' => $pengaduan->id,
                        'jenis_bukti' => $jenisBukti,
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'keterangan' => $keterangan,
                        'created_by' => $user->id,
                    ]);
                }
            }

            // Catat histori
            HistoriPengaduan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $user->id,
                'aksi' => HistoriPengaduan::AKSI_PENGADUAN_DIBUAT,
                'deskripsi' => 'Pengaduan baru dibuat oleh ' . $user->name,
                'created_by' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('pengaduan.show', $pengaduan->id)
                ->with('success', 'Pengaduan berhasil dibuat dan menunggu persetujuan wali kelas.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengaduan $pengaduan)
    {
        $user = Auth::user();
        
        // Check permission
        if ($user->isSiswa() && $pengaduan->siswa_id !== $user->siswa_id) {
            return back()->with('error', 'Anda tidak memiliki izin melihat pengaduan ini.');
        }

        if ($user->isGuru()) {
            // Guru hanya bisa melihat jika wali kelas atau guru kesiswaan
            if ($pengaduan->wali_kelas_id !== $user->guru_id && !$user->guru->is_kesiswaan) {
                return back()->with('error', 'Anda tidak memiliki izin melihat pengaduan ini.');
            }
        }

        $pengaduan->load(['siswa', 'waliKelas', 'buktiPengaduans', 'tindakLanjuts.kesiswaan', 'tindakLanjuts.buktiTindakLanjuts', 'historiPengaduans.user']);

        return view('pengaduan.show', compact('pengaduan'));
    }

    /**
     * Approve pengaduan (for wali kelas)
     */
    public function approve(Pengaduan $pengaduan)
    {
        $user = Auth::user();
        
        if (!$user->canApprovePengaduan()) {
            return back()->with('error', 'Anda tidak memiliki izin menyetujui pengaduan.');
        }

        if ($pengaduan->wali_kelas_id !== $user->guru_id) {
            return back()->with('error', 'Anda bukan wali kelas untuk pengaduan ini.');
        }

        if ($pengaduan->status !== Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS) {
            return back()->with('error', 'Pengaduan tidak dapat disetujui pada status ini.');
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => Pengaduan::STATUS_DISETUJUI_WALI_KELAS,
                'updated_by' => $user->id,
            ]);

            HistoriPengaduan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $user->id,
                'aksi' => HistoriPengaduan::AKSI_DISETUJUI_WALI_KELAS,
                'deskripsi' => 'Pengaduan disetujui oleh wali kelas ' . $user->name,
                'created_by' => $user->id,
            ]);

            DB::commit();

            return back()->with('success', 'Pengaduan berhasil disetujui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject pengaduan (for wali kelas)
     */
    public function reject(Request $request, Pengaduan $pengaduan)
    {
        $user = Auth::user();
        
        if (!$user->canApprovePengaduan()) {
            return back()->with('error', 'Anda tidak memiliki izin menolak pengaduan.');
        }

        if ($pengaduan->wali_kelas_id !== $user->guru_id) {
            return back()->with('error', 'Anda bukan wali kelas untuk pengaduan ini.');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        if ($pengaduan->status !== Pengaduan::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS) {
            return back()->with('error', 'Pengaduan tidak dapat ditolak pada status ini.');
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => Pengaduan::STATUS_TIDAK_DISETUJUI_WALI_KELAS,
                'alasan_penolakan' => $request->alasan_penolakan,
                'updated_by' => $user->id,
            ]);

            HistoriPengaduan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => $user->id,
                'aksi' => HistoriPengaduan::AKSI_DITOLAK_WALI_KELAS,
                'deskripsi' => 'Pengaduan ditolak oleh wali kelas ' . $user->name . '. Alasan: ' . $request->alasan_penolakan,
                'created_by' => $user->id,
            ]);

            DB::commit();

            return back()->with('success', 'Pengaduan berhasil ditolak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get jenis bukti from file
     */
    private function getJenisBuktiFromFile($file)
    {
        $mimeType = $file->getMimeType();
        
        if (str_starts_with($mimeType, 'image/')) {
            return BuktiPengaduan::JENIS_FOTO;
        } elseif (str_starts_with($mimeType, 'video/')) {
            return BuktiPengaduan::JENIS_VIDEO;
        } elseif (in_array($mimeType, ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])) {
            return BuktiPengaduan::JENIS_DOKUMEN;
        } else {
            return BuktiPengaduan::JENIS_LAINNYA;
        }
    }
}
