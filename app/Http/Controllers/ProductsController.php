<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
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
            'category_id' => $request->input('category_id'),
            'image_path' => $request->file('image') ? $request->file('image')->store('products/images', 'public') : $product->image_path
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

    public function createProduct(CreateProductRequest $request)
    {
        $validateData = $request->validated();

        $validateData['image_path'] = $request->file('image')->store('products/images', 'public');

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
        $paginator = Product::with('category')->latest()->paginate(10);
        return view('products.home', ['products' => $paginator]);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->query('query');

        $paginator = Product::where('title', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->with('category')
            ->paginate(10);

        return view('products.home', ['products' => $paginator, 'searchQuery' => $query]);
    }
}
