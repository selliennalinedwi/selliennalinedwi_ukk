<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoriesController extends BaseController
{
    protected CategoryModel $categories;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->categories = new CategoryModel();
    }

    public function index()
    {
        $data['categories'] = $this->categories->orderBy('name')->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[3]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id = $this->categories->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);
        log_activity('create', 'category', $id, $this->request->getPost());
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = $this->categories->find($id);
        if (!$category) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }
        return view('admin/categories/edit', ['category' => $category]);
    }

    public function update(int $id)
    {
        $rules = ['name' => 'required|min_length[3]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categories->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);
        log_activity('update', 'category', $id, $this->request->getPost());
        return redirect()->to('/admin/categories')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        $this->categories->delete($id);
        log_activity('delete', 'category', $id, []);
        return redirect()->to('/admin/categories')->with('success', 'Kategori dihapus.');
    }
}
