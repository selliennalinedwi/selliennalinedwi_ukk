<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

class AuthController extends BaseController
{
    protected UserModel $users;

    public function __construct()
    {
        helper(['form', 'url', 'activity']);
        $this->users = new UserModel();
    }

    public function login()
    {
        return view('auth/login');
    }

    public function processLogin(): RedirectResponse
    {
        $validation = Services::validation();
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->users->where('email', $email)->where('is_active', 1)->first();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $sessionData = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        session()->set('user', $sessionData);
        log_activity('login', 'user', $user['id'], ['email' => $user['email']]);

        return redirect()->to('/dashboard')->with('success', 'Berhasil login.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister(): RedirectResponse
    {
        $validation = Services::validation();
        $rules = [
            'name'                  => 'required|min_length[3]',
            'email'                 => 'required|valid_email|is_unique[users.email]',
            'password'              => 'required|min_length[6]',
            'password_confirmation' => 'matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'peminjam',
            'is_active'     => 1,
        ];

        $userId = $this->users->insert($data);
        $sessionData = [
            'id'    => $userId,
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => 'peminjam',
        ];
        session()->set('user', $sessionData);
        log_activity('register', 'user', $userId, ['email' => $data['email']]);

        return redirect()->to('/dashboard')->with('success', 'Registrasi berhasil.');
    }

    public function logout(): RedirectResponse
    {
        $user = session()->get('user');
        session()->destroy();
        if ($user) {
            log_activity('logout', 'user', $user['id'], ['email' => $user['email']]);
        }
        return redirect()->to(route_to('auth.login'))->with('success', 'Berhasil logout.');
    }
}
