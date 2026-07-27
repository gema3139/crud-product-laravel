<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
                ->latest()
                ->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'name'=>'required',
            'price'=>'required',
            'stock'=>'required'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success','Product berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'=>'required',
            'name'=>'required',
            'price'=>'required',
            'stock'=>'required'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success','Product berhasil diubah');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success','Product berhasil dihapus');
    }
}