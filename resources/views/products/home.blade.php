@extends('layouts.app')

@section('title', 'Products')


@section('content')



    <div class="container my-5">
        @if (session()->has('success'))
            <div x-data="{show: true}" x-init="setTimeout(() => show = false, 3000)">
                <div x-show="show" class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            </div>

        @endif

        <table class="table table-hover">
            <thead>
                <tr class="align-middle">
                    <th scope="col">#</th>
                    <th scope="col">Image</th>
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
                        <td><img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" width="90" height="50"></td>
                        <td>{{ $product->title }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>
                            <a href="{{ route('products.details', ['id' => $product->id]) }}" class="btn btn-success">View</a>
                            <a href="{{ route('products.show', ['id' => $product->id]) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('products.delete', ['id' => $product->id]) }}" method="post"
                                class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        {{ $products->links() }}

    </div>

@endsection