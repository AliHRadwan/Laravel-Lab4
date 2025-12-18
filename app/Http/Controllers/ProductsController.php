<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\call;

class ProductsController extends Controller
{
    public function updateProduct(UpdateProductRequest $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validateData = $request->validated();

        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }

            $imagePath = $request->file('image')->store('products/images', 'public');
        }

        $product->update([
            'title' => $validateData['title'],
            'price' => $validateData['price'],
            'description' => $validateData['description'],
            'category_id' => $validateData['category_id'],
            'image_path' => $imagePath,
        ]);

        return response()->json(['message' => 'Product updated successfully'], 200);
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if ($product !== null) {
            $product->delete();
            return response()->json(['message' => 'Product deleted successfully'], 200);
        } else {
            return response()->json(['message' => 'Product not found'], 404);
        }
    }

    public function createProduct(CreateProductRequest $request)
    {
        $validateData = $request->validated();

        $validateData['image_path'] = $request->file('image')->store('products/images', 'public');

        Product::create($validateData);
        return response()->json(['message' => 'Product created successfully'], 201);
    }

    public function getProduct($id)
    {
        $product = Product::with('category')->find($id);

        if ($product !== null) {
            return response()->json($product, 200);
        } else {
            return response()->json(['message' => 'Product not found'], 404);
        }
    }

    public function getAllProducts()
    {
        $paginator = Product::with('category')->latest()->paginate(10);
        return response()->json($paginator, 200);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->query('query');

        $paginator = Product::where('title', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->with('category')
            ->paginate(10);

        return response()->json($paginator, 200);
    }
}
