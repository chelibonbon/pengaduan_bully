<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Terapi;
use App\Models\Ekskul;
use App\Models\Daftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;

class FrontController extends Controller
{
public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $level = session('level');

    return view('FrontEnd.index', compact('level'));
}

public function daftarEkskul(): View
{
    // Check if user is level 3 (siswa)
    if (Auth::user()->level != 3) {
        abort(403, 'Unauthorized');
    }

    // Get the siswa record for the logged-in user
    $siswa = Auth::user()->siswa;
    if (!$siswa) {
        abort(404, 'Siswa record not found');
    }

    // Check current registrations count
    $currentRegistrations = $siswa->daftar()->count();
    $maxRegistrations = 4;

    if ($currentRegistrations >= $maxRegistrations) {
        return view('daftar.limit_reached', compact('siswa', 'currentRegistrations', 'maxRegistrations'));
    }

    // Get all ekskuls
    $ekskuls = Ekskul::all();

    return view('daftar.create', compact('ekskuls', 'siswa', 'currentRegistrations', 'maxRegistrations'));
}

public function storeDaftarEkskul(Request $request): RedirectResponse
{
    // Check if user is level 3 (siswa)
    if (Auth::user()->level != 3) {
        abort(403, 'Unauthorized');
    }

    // Get the siswa record for the logged-in user
    $siswa = Auth::user()->siswa;
    if (!$siswa) {
        abort(404, 'Siswa record not found');
    }

    $request->validate([
        'ekskul_id' => 'required|exists:ekskul,id',
    ]);

    // Create daftar entry with status 'pending'
    Daftar::create([
        'siswa_id' => $siswa->id,
        'ekskul_id' => $request->ekskul_id,
        'status' => 'pending',
        'created_by' => Auth::id(),
    ]);

    return redirect()->route('home')->with('success', 'Pendaftaran ekskul berhasil diajukan!');
}

   // public function therapists()
   // {
   //     $terapis = Terapi::with('jadwals')->get();
   //
   //     foreach ($terapis as $terapi) {
   //         $terapi->status = $terapi->jadwals->contains('status', 'available') ? 'available' : 'unavailable';
   //     }
   //
   //     return view('FrontEnd.therapists', compact('terapis'));
   // }
}
