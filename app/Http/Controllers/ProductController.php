<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    private static $defaultProducts = [
        ["id" => 101, "name" => "Sample Product", "category" => "Category A", "quantity" => 10, "price" => 500.00],
        ["id" => 102, "name" => "Another Product", "category" => "Category B", "quantity" => 5, "price" => 250.00],
    ];

    public function index()
    {
        // Load from session or use defaults
        $products = session('products', self::$defaultProducts);
        return view('ProductInfo', compact('products'));
    }


    public function store(Request $request)
    {
        $products = session('products', self::$defaultProducts);

        $newProduct = [
            "id" => $request->product_id,
            "name" => $request->product_name,
            "category" => $request->product_category,
            "quantity" => $request->product_quantity,
            "price" => $request->product_price,
        ];

        $products[] = $newProduct;
        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product added!');
    }

    public function edit($id)
    {
        $products = session('products', self::$defaultProducts);

        $product = collect($products)->firstWhere('id', $id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }

        return view('ProductInfoEdit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $products = session('products', self::$defaultProducts);

        foreach ($products as &$p) {
            if ($p['id'] == $id) {
                $p['name'] = $request->product_name;
                $p['category'] = $request->product_category;
                $p['quantity'] = $request->product_quantity;
                $p['price'] = $request->product_price;
            }
        }

        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product updated!');
    }

    public function destroy($id)
    {
        $products = session('products', self::$defaultProducts);

        $products = array_filter($products, function ($p) use ($id) {
            return $p['id'] != $id;
        });

        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }

    public function search(Request $request)
    {
        $keyword = $request->search;

        $products = session('products', self::$defaultProducts);

        $filtered = collect($products)->filter(function ($p) use ($keyword) {
            return stripos($p['name'], $keyword) !== false;
        });

        return view('ProductInfo', ['products' => $filtered]);
    }
}