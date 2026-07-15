@php
    $selectedCategoryId = old(
        'category_id',
        $product->category_id ?? ''
    );

    $selectedSubcategoryId = old(
        'subcategory_id',
        $product->subcategory_id ?? ''
    );
@endphp

<div class="form-group">
    <label for="category_id">
        Category
    </label>

    <select
        name="category_id"
        id="category_id"
        required
    >
        <option value="">
            Select a category
        </option>

        @foreach ($categories as $category)
            <option
                value="{{ $category->id }}"
                @selected(
                    (string) $selectedCategoryId ===
                    (string) $category->id
                )
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label>
        Subcategory
    </label>

    <div
        id="subcategory-container"
        data-selected="{{ $selectedSubcategoryId }}"
        data-url-template="{{ route(
            'categories.subcategories',
            ['category' => '__CATEGORY__']
        ) }}"
    >
        <p class="subcategory-message">
            Select a category first.
        </p>
    </div>

    @error('subcategory_id')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="name">
        Product Name
    </label>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $product->name ?? '') }}"
        maxlength="150"
        required
    >

    @error('name')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="code">
        Product Code
    </label>

    <input
        type="text"
        name="code"
        id="code"
        value="{{ old('code', $product->code ?? '') }}"
        maxlength="50"
        required
    >

    @error('code')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="description">
        Description
    </label>

    <textarea
        name="description"
        id="description"
        maxlength="2000"
    >{{ old('description', $product->description ?? '') }}</textarea>

    @error('description')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="price">
        Price
    </label>

    <input
        type="number"
        name="price"
        id="price"
        value="{{ old('price', $product->price ?? '') }}"
        min="0"
        step="0.01"
        required
    >

    @error('price')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="quantity">
        Quantity
    </label>

    <input
        type="number"
        name="quantity"
        id="quantity"
        value="{{ old('quantity', $product->quantity ?? 0) }}"
        min="0"
        step="1"
        required
    >

    @error('quantity')
        <div class="error">
            {{ $message }}
        </div>
    @enderror
</div>

<button type="submit">
    {{ $buttonText }}
</button>

<a
    href="{{ route('products.index') }}"
    class="button button-secondary"
>
    Cancel
</a>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect =
        document.getElementById('category_id');

    const subcategoryContainer =
        document.getElementById('subcategory-container');

    const selectedSubcategoryId =
        subcategoryContainer.dataset.selected;

    const urlTemplate =
        subcategoryContainer.dataset.urlTemplate;

    function showMessage(message) {
        subcategoryContainer.innerHTML = '';

        const paragraph =
            document.createElement('p');

        paragraph.className =
            'subcategory-message';

        paragraph.textContent = message;

        subcategoryContainer.appendChild(
            paragraph
        );
    }

    function createRadioButton(
        subcategory,
        selectedId
    ) {
        const wrapper =
            document.createElement('label');

        wrapper.className =
            'radio-option';

        const radio =
            document.createElement('input');

        radio.type = 'radio';
        radio.name = 'subcategory_id';
        radio.value = subcategory.id;
        radio.required = true;

        if (
            String(subcategory.id) ===
            String(selectedId)
        ) {
            radio.checked = true;
        }

        const text =
            document.createElement('span');

        text.textContent =
            subcategory.name;

        wrapper.appendChild(radio);
        wrapper.appendChild(text);

        return wrapper;
    }

    async function loadSubcategories(
        categoryId,
        selectedId = ''
    ) {
        if (!categoryId) {
            showMessage(
                'Select a category first.'
            );

            return;
        }

        showMessage(
            'Loading subcategories...'
        );

        try {
            const url =
                urlTemplate.replace(
                    '__CATEGORY__',
                    categoryId
                );

            const response =
                await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

            if (!response.ok) {
                throw new Error(
                    'Unable to load subcategories.'
                );
            }

            const subcategories =
                await response.json();

            subcategoryContainer.innerHTML = '';

            if (subcategories.length === 0) {
                showMessage(
                    'No subcategories are available.'
                );

                return;
            }

            subcategories.forEach(
                function (subcategory) {
                    const radioOption =
                        createRadioButton(
                            subcategory,
                            selectedId
                        );

                    subcategoryContainer
                        .appendChild(radioOption);
                }
            );
        } catch (error) {
            console.error(error);

            showMessage(
                'Unable to load subcategories.'
            );
        }
    }

    categorySelect.addEventListener(
        'change',
        function () {
            loadSubcategories(this.value);
        }
    );

    if (categorySelect.value) {
        loadSubcategories(
            categorySelect.value,
            selectedSubcategoryId
        );
    }
});
</script>
@endpush
