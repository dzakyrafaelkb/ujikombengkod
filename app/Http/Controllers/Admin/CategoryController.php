<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori; 

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil seluruh data kategori
        $categories = Kategori::all();
        // Pastikan path view sesuai: pages.admin.category.index
        return view('pages.admin.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi input nama
        $payload = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        // Simpan data baru
        Kategori::create([
            'nama' => $payload['nama'],
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        // Validasi input
        $payload = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        // Cari data berdasarkan ID atau tampilkan error 404 jika tidak ada
        $category = Kategori::findOrFail($id);
        $category->nama = $payload['nama'];
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        // Hapus data kategori
        Kategori::destroy($id);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}