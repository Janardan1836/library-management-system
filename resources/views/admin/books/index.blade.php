<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold">Books List</h2>

        <a href="/books/create"
           class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
            + Add Book
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Title</th>
                <th class="p-3">Author</th>
                <th class="p-3">Category</th>
                <th class="p-3">Quantity</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>

        <tbody>

        @foreach($books as $book)

        <tr class="border-t text-center">
            <td class="p-3">{{ $book->id }}</td>
            <td class="p-3">{{ $book->title }}</td>
            <td class="p-3">{{ $book->author }}</td>
            <td class="p-3">{{ $book->category }}</td>
            <td class="p-3">{{ $book->quantity }}</td>

            <td class="p-3">

                <a href="/books/edit/{{ $book->id }}"
                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                    Edit
                </a>

                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        onclick="return confirm('Delete this book?')"
        class="bg-red-600 text-white px-3 py-1 rounded ml-2">
        Delete
    </button>
</form>

            </td>
        </tr>

        @endforeach

        </tbody>
    </table>

    <div class="mt-6">
        <a href="/dashboard"
           class="bg-gray-700 text-white px-5 py-2 rounded">
            ← Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>