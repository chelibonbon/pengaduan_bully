<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use App\Models\BuktiTindakLanjut;
use App\Models\HistoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TindakLanjutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin')->except(['index', 'show']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Pengaduan $pengaduan)
    {
        return view('tindak_lanjut.create', compact('pengaduan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'jenis_tindakan' => 'required|in:' . implode(',', array_keys(TindakLanjut::getJenisTindakanOptions())),
            'deskripsi_tindakan' => 'required|string|max:1000',
            'tanggal_tindakan' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $tindakLanjut = TindakLanjut::create([
                'pengaduan_id' => $pengaduan->id,
                'kesiswaan_id' => Auth::user()->guru_id,
                'jenis_tindakan' => $request->jenis_tindakan,
                'deskripsi_tindakan' => $request->deskripsi_tindakan,
                'tanggal_tindakan' => $request->tanggal_tindakan,
                'created_by' => Auth::user()->id,
            ]);

            // Handle bukti upload
            if ($request->hasFile('bukti')) {
                foreach ($request->file('bukti') as $index => $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('bukti_tindak_lanjut', 'public');
                        
                        BuktiTindakLanjut::create([
                            'tindak_lanjut_id' => $tindakLanjut->id,
                            'jenis_bukti' => $request->jenis_bukti[$index] ?? 'dokumen',
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                            'file_size' => $file->getSize(),
                            'keterangan' => $request->keterangan_bukti[$index] ?? '',
                            'created_by' => Auth::user()->id,
                        ]);
                    }
                }
            }

            // Log histori
            HistoriPengaduan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => Auth::user()->id,
                'aksi' => HistoriPengaduan::AKSI_TINDAKAN_DITAMBAHKAN,
                'deskripsi' => 'Tindakan ' . TindakLanjut::getJenisTindakanOptions()[$request->jenis_tindakan] . ' ditambahkan',
                'created_by' => Auth::user()->id,
            ]);

            DB::commit();

            return redirect()->route('pengaduan.show', $pengaduan->id)
                ->with('success', 'Tindak lanjut berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TindakLanjut $tindakLanjut)
    {
        return view('tindak_lanjut.edit', compact('tindakLanjut'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TindakLanjut $tindakLanjut)
    {
        $request->validate([
            'jenis_tindakan' => 'required|in:' . implode(',', array_keys(TindakLanjut::getJenisTindakanOptions())),
            'deskripsi_tindakan' => 'required|string|max:1000',
            'tanggal_tindakan' => 'required|date',
            'hasil_tindakan' => 'nullable|string|max:1000',
            'tanggal_selesai_tindakan' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            $tindakLanjut->update([
                'jenis_tindakan' => $request->jenis_tindakan,
                'deskripsi_tindakan' => $request->deskripsi_tindakan,
                'tanggal_tindakan' => $request->tanggal_tindakan,
                'hasil_tindakan' => $request->hasil_tindakan,
                'tanggal_selesai_tindakan' => $request->tanggal_selesai_tindakan,
                'updated_by' => Auth::user()->id,
            ]);

            // Handle bukti upload
            if ($request->hasFile('bukti')) {
                foreach ($request->file('bukti') as $index => $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('bukti_tindak_lanjut', 'public');
                        
                        BuktiTindakLanjut::create([
                            'tindak_lanjut_id' => $tindakLanjut->id,
                            'jenis_bukti' => $request->jenis_bukti[$index] ?? 'dokumen',
                            'file_path' => $path,
                            'file_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                            'file_size' => $file->getSize(),
                            'keterangan' => $request->keterangan_bukti[$index] ?? '',
                            'created_by' => Auth::user()->id,
                        ]);
                    }
                }
            }

            // Log histori
            HistoriPengaduan::create([
                'pengaduan_id' => $tindakLanjut->pengaduan_id,
                'user_id' => Auth::user()->id,
                'aksi' => HistoriPengaduan::AKSI_TINDAKAN_DIUBAH,
                'deskripsi' => 'Tindakan diperbarui',
                'created_by' => Auth::user()->id,
            ]);

            DB::commit();

            return redirect()->route('pengaduan.show', $tindakLanjut->pengaduan_id)
                ->with('success', 'Tindak lanjut berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TindakLanjut $tindakLanjut)
    {
        try {
            DB::beginTransaction();

            // Log histori
            HistoriPengaduan::create([
                'pengaduan_id' => $tindakLanjut->pengaduan_id,
                'user_id' => Auth::user()->id,
                'aksi' => HistoriPengaduan::AKSI_TINDAKAN_DIHAPUS,
                'deskripsi' => 'Tindakan dihapus',
                'created_by' => Auth::user()->id,
            ]);

            // Delete bukti files
            foreach ($tindakLanjut->buktiTindakLanjuts as $bukti) {
                Storage::disk('public')->delete($bukti->file_path);
            }

            $tindakLanjut->delete();

            DB::commit();

            return redirect()->route('pengaduan.show', $tindakLanjut->pengaduan_id)
                ->with('success', 'Tindak lanjut berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Add bukti to existing tindak lanjut
     */
    public function addBukti(Request $request, TindakLanjut $tindakLanjut)
    {
        $request->validate([
            'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
            'keterangan' => 'required|string|max:255',
        ]);

        try {
            if ($request->hasFile('bukti') && $request->file('bukti')->isValid()) {
                $path = $request->file('bukti')->store('bukti_tindak_lanjut', 'public');
                
                BuktiTindakLanjut::create([
                    'tindak_lanjut_id' => $tindakLanjut->id,
                    'jenis_bukti' => 'dokumen',
                    'file_path' => $path,
                    'file_name' => $request->file('bukti')->getClientOriginalName(),
                    'mime_type' => $request->file('bukti')->getMimeType(),
                    'file_size' => $request->file('bukti')->getSize(),
                    'keterangan' => $request->keterangan,
                    'created_by' => Auth::user()->id,
                ]);

                // Log histori
                HistoriPengaduan::create([
                    'pengaduan_id' => $tindakLanjut->pengaduan_id,
                    'user_id' => Auth::user()->id,
                    'aksi' => HistoriPengaduan::AKSI_BUKTI_DITAMBAHKAN,
                    'deskripsi' => 'Bukti tindak lanjut ditambahkan',
                    'created_by' => Auth::user()->id,
                ]);
            }

            return back()->with('success', 'Bukti berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Delete bukti tindak lanjut
     */
    public function deleteBukti(BuktiTindakLanjut $bukti)
    {
        try {
            // Log histori
            HistoriPengaduan::create([
                'pengaduan_id' => $bukti->tindakLanjut->pengaduan_id,
                'user_id' => Auth::user()->id,
                'aksi' => HistoriPengaduan::AKSI_BUKTI_DIHAPUS,
                'deskripsi' => 'Bukti tindak lanjut dihapus',
                'created_by' => Auth::user()->id,
            ]);

            Storage::disk('public')->delete($bukti->file_path);
            $bukti->delete();

            return back()->with('success', 'Bukti berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
