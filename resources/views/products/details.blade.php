@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <table class="table table-hover container my-5">
        <thead>
            <tr class="align-middle">
                <th scope="col">Title</th>
                <th scope="col">Price</th>
                <th scope="col">Description</th>
            </tr>
        </thead>
        <tbody>
                <tr class="align-middle">
                    <td>{{ $data['title'] }}</td>
                    <td>{{ $data['price'] }}</td>
                    <td>{{ $data['description'] }}</td>
                </tr>
            
        </tbody>
    </table>
@endsection