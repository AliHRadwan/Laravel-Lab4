@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="container my-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0 text-secondary">Product Details</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <img src="{{ asset('storage/' . $product->image_path) }}" 
                         class="img-thumbnail rounded" 
                         alt="{{ $product->title }}"
                         style="max-width: 100%; height: auto;">
                </div>

                <div class="col-md-8">
                    <dl class="row">
                        <dt class="col-sm-3 text-muted">Product Title</dt>
                        <dd class="col-sm-9 fw-bold">{{ $product->title }}</dd>

                        <dt class="col-sm-3 text-muted">Category</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-warning text-dark">{{ $product->category->name }}</span>
                        </dd>

                        <dt class="col-sm-3 text-muted">Price</dt>
                        <dd class="col-sm-9 text-success fw-bold">${{ $product->price }}</dd>

                        <dt class="col-sm-3 text-muted">Description</dt>
                        <dd class="col-sm-9">{{ $product->description }}</dd>

                        <dt class="col-sm-3 text-muted">Created At</dt>
                        <dd class="col-sm-9">{{ $product->created_at->format('M d, Y') }}</dd>
                    </dl>
                    
                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('products.home') }}" class="btn btn-secondary me-2">Back</a>
                        <a href="{{ route('products.show', ['id' => $product->id]) }}" class="btn btn-primary">Edit Product</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection