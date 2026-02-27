<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ItemModel;

class ItemsController extends BaseController
{
    protected ItemModel $items;
    protected CategoryModel $categories;

    public function __construct()
    {
        $this->items = new ItemModel();
        $this->categories = new CategoryModel();
    }

    public function index()
    {
        $builder = $this->items->where('is_active', 1);
        $search = $this->request->getGet('q');
        $category = $this->request->getGet('category');

        if ($search) {
            $builder->like('name', $search);
        }
        if ($category) {
            $builder->where('category_id', $category);
        }

        $data = [
            'items'      => $builder->orderBy('id', 'DESC')->findAll(),
            'categories' => $this->categories->findAll(),
        ];
        return view('peminjam/items/index', $data);
    }

    public function show(int $id)
    {
        $item = $this->items->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Alat tidak ditemukan.');
        }
        return view('peminjam/items/show', ['item' => $item]);
    }
}
