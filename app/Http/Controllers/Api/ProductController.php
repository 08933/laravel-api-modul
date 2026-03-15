<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // GET: Ambil produk + search + pagination
    public function index(Request $request)
    {
        // mulai query
        $query = Product::with('category');

        // fitur search nama produk
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // pagination
        $products = $query->latest()->paginate(5);

        return response()->json($products, 200);
    }

    // POST: Tambah produk + upload gambar
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // upload gambar
        $image = $request->file('image');
        $image->storeAs('public/products', $image->hashName());

        // simpan produk
        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $image->hashName()
        ]);

        return response()->json([
            'message' => 'Produk berhasil dibuat',
            'data' => $product
        ], 201);
    }
}
