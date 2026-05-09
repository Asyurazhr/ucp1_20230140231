<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Edit Product
        </h1>

        <form action="{{ route('product.update', $product->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <!-- Product Name -->
            <div class="mb-5">

                <label class="block mb-2 text-gray-700">
                    Nama Product
                </label>

                <input type="text"
                    name="name"
                    value="{{ $product->name }}"
                    class="w-full border border-gray-300 rounded-lg p-3">

            </div>

            <!-- Category -->
            <div class="mb-5">

                <label class="block mb-2 text-gray-700">
                    Kategori
                </label>

                <select name="category_id"
                    class="w-full border border-gray-300 rounded-lg p-3">

                    @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <!-- Qty -->
            <div class="mb-5">

                <label class="block mb-2 text-gray-700">
                    Qty
                </label>

                <input type="number"
                    name="qty"
                    value="{{ $product->qty }}"
                    class="w-full border border-gray-300 rounded-lg p-3">

            </div>

            <!-- Price -->
            <div class="mb-5">

                <label class="block mb-2 text-gray-700">
                    Price
                </label>

                <input type="number"
                    name="price"
                    value="{{ $product->price }}"
                    class="w-full border border-gray-300 rounded-lg p-3">

            </div>

            <div class="flex gap-3">

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                    Update

                </button>

                <a href="/product"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</body>
</html>