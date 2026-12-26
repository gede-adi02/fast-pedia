<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegistrasiController extends Controller
{
    private MessageBag $validationErrors;

    public function __construct()
    {
        $this->validationErrors = new MessageBag();
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = [
            'nama_lengkap' => is_string($request->input('nama_lengkap')) ? trim($request->input('nama_lengkap')) : $request->input('nama_lengkap'),
            'username' => is_string($request->input('username')) ? trim($request->input('username')) : $request->input('username'),
            'email' => is_string($request->input('email')) ? strtolower(trim($request->input('email'))) : $request->input('email'),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
        ];

        if (! $this->validasiDataRegistrasi($data)) {
            return back()
                ->withErrors($this->validationErrors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $errors = new MessageBag();

        if (! $this->cekUsernameTersedia($data['username'])) {
            $errors->add('username', 'Username sudah digunakan.');
        }

        if (! $this->cekEmailTersedia($data['email'])) {
            $errors->add('email', 'Email sudah terdaftar.');
        }

        if ($errors->isNotEmpty()) {
            return back()
                ->withErrors($errors)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        try {
            $berhasil = $this->registrasiUser($data);
        } catch (QueryException) {
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Registrasi gagal. Username atau email mungkin sudah digunakan.');
        }

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function validasiDataRegistrasi(array $data): bool
    {
        $validator = Validator::make($data, [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash:ascii'],
            'email' => ['required', 'string', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', Password::defaults()],
        ]);

        $this->validationErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function cekUsernameTersedia(string $username): bool
    {
        return ! UserModel::cekUsernameTerdaftar($username)
            && ! AdminModel::cekUsernameTerdaftar($username);
    }

    public function cekEmailTersedia(string $email): bool
    {
        return ! UserModel::cekEmailTerdaftar($email);
    }

    public function hashPassword(string $password): string
    {
        return Hash::make($password);
    }

    public function registrasiUser(array $data): bool
    {
        return UserModel::insertUser([
            'nama_lengkap' => trim((string) $data['nama_lengkap']),
            'username' => trim((string) $data['username']),
            'email' => strtolower(trim((string) $data['email'])),
            'password_hash' => (string) $data['password'],
        ]);
    }
}