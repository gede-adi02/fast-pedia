<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Models\UserModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    private ?string $authenticatedRole = null;

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $berhasil = $this->prosesLogin(
            trim((string) $validated['username']),
            (string) $validated['password']
        );

        if (! $berhasil) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password tidak valid.');
        }

        if ($this->authenticatedRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    public function prosesLogin(string $username, string $password): bool
    {
        $this->authenticatedRole = null;

        $admin = AdminModel::cekKredensial($username);

        if ($admin !== null) {
            if (! $this->verifikasiPassword($password, $admin->password_hash)) {
                return false;
            }

            $this->authenticatedRole = 'admin';
            $this->buatSession((int) $admin->id_admin, 'admin');

            return true;
        }

        $user = UserModel::cekKredensial($username);

        if ($user === null || ! $this->verifikasiPassword($password, $user->password_hash)) {
            return false;
        }

        $this->authenticatedRole = 'user';
        $this->buatSession((int) $user->id_user, 'user');

        return true;
    }

    public function verifikasiPassword(string $inputPassword, string $passwordHash): bool
    {
        return Hash::check($inputPassword, $passwordHash);
    }

    public function buatSession(int $idPengguna, string $role): void
    {
        $otherGuard = $role === 'admin' ? 'user' : 'admin';

        if (Auth::guard($otherGuard)->check()) {
            Auth::guard($otherGuard)->logout();
        }

        Auth::guard($role)->loginUsingId($idPengguna);
        request()->session()->regenerate();
        request()->session()->put([
            'id_pengguna' => $idPengguna,
            'role' => $role,
        ]);
    }

    public function logout(): RedirectResponse
    {
        $this->prosesLogout();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    public function prosesLogout(): void
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        if (Auth::guard('user')->check()) {
            Auth::guard('user')->logout();
        }

        request()->session()->forget(['id_pengguna', 'role']);
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    public function dashboardAdmin(): View
    {
        $totalBuku = BukuModel::query()->count();
        $totalKategori = KategoriModel::query()->count();
        $totalUser = UserModel::query()->count();
        $totalAdmin = AdminModel::query()->count();
        $bukuTerbaru = BukuModel::query()
            ->with(['kategori', 'admin'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalUser',
            'totalAdmin',
            'bukuTerbaru'
        ));
    }

    public function dashboardUser(): View
    {
        $totalBuku = BukuModel::query()->count();
        $totalKategori = KategoriModel::query()->count();
        $bukuTerbaru = BukuModel::query()
            ->with(['kategori', 'admin'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('user.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'bukuTerbaru'
        ));
    }
}