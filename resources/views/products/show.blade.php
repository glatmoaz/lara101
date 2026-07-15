@extends('layouts.productbook')

@section('title', $product->name)

@section('content')
    <div class="card">
        <h1>{{ $product->name }}</h1>

        <p>
            <strong>Product Code:</strong>
            {{ $product->code }}
        </p>

        <p>
            <strong>Category:</strong>
            {{ $product->category->name }}
        </p>

        <p>
            <strong>Subcategory:</strong>
            {{ $product->subcategory->name }}
        </p>

        <p>
            <strong>Price:</strong>
            RM {{ number_format($product->price, 2) }}
        </p>

        <p>
            <strong>Quantity:</strong>
            {{ $product->quantity }}
        </p>

        <p>
            <strong>Description:</strong>
        </p>

        <p>
            {{ $product->description
                ?: 'No description provided.' }}
        </p>

        <a
            href="{{ route(
                'products.edit',
                $product
            ) }}"
            class="button"
        >
            Edit
        </a>

        <a
            href="{{ route('products.index') }}"
            class="button button-secondary"
        >
            Back
        </a>
    </div>
@endsection
