<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda tidak aktif. Silakan hubungi admin.'
                ])->withInput();
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput();
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:siswa,guru',
            'siswa_id' => 'nullable|required_if:role,siswa|exists:siswa,id',
            'guru_id' => 'nullable|required_if:role,guru|exists:guru,id',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'siswa_id' => $request->role === 'siswa' ? $request->siswa_id : null,
                'guru_id' => $request->role === 'guru' ? $request->guru_id : null,
                'is_active' => true,
            ]);

            // Auto login after registration
            Auth::login($user);

            return redirect()->route('dashboard')
                ->with('success', 'Registrasi berhasil! Selamat datang ' . $user->name);

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database errors
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withErrors([
                    'email' => 'Email atau nomor telepon sudah terdaftar.'
                ])->withInput();
            }
            
            return back()->withErrors([
                'registration' => 'Terjadi kesalahan database: ' . $e->getMessage()
            ])->withInput();
            
        } catch (\Exception $e) {
            // Handle other errors
            return back()->withErrors([
                'registration' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Get siswa data for registration form
     */
    public function getSiswaData(Request $request)
    {
        $search = $request->get('search', '');
        
        $siswas = Siswa::where('nama', 'like', "%{$search}%")
            ->orWhere('nis', 'like', "%{$search}%")
            ->with('rombel')
            ->take(10)
            ->get()
            ->map(function ($siswa) {
                return [
                    'id' => $siswa->id,
                    'text' => $siswa->nama . ' (NIS: ' . $siswa->nis . ') - ' . ($siswa->rombel->nama ?? 'Tidak ada rombel'),
                ];
            });

        return response()->json($siswas);
    }

    /**
     * Get guru data for registration form
     */
    public function getGuruData(Request $request)
    {
        $search = $request->get('search', '');
        
        $gurus = Guru::where('nama', 'like', "%{$search}%")
            ->orWhere('nip', 'like', "%{$search}%")
            ->with('rombel')
            ->take(10)
            ->get()
            ->map(function ($guru) {
                return [
                    'id' => $guru->id,
                    'text' => $guru->nama . ' (NIP: ' . $guru->nip . ') - ' . ($guru->rombel->nama ?? 'Tidak ada rombel'),
                ];
            });

        return response()->json($gurus);
    }

    /**
     * Show profile page
     */
    public function profile()
    {
        $user = Auth::user();
        
        if ($user->isSiswa()) {
            $user->load('siswa.rombel');
        } elseif ($user->isGuru()) {
            $user->load('guru.rombel');
        }

        return view('auth.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|confirmed|min:8',
        ]);

        try {
            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            // Update password if provided
            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->withErrors([
                        'current_password' => 'Password saat ini salah.'
                    ])->withInput();
                }
                
                $updateData['password'] = Hash::make($request->new_password);
            }

            $user->update($updateData);

            return back()->with('success', 'Profil berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'profile' => 'Terjadi kesalahan: ' . $e->getMessage()
            ])->withInput();
        }
    }
}
