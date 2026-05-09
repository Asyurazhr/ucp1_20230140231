<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Edit Category
        </h1>

        <form action="{{ route('category.update', $category->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block text-gray-700 mb-2">
                    Nama Category
                </label>

                <input type="text"
                    name="name"
                    value="{{ $category->name }}"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <div class="flex justify-end gap-3">

                <a href="/category"
                    class="bg-gray-300 hover:bg-gray-400 text-black px-5 py-2 rounded-lg">

                    Cancel

                </a>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                    Update

                </button>

            </div>

        </form>

    </div>

</body>
</html>