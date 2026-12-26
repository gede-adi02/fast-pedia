<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class KelolaUserController extends Controller
{
    private MessageBag $validationErrors;

    public function __construct()
    {
        $this->validationErrors = new MessageBag();
    }

    public function index(): View
    {
        $daftarUser = UserModel::paginateUser(15);

        return view('admin.users.index', compact('daftarUser'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->extractPayload($request);

        if (! $this->validasiDataUser($data)) {
            return back()
                ->withErrors($this->validationErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $duplicateErrors = $this->checkDuplicates($data['username'], $data['email']);

        if ($duplicateErrors->isNotEmpty()) {
            return back()
                ->withErrors($duplicateErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        try {
            $berhasil = $this->tambahUser($data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal menambahkan data user.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function edit(int $idUser): View|RedirectResponse
    {
        $user = $this->getDetailUser($idUser);

        if ($user === null) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, int $idUser): RedirectResponse
    {
        if ($this->getDetailUser($idUser) === null) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        $data = $this->extractPayload($request);

        if (! $this->validasiDataUser($data, true)) {
            return back()
                ->withErrors($this->validationErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $duplicateErrors = $this->checkDuplicates($data['username'], $data['email'], $idUser);

        if ($duplicateErrors->isNotEmpty()) {
            return back()
                ->withErrors($duplicateErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        try {
            $berhasil = $this->ubahUser($idUser, $data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal memperbarui data user.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(int $idUser): RedirectResponse
    {
        if ($this->getDetailUser($idUser) === null) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        if (! $this->hapusUser($idUser)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Gagal menghapus data user.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil dihapus.');
    }

    public function getDaftarUser(): Collection
    {
        return UserModel::getAllUser();
    }

    public function getDetailUser(int $idUser): ?UserModel
    {
        return UserModel::getUserById($idUser);
    }

    public function validasiDataUser(array $data, bool $isUpdate = false): bool
    {
        $passwordRule = $isUpdate
            ? ['nullable', 'string', 'min:8', 'max:255', 'confirmed', Password::defaults()]
            : ['required', 'string', 'min:8', 'max:255', 'confirmed', Password::defaults()];

        $validator = Validator::make($data, [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash:ascii'],
            'email' => ['required', 'string', 'email', 'max:100'],
            'password' => $passwordRule,
        ]);

        $this->validationErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function tambahUser(array $data): bool
    {
        return UserModel::insertUser([
            'nama_lengkap' => trim((string) $data['nama_lengkap']),
            'username' => trim((string) $data['username']),
            'email' => strtolower(trim((string) $data['email'])),
            'password_hash' => (string) $data['password'],
        ]);
    }

    public function ubahUser(int $idUser, array $data): bool
    {
        $payload = [
            'nama_lengkap' => trim((string) $data['nama_lengkap']),
            'username' => trim((string) $data['username']),
            'email' => strtolower(trim((string) $data['email'])),
        ];

        if (! empty($data['password'])) {
            $payload['password_hash'] = (string) $data['password'];
        }

        return UserModel::updateUser($idUser, $payload);
    }

    public function hapusUser(int $idUser): bool
    {
        return UserModel::deleteUser($idUser);
    }

    private function extractPayload(Request $request): array
    {
        return [
            'nama_lengkap' => is_string($request->input('nama_lengkap')) ? trim($request->input('nama_lengkap')) : $request->input('nama_lengkap'),
            'username' => is_string($request->input('username')) ? trim($request->input('username')) : $request->input('username'),
            'email' => is_string($request->input('email')) ? strtolower(trim($request->input('email'))) : $request->input('email'),
            'password' => $request->filled('password') ? $request->input('password') : null,
            'password_confirmation' => $request->filled('password_confirmation') ? $request->input('password_confirmation') : null,
        ];
    }

    private function checkDuplicates(string $username, string $email, ?int $excludeId = null): MessageBag
    {
        $errors = new MessageBag();

        if (UserModel::cekUsernameTerdaftar($username, $excludeId) || AdminModel::cekUsernameTerdaftar($username)) {
            $errors->add('username', 'Username sudah digunakan.');
        }

        if (UserModel::cekEmailTerdaftar($email, $excludeId)) {
            $errors->add('email', 'Email sudah terdaftar.');
        }

        return $errors;
    }
}