<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $gurus = Guru::with('user')->latest()->paginate(10);
        $user = Auth::user();

        return view('guru.index', compact('gurus', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:guru,nip',
            'email' => 'required|email|unique:guru,email|unique:users,email',
            'password' => 'required|min:2',
        ]);

        DB::beginTransaction();
        try {
            // Create User first
            $user = User::create([
                'name'        => $request->nama,
                'email'       => $request->email,
                'phone'       => $request->nip, // Use NIP as phone
                'password'    => md5($request->password),
                'level'       => 2, // Level 2 for guru
                'created_by'  => Auth::id(),
            ]);

            // Create Guru
            $guru = Guru::create([
                'nama'        => $request->nama,
                'nip'         => $request->nip,
                'email'       => $request->email,
                'created_by'  => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('guru.index')->with('success', 'Guru dan User berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('guru.index')->with('error', 'Gagal menambahkan guru: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $guru = Guru::findOrFail($id);
        return view('guru.show', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $guru = Guru::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $guru = Guru::with('user')->findOrFail($id);
        $oldEmail = $guru->email;
        $user = User::where('email', $oldEmail)->first();

        $emailValidation = 'required|email|unique:guru,email,' . $guru->id;
        if ($user) {
            $emailValidation .= '|unique:users,email,' . $user->id;
        } else {
            $emailValidation .= '|unique:users,email';
        }

        $request->validate([
            'nama'  => 'required|string|max:255',
            'nip'   => 'required|string|unique:guru,nip,' . $guru->id,
            'email' => $emailValidation,
            'password' => 'nullable|min:2',
        ]);

        DB::beginTransaction();
        try {
            // Update Guru
            $guru->nama  = $request->nama;
            $guru->nip   = $request->nip;
            $guru->email = $request->email;
            $guru->updated_by = Auth::id();
            $guru->save();

            // Update or Create User
            if ($user) {
                // Update existing user
                $user->name = $request->nama;
                $user->email = $request->email;
                $user->phone = $request->nip;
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
                    'phone'       => $request->nip,
                    'password'    => md5($request->password ?? 'password123'), // Default password if not provided
                    'level'       => 2,
                    'created_by'  => Auth::id(),
                ]);
            }

            DB::commit();
            return redirect()->route('guru.index')->with('success', 'Guru dan User berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('guru.index')->with('error', 'Gagal mengupdate guru: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $guru = Guru::findOrFail($id);

        DB::beginTransaction();
        try {
            // Delete associated user
            $user = User::where('email', $guru->email)->first();
            if ($user) {
                $user->deleted_by = Auth::id();
                $user->save();
                $user->delete(); // HARD DELETE
            }

            // Delete guru
            $guru->deleted_by = Auth::id();
            $guru->save();
            $guru->delete(); // HARD DELETE

            DB::commit();
            return redirect()->route('guru.index')
                ->with('success', 'Guru dan User berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('guru.index')
                ->with('error', 'Gagal menghapus guru: ' . $e->getMessage());
        }
    }
}
