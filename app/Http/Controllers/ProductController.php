<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // tampilkan semua produk
    public function index()
    {
        $products = Product::latest()->get();
        return view('home', compact('products'));
    }

    // tambah produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_product' => 'required|string|max:100',
            'kategori'     => 'required|in:makanan,minuman,snack,lainnya',
            'deskripsi'    => 'nullable|string',
            'stok'         => 'required|integer|min:0',
            'harga'        => 'required|numeric|min:0',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_product', 'kategori', 'deskripsi', 'stok', 'harga']);

        // Simpan gambar ke storage jika diupload
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('foto', 'public');
            $data['gambar'] = basename($path);
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // update produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_product' => 'required|string|max:100',
            'kategori'     => 'required|in:makanan,minuman,snack,lainnya',
            'deskripsi'    => 'nullable|string',
            'stok'         => 'required|integer|min:0',
            'harga'        => 'required|numeric|min:0',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->only(['nama_product', 'kategori', 'deskripsi', 'stok', 'harga']);

        // Ganti gambar jika diupload baru
        if ($request->hasFile('gambar')) {
            // hapus gambar lama jika ada
            if ($product->gambar && Storage::disk('public')->exists('foto/'.$product->gambar)) {
                Storage::disk('public')->delete('foto/'.$product->gambar);
            }

            $path = $request->file('gambar')->store('foto', 'public');
            $data['gambar'] = basename($path);
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // hapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // hapus gambar juga dari storage
        if ($product->gambar && Storage::disk('public')->exists('foto/'.$product->gambar)) {
            Storage::disk('public')->delete('foto/'.$product->gambar);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
