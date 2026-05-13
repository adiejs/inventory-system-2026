<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function getAllCategories(): Collection
    {
        return Category::orderBy('name', 'asc')->get();
    }

    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);
        return $category;
    }

    public function deleteCategory(Category $category): bool
    {
        // Validasi tambahan: jangan hapus kategori jika sudah dipakai oleh produk
        if ($category->products()->exists()) {
            throw new \Exception('Kategori tidak bisa dihapus karena masih digunakan oleh produk.');
        }

        return $category->delete();
    }
}