<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ItemModel;

class ItemsController extends BaseController
{
    protected ItemModel $items;
    protected CategoryModel $categories;

    public function __construct()
    {
        helper(['form', 'activity']);
        $this->items = new ItemModel();
        $this->categories = new CategoryModel();
    }

    public function index()
    {
        $data['items'] = $this->items->select('items.*, categories.name as category_name')
            ->join('categories', 'categories.id = items.category_id', 'left')
            ->orderBy('items.id', 'DESC')->findAll();
        return view('admin/items/index', $data);
    }

    public function create()
    {
        $data['categories'] = $this->categories->findAll();
        return view('admin/items/create', $data);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[3]',
            'stock_total' => 'required|integer',
            'price_rate'  => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stockTotal = (int) $this->request->getPost('stock_total');
        $stockAvailable = (int) ($this->request->getPost('stock_available') ?? $stockTotal);
        if ($stockAvailable > $stockTotal) {
            $stockAvailable = $stockTotal;
        }

        $id = $this->items->insert([
            'category_id'     => $this->request->getPost('category_id'),
            'name'            => $this->request->getPost('name'),
            'stock_total'     => $stockTotal,
            'stock_available' => $stockAvailable,
            'condition'       => $this->request->getPost('condition'),
            'price_rate'      => $this->request->getPost('price_rate'),
            'description'     => $this->request->getPost('description'),
            'photo'           => $this->request->getPost('photo'),
            'is_active'       => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        log_activity('create', 'item', $id, $this->request->getPost());
        return redirect()->to('/admin/items')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $item = $this->items->select('items.*, categories.name as category_name')
            ->join('categories', 'categories.id = items.category_id', 'left')
            ->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Alat tidak ditemukan.');
        }
        return view('admin/items/show', ['item' => $item]);
    }

    public function edit(int $id)
    {
        $item = $this->items->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Alat tidak ditemukan.');
        }
        $data = [
            'item'       => $item,
            'categories' => $this->categories->findAll(),
        ];
        return view('admin/items/edit', $data);
    }

    public function update(int $id)
    {
        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[3]',
            'stock_total' => 'required|integer',
            'price_rate'  => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stockTotal = (int) $this->request->getPost('stock_total');
        $stockAvailable = (int) ($this->request->getPost('stock_available') ?? $stockTotal);
        if ($stockAvailable > $stockTotal) {
            $stockAvailable = $stockTotal;
        }

        $this->items->update($id, [
            'category_id'     => $this->request->getPost('category_id'),
            'name'            => $this->request->getPost('name'),
            'stock_total'     => $stockTotal,
            'stock_available' => $stockAvailable,
            'condition'       => $this->request->getPost('condition'),
            'price_rate'      => $this->request->getPost('price_rate'),
            'description'     => $this->request->getPost('description'),
            'photo'           => $this->request->getPost('photo'),
            'is_active'       => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        log_activity('update', 'item', $id, $this->request->getPost());
        return redirect()->to('/admin/items')->with('success', 'Alat diperbarui.');
    }

    public function delete(int $id)
    {
        $this->items->delete($id);
        log_activity('delete', 'item', $id, []);
        return redirect()->to('/admin/items')->with('success', 'Alat dihapus.');
    }
}
