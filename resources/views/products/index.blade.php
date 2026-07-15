@extends('layouts.productbook')

@section('title', 'Product List')

@section('content')
    <div class="card">
        <div
            style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            "
        >
            <h1>Product List</h1>

            <a
                href="{{ route('products.create') }}"
                class="button"
            >
                Add Product
            </a>
        </div>

        @if ($products->isEmpty())
            <p>No products have been added.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                {{ $product->code }}
                            </td>

                            <td>
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ $product->category->name }}
                            </td>

                            <td>
                                {{ $product->subcategory->name }}
                            </td>

                            <td>
                                RM {{ number_format(
                                    $product->price,
                                    2
                                ) }}
                            </td>

                            <td>
                                {{ $product->quantity }}
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        href="{{ route(
                                            'products.show',
                                            $product
                                        ) }}"
                                        class="button"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="{{ route(
                                            'products.edit',
                                            $product
                                        ) }}"
                                        class="button button-secondary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route(
                                            'products.destroy',
                                            $product
                                        ) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this product?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="button-danger"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
