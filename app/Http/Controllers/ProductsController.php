<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    private static $defaultProducts = [
        ['id' => 1, 'title' => 'Mobile', 'price' => 10000, 'description' => 'Samsung Mobile'],
        ['id' => 2, 'title' => 'Tablet', 'price' => 15000, 'description' => 'Samsung Tablet'],
        ['id' => 3, 'title' => 'TV', 'price' => 20000, 'description' => 'Samsung TV'],
    ];

    public function showProduct($id)
    {
        $products = session('products', self::$defaultProducts);
        $currentProduct = null;
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                $currentProduct = $product;
            }
        }

        if ($currentProduct !== null) {
            return view('products.show', ['data' => $currentProduct]);
        } else {
            return view('products.notFound');
        }
    }

    public function editProduct(Request $request, $id)
    {
        $products = session('products', self::$defaultProducts);

        $newProductDetails = [
            'id' => $id,
            'title' => $request->input('title'),
            'price' => $request->input('price'),
            'description' => $request->input('description')
        ];

        $found = false;
        foreach ($products as $key => $product) {
            if ($product['id'] == $id) {
                $products[$key] = $newProductDetails;
                $found = true;
                break;
            }
        }

        if ($found) {
            session(['products' => $products]);
            return redirect()->route('products.home');
        } else {
            return view('products.notFound');
        }
    }

    public function deleteProduct($id) 
    {
        $products = session('products', self::$defaultProducts);

        $found = false;
        foreach ($products as $key => $product) {
            if ($product['id'] == $id) {
                unset($products[$key]);
                $products = array_values($products);
                $found = true;
                break;
            }
        }

        if ($found) {
            session(['products' => $products]);
            return redirect()->route('products.home');
        } else {
            return view('products.notFound');
        }
    }

    public function createProduct()
    {
        return view('products.create');
    }

    public function storeProduct(Request $request)
    {
        $products = session('products', self::$defaultProducts);
        $newProduct = [
            'id' => count($products) + 1,
            'title' => $request->input('title'),
            'price' => $request->input('price'),
            'description' => $request->input('description')
        ];

        $products[] = $newProduct;
        session(['products' => $products]);

        return redirect()->route('products.home');
    }

    public function getProduct($id)
    {
        $products = session('products', self::$defaultProducts);
        $currentProduct = null;
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                $currentProduct = $product;
            }
        }

        if ($currentProduct !== null) {
            return view('products.details', ['data' => $currentProduct]);
        } else {
            return view('products.notFound');
        }
    }

    public function getAllProducts()
    {
        $products = session('products', self::$defaultProducts);
        return view('products.home', ['data' => $products]);
    }
}
