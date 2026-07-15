@extends('layouts.productbook')

@section('title', 'Edit Product')

@section('content')
    <div class="card">
        <h1>Edit Product</h1>

        <form
            action="{{ route(
                'products.update',
                $product
            ) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            @include('products._form', [
                'buttonText' => 'Update Product',
            ])
        </form>
    </div>
@endsection
