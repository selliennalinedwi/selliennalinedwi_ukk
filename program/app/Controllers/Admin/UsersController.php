<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UsersController extends BaseController
{
    protected UserModel $users;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->users = new UserModel();
    }

    public function index()
    {
        $data['users'] = $this->users->findAll();
        return view('admin/users/index', $data);
    }

    public function create()
    {
        return view('admin/users/create');
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role'     => 'required|in_list[admin,petugas,peminjam]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'email'         => $this->request->getPost('email'),
            'role'          => $this->request->getPost('role'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $id = $this->users->insert($data);
        log_activity('create', 'user', $id, ['email' => $data['email']]);
        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = $this->users->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }
        return view('admin/users/edit', ['user' => $user]);
    }

    public function update(int $id)
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'  => 'required|in_list[admin,petugas,peminjam]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'      => $this->request->getPost('name'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($this->request->getPost('password')) {
            $data['password_hash'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->users->update($id, $data);
        log_activity('update', 'user', $id, ['email' => $data['email']]);
        return redirect()->to('/admin/users')->with('success', 'User diperbarui.');
    }

    public function delete(int $id)
    {
        $this->users->delete($id);
        log_activity('delete', 'user', $id, []);
        return redirect()->to('/admin/users')->with('success', 'User dihapus.');
    }
}
