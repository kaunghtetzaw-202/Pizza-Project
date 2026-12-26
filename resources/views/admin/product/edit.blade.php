@extends('admin.layout.master')

@section('page-title')
    Edit Product
@endsection

@section('content')

    <div class="edit-product-page">

        <div class="action-footer d-flex justify-content-end me-3">

            <a href="{{ route('admin#productList') }}" class="border btn btn-light">
                Cancel
            </a>

        </div>


        <div class="mt-3 content-card">

            <form action="{{ route('admin#productUpdate', $product->id) }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- PRODUCT IMAGE --}}
                    <div class="col-12 col-md-4">

                        <div class="image-upload-card">

                            <div class="image-preview">

                                <img src="{{ asset('product_img/' . $product->image) }}" id="previewImage"
                                    alt="{{ $product->name }}">

                            </div>

                            <label class="upload-btn">

                                <input type="hidden" name="oldImage" value="{{ $product->image }}">

                                <i class="fa-solid fa-camera me-2"></i>
                                Change Image

                                <input type="file" name="image" id="productImageInput" hidden accept="image/*">

                            </label>

                        </div>

                        @error('image')
                            <small class="mt-2 text-danger d-block">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- PRODUCT --}}
                    <div class="col-12 col-md-8">
                        <div class="mb-4">

                            <label class="form-label">
                                Product Name
                            </label>

                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $product->name) }}">

                            @error('name')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <div class="row g-3">

                            {{-- CATEGORY --}}
                            <div class="col-12 col-sm-6">

                                <label class="form-label">
                                    Category
                                </label>

                                <select class="form-select" name="categoryId" id="categoryId">

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('categoryId', $product->category_id) == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('categoryId')
                                    <small class="mt-2 text-danger d-block">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- PRICE --}}
                            <div class="col-12 col-sm-6">

                                <label class="form-label">
                                    Price
                                </label>

                                <input type="number" step="0.01" min="0" name="price" class="form-control"
                                    value="{{ old('price', $product->price) }}">

                                @error('price')
                                    <small class="mt-2 text-danger d-block">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                        </div>


                        {{-- INGREDIENT SECTION --}}
                        @php

                            $selectedIngredients = array_map(
                                'intval',
                                (array) old('ingredients', $product->ingredients->pluck('id')->all()),
                            );
                            $groupedIngredients = [];

                            foreach ($ingredients as $ingredient) {
                                if ($ingredient->categories->isNotEmpty()) {
                                    foreach ($ingredient->categories as $category) {
                                        $groupedIngredients[$category->name][] = $ingredient;
                                    }
                                } else {
                                    $groupedIngredients['Uncategorized'][] = $ingredient;
                                }
                            }

                            ksort($groupedIngredients);
                        @endphp


                        <div class="mt-4 edit-ingredient-section">

                            <label class="edit-ingredient-label">

                                Ingredients

                                <i class="fa-solid fa-asterisk fa-2xs text-danger"></i>

                            </label>


                            <details class="edit-ingredient-dropdown">

                                <summary class="edit-ingredient-trigger">

                                    <span>
                                        Select Ingredients
                                    </span>

                                    <i class="fa-solid fa-chevron-down"></i>

                                </summary>


                                <div class="edit-ingredient-menu" id="editIngredientList">

                                    @forelse ($groupedIngredients as $categoryName => $categoryIngredients)
                                        <div class="edit-ingredient-category-header">
                                            {{ $categoryName }}
                                        </div>

                                        @foreach ($categoryIngredients as $ingredient)
                                            <label class="edit-ingredient-option">

                                                <input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}"
                                                    @checked(in_array((int) $ingredient->id, $selectedIngredients))>

                                                <span>
                                                    {{ $ingredient->name }}
                                                </span>

                                            </label>
                                        @endforeach

                                    @empty

                                        <p class="edit-ingredient-empty">
                                            No ingredients available.
                                        </p>
                                    @endforelse

                                </div>

                            </details>


                            @error('ingredients')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                            @error('ingredients.*')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- DESCRIPTION --}}
                        <div class="mt-4">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea rows="6" name="description" class="form-control">{{ old('description', $product->description) }}</textarea>

                            @error('description')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                    </div>

                </div>


                <hr class="my-4">


                {{-- UPDATE BUTTON --}}
                <div class="d-flex justify-content-end">

                    <button type="submit" class="btn order-btn">

                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Update Product

                    </button>

                </div>

            </form>

        </div>


        {{-- DANGER ZONE --}}
        <div class="danger-card">

            <div>

                <h5>
                    Danger Zone
                </h5>

                <p>
                    Permanently delete this product.
                    This action cannot be undone.
                </p>

            </div>


            <button type="button" class="btn btn-danger btn-delete" data-id="{{ $product->id }}">

                <i class="fa-solid fa-trash me-2"></i>
                Delete Product

            </button>

        </div>

    </div>

@endsection


@section('script')
    <script>
        $(document).ready(function() {

            // =========================================
            // PRODUCT IMAGE PREVIEW
            // =========================================

            $('#productImageInput').on('change', function() {

                const file = this.files[0];

                if (!file) {
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {

                    $('#previewImage').attr(
                        'src',
                        e.target.result
                    );

                };

                reader.readAsDataURL(file);

            });

            $(document).on(
                'click',
                '.edit-product-page .btn-delete',
                function() {

                    const productId = $(this).data('id');

                    Swal.fire({

                        title: 'Are you Certain?',

                        text: "You won't be able to revert the deletion!",

                        icon: 'warning',

                        showCancelButton: true,

                        confirmButtonColor: '#3085d6',

                        cancelButtonColor: '#d33',

                        confirmButtonText: 'Yes, Delete Product'

                    }).then((result) => {

                        if (!result.isConfirmed) {
                            return;
                        }

                        $.ajax({

                            type: 'DELETE',

                            url: '/admin/product/delete/' + productId,

                            headers: {

                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                            },

                            success: function(res) {

                                Swal.fire({

                                    icon: 'success',

                                    title: 'Deleted',

                                    text: res.message,

                                    timer: 1000,

                                    showConfirmButton: false

                                }).then(() => {

                                    window.location.href =
                                        "{{ route('admin#productList') }}";

                                });

                            },

                            error: function() {

                                Swal.fire({

                                    icon: 'error',

                                    title: 'Failed',

                                    text: 'Unable to delete product.'

                                });

                            }

                        });

                    });

                }
            );


            const selectedIngredientIds = new Set(
                @json($selectedIngredients).map(String)
            );

            $(document).on(
                'change',
                '#editIngredientList input[name="ingredients[]"]',
                function() {

                    const ingredientId = String($(this).val());

                    if ($(this).is(':checked')) {

                        selectedIngredientIds.add(ingredientId);

                    } else {

                        selectedIngredientIds.delete(ingredientId);

                    }

                }
            );

            $(document).on('change', '#categoryId', function() {

                const categoryId = $(this).val();

                const ingredientList = $('#editIngredientList');

                ingredientList.html(`
            <p class="edit-ingredient-loading">
                Loading ingredients...
            </p>
        `);


                if (!categoryId) {

                    ingredientList.html(`
                <p class="edit-ingredient-empty">
                    Please select a category first.
                </p>
            `);

                    return;
                }


                $.ajax({

                    type: 'GET',

                    url: "{{ route('admin#getIngredients') }}",

                    data: {
                        categoryId: categoryId
                    },

                    dataType: 'json',

                    success: function(res) {

                        ingredientList.empty();

                        if (
                            res.ingredients &&
                            res.ingredients.length > 0
                        ) {

                            $.each(
                                res.ingredients,
                                function(index, ingredient) {

                                    const ingredientId =
                                        String(ingredient.id);

                                    const option = $('<label>', {
                                        class: 'edit-ingredient-option'
                                    });

                                    const checkbox = $('<input>', {

                                        type: 'checkbox',

                                        name: 'ingredients[]',

                                        value: ingredient.id

                                    });

                                    if (
                                        selectedIngredientIds.has(
                                            ingredientId
                                        )
                                    ) {

                                        checkbox.prop(
                                            'checked',
                                            true
                                        );

                                    }


                                    const name = $('<span>').text(
                                        ingredient.name
                                    );

                                    option.append(
                                        checkbox,
                                        name
                                    );

                                    ingredientList.append(option);

                                }
                            );

                        } else {

                            ingredientList.html(`
                        <p class="edit-ingredient-empty">
                            No ingredients available for this category.
                        </p>
                    `);

                        }

                    },

                    error: function(xhr) {

                        console.error(
                            'Ingredient AJAX error:',
                            xhr.responseText
                        );

                        ingredientList.html(`
                    <p class="edit-ingredient-error">
                        Unable to load ingredients.
                    </p>
                `);

                    }

                });

            });

        });
    </script>
@endsection
