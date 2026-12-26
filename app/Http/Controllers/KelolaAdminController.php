<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class KelolaAdminController extends Controller
{
    private MessageBag $validationErrors;

    public function __construct()
    {
        $this->validationErrors = new MessageBag();
    }

    public function index(): View
    {
        $daftarAdmin = AdminModel::paginateAdmin(15);
        $idAdminLogin = (int) Auth::guard('admin')->id();

        return view('admin.admins.index', compact('daftarAdmin', 'idAdminLogin'));
    }

    public function create(): View
    {
        return view('admin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->extractPayload($request);

        if (! $this->validasiDataAdmin($data)) {
            return back()
                ->withErrors($this->validationErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        if (AdminModel::cekUsernameTerdaftar($data['username']) || UserModel::cekUsernameTerdaftar($data['username'])) {
            return back()
                ->withErrors(['username' => 'Username sudah digunakan.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        try {
            $berhasil = $this->tambahAdmin($data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal menambahkan data admin.');
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data admin berhasil ditambahkan.');
    }

    public function edit(int $idAdmin): View|RedirectResponse
    {
        $admin = $this->getDetailAdmin($idAdmin);

        if ($admin === null) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Data admin tidak ditemukan.');
        }

        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, int $idAdmin): RedirectResponse
    {
        if ($this->getDetailAdmin($idAdmin) === null) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Data admin tidak ditemukan.');
        }

        $data = $this->extractPayload($request);

        if (! $this->validasiDataAdmin($data, true)) {
            return back()
                ->withErrors($this->validationErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        if (AdminModel::cekUsernameTerdaftar($data['username'], $idAdmin) || UserModel::cekUsernameTerdaftar($data['username'])) {
            return back()
                ->withErrors(['username' => 'Username sudah digunakan.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        try {
            $berhasil = $this->ubahAdmin($idAdmin, $data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal memperbarui data admin.');
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(int $idAdmin): RedirectResponse
    {
        $idAdminLogin = (int) Auth::guard('admin')->id();

        if ($this->cekAkunSendiri($idAdmin, $idAdminLogin)) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Akun sendiri tidak dapat dihapus.');
        }

        if ($this->getDetailAdmin($idAdmin) === null) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Data admin tidak ditemukan.');
        }

        if (! $this->hapusAdmin($idAdmin, $idAdminLogin)) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Gagal menghapus data admin.');
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data admin berhasil dihapus.');
    }

    public function getDaftarAdmin(): Collection
    {
        return AdminModel::getAllAdmin();
    }

    public function getDetailAdmin(int $idAdmin): ?AdminModel
    {
        return AdminModel::getAdminById($idAdmin);
    }

    public function validasiDataAdmin(array $data, bool $isUpdate = false): bool
    {
        $passwordRule = $isUpdate
            ? ['nullable', 'string', 'min:8', 'max:255', 'confirmed', Password::defaults()]
            : ['required', 'string', 'min:8', 'max:255', 'confirmed', Password::defaults()];

        $validator = Validator::make($data, [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash:ascii'],
            'password' => $passwordRule,
        ]);

        $this->validationErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function tambahAdmin(array $data): bool
    {
        return AdminModel::insertAdmin([
            'nama_lengkap' => trim((string) $data['nama_lengkap']),
            'username' => trim((string) $data['username']),
            'password_hash' => (string) $data['password'],
        ]);
    }

    public function ubahAdmin(int $idAdmin, array $data): bool
    {
        $payload = [
            'nama_lengkap' => trim((string) $data['nama_lengkap']),
            'username' => trim((string) $data['username']),
        ];

        if (! empty($data['password'])) {
            $payload['password_hash'] = (string) $data['password'];
        }

        return AdminModel::updateAdmin($idAdmin, $payload);
    }

    public function hapusAdmin(int $idAdmin, int $idAdminLogin): bool
    {
        if ($this->cekAkunSendiri($idAdmin, $idAdminLogin)) {
            return false;
        }

        return AdminModel::deleteAdmin($idAdmin);
    }

    public function cekAkunSendiri(int $idAdmin, int $idAdminLogin): bool
    {
        return $idAdmin === $idAdminLogin;
    }

    private function extractPayload(Request $request): array
    {
        return [
            'nama_lengkap' => is_string($request->input('nama_lengkap')) ? trim($request->input('nama_lengkap')) : $request->input('nama_lengkap'),
            'username' => is_string($request->input('username')) ? trim($request->input('username')) : $request->input('username'),
            'password' => $request->filled('password') ? $request->input('password') : null,
            'password_confirmation' => $request->filled('password_confirmation') ? $request->input('password_confirmation') : null,
        ];
    }
}