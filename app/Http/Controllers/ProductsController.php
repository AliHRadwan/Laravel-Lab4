<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

use function Pest\Laravel\call;

class ProductsController extends Controller
{
    public function showProduct($id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        if ($product !== null) {
            return view('products.show', ['product' => $product, 'categories' => $categories]);
        } else {
            return view('products.notFound');
        }
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);

        $newProductDetails = [
            'title' => $request->input('title'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id')
        ];

        if ($product !== null) {
            $product->update($newProductDetails);
            return redirect()->route('products.home');
        } else {
            return view('products.notFound');
        }
    }

    public function deleteProduct($id) 
    {
        $product = Product::find($id);

        if ($product !== null) {
            $product->delete();
            return redirect()->route('products.home');
        } else {
            return view('products.notFound');
        }
    }

    public function createProductForm()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function createProduct(Request $request)
    {
        $validateData = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:50'],
            'price' => ['required', 'numeric', 'min:1'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required']
        ], [
            'title.required' => 'Product title is required',
            'title.min' => 'Product title should be at least 5 characters',
            'title.max' => 'Product title max allowd chars are 50',
            'price.required' => 'Product price is required',
            'price.min' => 'Product price should be greater than 0'
        ]);

        // $newProduct = [
        //     'title' => $request->input('title'),
        //     'price' => $request->input('price'),
        //     'description' => $request->input('description'),
        //     'category_id' => $request->input('category_id')
        // ];

        Product::create($validateData);
        return redirect()->route('products.home')->with('success', 'Product ' . $validateData['title'] . ' created successfully');
    }

    public function getProduct($id)
    {
        $product = Product::with('category')->find($id);

        if ($product !== null) {
            return view('products.details', ['product' => $product]);
        } else {
            return view('products.notFound');
        }
    }

    public function getAllProducts()
    {
        $paginator = Product::with('category')->paginate(10);
        return view('products.home', ['products' => $paginator]);
    }
}
