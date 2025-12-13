@extends('layouts.app')

@section('title', 'Products')


@section('content')
    <table class="table table-hover container my-5">
        <thead>
            <tr class="align-middle">
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Price</th>
                <th scope="col">Description</th>
                <th scope="col">Category</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="align-middle">
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>
                        <a href="{{ route('products.details', ['id' => $product->id]) }}" class="btn btn-success">View</a>
                        <a href="{{ route('products.show', ['id' => $product->id]) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('products.delete', ['id' => $product->id]) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            
        </tbody>
    </table>
@endsection