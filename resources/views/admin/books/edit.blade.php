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

    <form action="/books/update/{{ $book->id }}" method="POST">

        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Book Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ $book->title }}"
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
                value="{{ $book->author }}"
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
                value="{{ $book->category }}"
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
                value="{{ $book->quantity }}"
                class="w-full border rounded p-3"
                required>
        </div>

        <button
            type="submit"
            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">

            Update Book

        </button>

        <a href="/books"
           class="ml-4 text-gray-700">
            Cancel
        </a>

    </form>

</div>

</body>
</html>