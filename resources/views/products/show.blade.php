@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <form action="{{ route('products.edit', ['id' => $data['id']]) }}" method="post" class="container my-5 w-25 p-3 bg-dark-subtle rounded-4">
        @csrf

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Title</label>
            <input type="text" name="title" value="{{ $data['title'] }}" class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Price</label>
            <input type="number" name="price" value="{{ $data['price'] }}" class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Description</label>
            <textarea name="description" value="{{ $data['description'] }}" class="form-control" rows="3">{{ $data['description'] }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection