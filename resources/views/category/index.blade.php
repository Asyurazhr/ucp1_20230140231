<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-8">

        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Data Category
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage your category data
                </p>
            </div>

            <a href="{{ route('category.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">

                + Tambah Category

            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-gray-200 text-gray-700">

                        <th class="p-4 text-left">No</th>

                        <th class="p-4 text-left">Nama Category</th>

                        <th class="p-4 text-left">Total Product</th>

                        <th class="p-4 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($categories as $category)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-semibold text-gray-800">
                            {{ $category->name }}
                        </td>

                        <td class="p-4">
                            {{ $category->products_count }}
                        </td>

                        <td class="p-4 flex justify-center gap-2">

                            <a href="{{ route('category.edit', $category->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg">

                                Edit

                            </a>

                            <form action="{{ route('category.destroy', $category->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center p-6 text-gray-500">

                            Data category kosong.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>