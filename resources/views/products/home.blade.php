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

        <table class="table table-hover table-fixed">
            <thead>
                <tr class="align-middle">
                    <th scope="col" style="width: 5%;">#</th>

                    <th scope="col" style="width: 100px;">Image</th>

                    <th scope="col" style="width: 20%;">Title</th>

                    <th scope="col" style="width: 10%;">Price</th>

                    <th scope="col" style="width: 35%;">Description</th>

                    <th scope="col" style="width: 15%;">Category</th>

                    <th scope="col" style="width: 15%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="align-middle">
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" width="90"
                                height="50" style="object-fit: cover;">
                        </td>
                        <td>{{ $product->title }}</td>
                        <td>{{ $product->price }}</td>

                        <td>
                            <div class="text-truncate" style="max-width: 300px;" title="{{ $product->description }}">
                                {{ $product->description }}
                            </div>
                        </td>

                        <td>{{ $product->category->name }}</td>
                        <td style="width: auto;">
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('products.details', ['id' => $product->id]) }}"
                                    class="btn btn-sm btn-success">View</a>

                                <a href="{{ route('products.show', ['id' => $product->id]) }}"
                                    class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('products.delete', ['id' => $product->id]) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $products->links() }}
    </div>
@endsection