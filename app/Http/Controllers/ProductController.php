<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with([
                'category:id,name',
                'subcategory:id,name',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'products.index',
            compact('products')
        );
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'products.create',
            compact('categories')
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'subcategory_id' => [
                'required',
                'integer',

                Rule::exists('subcategories', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'category_id',
                            $request->input('category_id')
                        )
                    ),
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:products,code',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product created successfully.'
            );
    }

    public function show(
        Product $product
    ): View {
        $product->load([
            'category:id,name',
            'subcategory:id,name',
        ]);

        return view(
            'products.show',
            compact('product')
        );
    }

    public function edit(
        Product $product
    ): View {
        $categories = Category::orderBy('name')->get();

        return view(
            'products.edit',
            compact('product', 'categories')
        );
    }

    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'subcategory_id' => [
                'required',
                'integer',

                Rule::exists('subcategories', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'category_id',
                            $request->input('category_id')
                        )
                    ),
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique('products', 'code')
                    ->ignore($product->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product updated successfully.'
            );
    }

    public function destroy(
        Product $product
    ): RedirectResponse {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product deleted successfully.'
            );
    }
}
