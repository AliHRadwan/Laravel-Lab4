@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <table class="table table-hover container my-5">
        <thead>
            <tr class="align-middle">
                <th scope="col">Title</th>
                <th scope="col">Price</th>
                <th scope="col">Description</th>
                <th scope="col">Category</th>
            </tr>
        </thead>
        <tbody>
                <tr class="align-middle">
                    <td>{{ $product->title }}</td>
                    <td>{{ $product-> price }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->category->name }}</td>
                </tr>
            
        </tbody>
    </table>
@endsection