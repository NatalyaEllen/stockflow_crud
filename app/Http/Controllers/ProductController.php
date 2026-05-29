<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::all();
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'category' => 'required|min:3',
            'price' => 'required|numeric',
            'quantity' => 'required|integer'
        ]);

        return Product::create($request->only([
            'name',
            'category',
            'price',
            'quantity'
        ]));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'category' => 'required|min:3',
            'price' => 'required|numeric',
            'quantity' => 'required|integer'
        ]);

        $product = Product::findOrFail($id);

        $product->update($request->only([
            'name',
            'category',
            'price',
            'quantity'
        ]));

        return $product;
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Produto excluído com sucesso!'
        ]);
    }
}
