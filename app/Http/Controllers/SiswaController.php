<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $siswas = Siswa::with(['user', 'rombel'])->latest()->paginate(10);
        $rombels = \App\Models\Rombel::all();
        $user = Auth::user();

        return view('siswa.index', compact('siswas', 'rombels', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $rombels = Rombel::all();
        return view('siswa.create', compact('rombels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:siswa,nis',
            'email' => 'required|email|unique:users,email',
            'rombel_id' => 'required|exists:rombel,id',
            'password' => 'required|min:2',
        ]);

        DB::beginTransaction();
        try {
            // Create User first
            $user = User::create([
                'name'        => $request->nama,
                'email'       => $request->email,
                'phone'       => $request->nis, // Use NIS as phone
                'password'    => md5($request->password),
                'level'       => 3, // Level 3 for siswa
                'created_by'  => Auth::id(),
            ]);

            // Create Siswa
            $siswa = Siswa::create([
                'nama'        => $request->nama,
                'nis'         => $request->nis,
                'rombel_id'   => $request->rombel_id,
                'created_by'  => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('siswa.index')->with('success', 'Siswa dan User berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('siswa.index')->with('error', 'Gagal menambahkan siswa: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $siswa = Siswa::findOrFail($id);
        $rombels = Rombel::all();
        return view('siswa.edit', compact('siswa', 'rombels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        $user = User::where('phone', $siswa->nis)->first();

        $emailValidation = 'required|email';
        if ($user) {
            $emailValidation .= '|unique:users,email,' . $user->id;
        } else {
            $emailValidation .= '|unique:users,email';
        }

        $request->validate([
            'nama'  => 'required|string|max:255',
            'nis'   => 'required|string|unique:siswa,nis,' . $siswa->id,
            'email' => $emailValidation,
            'rombel_id' => 'required|exists:rombel,id',
            'password' => 'nullable|min:2',
        ]);

        DB::beginTransaction();
        try {
            // Update Siswa
            $siswa->nama  = $request->nama;
            $siswa->nis   = $request->nis;
            $siswa->rombel_id = $request->rombel_id;
            $siswa->updated_by = Auth::id();
            $siswa->save();

            // Update or Create User
            if ($user) {
                // Update existing user
                $user->name = $request->nama;
                $user->email = $request->email;
                $user->phone = $request->nis;
                if ($request->filled('password')) {
                    $user->password = md5($request->password);
                }
                $user->updated_by = Auth::id();
                $user->save();
            } else {
                // Create new user if not exists
                $user = User::create([
                    'name'        => $request->nama,
                    'email'       => $request->email,
                    'phone'       => $request->nis,
                    'password'    => md5($request->password ?? 'password123'), // Default password if not provided
                    'level'       => 3,
                    'created_by'  => Auth::id(),
                ]);
            }

            DB::commit();
            return redirect()->route('siswa.index')->with('success', 'Siswa dan User berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('siswa.index')->with('error', 'Gagal mengupdate siswa: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $siswa = Siswa::findOrFail($id);

        DB::beginTransaction();
        try {
            // Delete associated user (link by phone/NIS)
            $user = User::where('phone', $siswa->nis)->first();
            if ($user) {
                $user->deleted_by = Auth::id();
                $user->save();
                $user->delete(); // HARD DELETE
            }

            // Delete siswa
            $siswa->deleted_by = Auth::id();
            $siswa->save();
            $siswa->delete(); // HARD DELETE

            DB::commit();
            return redirect()->route('siswa.index')
                ->with('success', 'Siswa dan User berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('siswa.index')
                ->with('error', 'Gagal menghapus siswa: ' . $e->getMessage());
        }
    }
}
