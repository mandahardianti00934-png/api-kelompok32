<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ProductController extends Controller
{
    public function index()
    {
        $data_toko = [
            'nama_toko'   => 'PMI Forensic Clock AR — Katalog Modul & Kit',
            'alamat_toko' => 'Telkom University — Kelompok 32 (PWI 2)',
            'status_toko' => 'Aktif & Terhubung MySQL + REST API',
        ];

        $data_product = Product::with('category')->orderBy('id_product', 'desc')->paginate(10);

        return view('pages.product.index', [
            'data_toko'   => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

    public function show($id)
    {
        $product = Product::with('category')->where('id_product', $id)->firstOrFail();
        $imageMeta = Base64ImageHelper::inspect($product->image_base64);

        return view('pages.product.show', compact('product', 'imageMeta'));
    }

    public function addProduct()
    {
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('pages.product.addProduct', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:50',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
            'id_category'   => 'required|exists:category_product,id_category',
            'image'         => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'  => 'nullable|string',
        ], [
            'name_product.min'       => 'Nama produk minimal 4 karakter.',
            'name_product.max'       => 'Nama produk maksimal 50 karakter.',
            'name_product.required'  => 'Nama produk wajib diisi.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer'  => 'Stok produk harus berupa angka bulat.',
            'stock_product.min'      => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer'  => 'Harga produk harus berupa angka bulat.',
            'price_product.min'      => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required'  => 'Deskripsi produk wajib diisi.',
            'id_category.required'   => 'Kategori produk wajib dipilih.',
        ]);

        $imageBase64 = null;
        try {
            if ($request->hasFile('image')) {
                $imageBase64 = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->filled('image_base64')) {
                $imageBase64 = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        Product::create([
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
            'image_base64'  => $imageBase64,
            'id_category'   => $request->id_category,
        ]);

        return redirect('/product')->with('message', 'Data Produk Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::where('id_product', $id)->firstOrFail();
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('pages.product.editProduct', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:50',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
            'id_category'   => 'required|exists:category_product,id_category',
            'image'         => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'  => 'nullable|string',
            'remove_image'  => 'nullable|boolean',
        ], [
            'name_product.min'       => 'Nama produk minimal 4 karakter.',
            'name_product.max'       => 'Nama produk maksimal 50 karakter.',
            'name_product.required'  => 'Nama produk wajib diisi.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer'  => 'Stok produk harus berupa angka bulat.',
            'stock_product.min'      => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer'  => 'Harga produk harus berupa angka bulat.',
            'price_product.min'      => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required'  => 'Deskripsi produk wajib diisi.',
        ]);

        $product = Product::where('id_product', $id)->firstOrFail();

        $payload = [
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
            'id_category'   => $request->id_category,
        ];

        try {
            if ($request->boolean('remove_image')) {
                $payload['image_base64'] = null;
            } elseif ($request->hasFile('image')) {
                $payload['image_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->filled('image_base64')) {
                $payload['image_base64'] = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        $product->update($payload);

        return redirect('/product')->with('message', 'Data Produk Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $product = Product::where('id_product', $id)->firstOrFail();
        $product->delete();

        return redirect('/product')->with('message', 'Data Produk Berhasil Dihapus');
    }
}
