<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

    <h2 class="text-3xl font-bold mb-6 text-center">
        Edit Book
    </h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Book Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $book->title) }}"
                class="w-full border rounded p-3"
                required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Author
            </label>

            <input
                type="text"
                name="author"
                value="{{ old('author', $book->author) }}"
                class="w-full border rounded p-3"
                required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Category
            </label>

            <input
                type="text"
                name="category"
                value="{{ old('category', $book->category) }}"
                class="w-full border rounded p-3"
                required>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">
                Quantity
            </label>

            <input
                type="number"
                name="quantity"
                value="{{ old('quantity', $book->quantity) }}"
                class="w-full border rounded p-3"
                required>
        </div>

        <button
            type="submit"
            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
            Update Book
        </button>

        <a href="{{ route('books.index') }}"
           class="ml-4 text-gray-700 hover:text-black">
            Cancel
        </a>

    </form>

</div>

</body>
</html>