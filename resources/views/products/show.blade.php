@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <form action="{{ route('products.update', ['id' => $product->id]) }}" method="post"
        class="container my-5 w-25 p-3 bg-dark-subtle rounded-4" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="#" class="form-label">Title</label>
            <input type="text" name="title" value="{{ $product->title }}" class="form-control">
        </div>
        <div class="mb-3">
            <label for="#" class="form-label">Price</label>
            <input type="number" name="price" value="{{ $product->price }}" class="form-control" step="0.01" min="0.01">
        </div>
        <div class="mb-3">
            <label for="#" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="#" class="form-label">Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category_id" required>

                <option value="" disabled {{ $product->category_id ? '' : 'selected' }}>Select a Category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($product->category_id == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection