@extends('layouts.productbook')

@section('title', 'Add Product')

@section('content')
    <div class="card">
        <h1>Add Product</h1>

        <form
            action="{{ route('products.store') }}"
            method="POST"
        >
            @csrf

            @include('products._form', [
                'buttonText' => 'Save Product',
            ])
        </form>
    </div>
@endsection
