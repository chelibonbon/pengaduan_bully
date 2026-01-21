<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class RombelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $rombels = Rombel::with(['kelas', 'jurusan', 'wali'])->latest()->paginate(10);
        $kelass = Kelas::all();
        $jurusans = Jurusan::all();
        $gurus = Guru::all();
        $user = Auth::user();

        return view('rombel.index', compact('rombels', 'kelass', 'jurusans', 'gurus', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kelass = Kelas::all();
        $jurusans = Jurusan::all();
        $gurus = Guru::all();
        return view('rombel.create', compact('kelass', 'jurusans', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_rombel' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_guru_id' => 'required|exists:guru,id',
        ]);

        Rombel::create([
            'nama_rombel' => $request->nama_rombel,
            'kelas_id' => $request->kelas_id,
            'jurusan_id' => $request->jurusan_id,
            'wali_guru_id' => $request->wali_guru_id,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $rombel = Rombel::findOrFail($id);
        return view('rombel.show', compact('rombel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $rombel = Rombel::findOrFail($id);
        $kelass = Kelas::all();
        $jurusans = Jurusan::all();
        $gurus = Guru::all();
        return view('rombel.edit', compact('rombel', 'kelass', 'jurusans', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $rombel = Rombel::findOrFail($id);

        $request->validate([
            'nama_rombel' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_guru_id' => 'required|exists:guru,id',
        ]);

        $rombel->nama_rombel = $request->nama_rombel;
        $rombel->kelas_id = $request->kelas_id;
        $rombel->jurusan_id = $request->jurusan_id;
        $rombel->wali_guru_id = $request->wali_guru_id;
        $rombel->updated_by = Auth::id();
        $rombel->save();

        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $rombel = Rombel::findOrFail($id);

        $rombel->deleted_by = Auth::id();
        $rombel->save();
        $rombel->delete(); // HARD DELETE

        return redirect()->route('rombel.index')
            ->with('success', 'Rombel berhasil dihapus!');
    }
}
