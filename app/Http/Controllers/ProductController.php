<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('name')->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|integer|min:0',
            'ideal_stock' => 'required|integer|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'unit' => $request->unit,
            'min_stock' => $request->min_stock,
            'ideal_stock' => $request->ideal_stock,
            'enable_serial' => $request->has('enable_serial'),
        ]);

        return redirect()->route('products.index')->with('success', 'Produto criado com sucesso!');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $id,
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|integer|min:0',
            'ideal_stock' => 'required|integer|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'unit' => $request->unit,
            'min_stock' => $request->min_stock,
            'ideal_stock' => $request->ideal_stock,
            'enable_serial' => $request->has('enable_serial'),
        ]);

        return redirect()->route('products.index')->with('success', 'Produto atualizado!');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produto removido!');
    }
}