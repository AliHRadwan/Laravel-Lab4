@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
    <div class="d-flex flex-column align-items-center my-5">
        <form action="{{ route('products.create') }}" method="post" class="w-25 p-3 bg-dark-subtle rounded-4" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="#" class="form-label">Title</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="mb-3">
                <label for="#" class="form-label">Price</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0.01">
            </div>
            <div class="mb-3">
                <label for="#" class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="#" class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category_id" class="form-select" required>
                    <option disabled selected>Select a Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

        @if ($errors->any())
            <div class="alert alert-danger rounded-4 mt-2">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection