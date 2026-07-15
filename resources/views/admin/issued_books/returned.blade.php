<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returned Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="p-4 sm:p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Returned Books
        </h1>

        <div class="overflow-x-auto">

            <table class="w-full border">

                <thead class="bg-gray-200">

                    <tr>
                      <th class="border p-3">SN</th>
<th class="border p-3">Book</th>
<th class="border p-3">User</th>
<th class="border p-3">Issue Date</th>
<th class="border p-3">Due Date</th>
<th class="border p-3">Return Date</th>
<th class="border p-3">Status</th>
                    </tr>

                </thead>


                <tbody>

                @forelse($returnedBooks as $book)

                    <tr class="hover:bg-gray-50">

                        <td class="border p-3 text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="border p-3">
                            {{ $book->book->title ?? 'N/A' }}
                        </td>

                        <td class="border p-3">
                            {{ $book->user->name ?? 'N/A' }}
                        </td>

                        <td class="border p-3">
                            {{ $book->issue_date }}
                        </td>

                        <td class="border p-3">
                            {{ $book->due_date }}
                        </td>
<td class="border p-3">
                            {{ $book->return_date }}
                        </td>
                        <td class="border p-3">

    <span class="bg-green-100 text-green-700 px-3 py-1 rounded">
        {{ $book->status }}
    </span>

</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center p-5 text-gray-500">
                            No returned books found
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
<div class="mt-6">
        <a href="/dashboard"
           class="bg-gray-700 text-white px-5 py-2 rounded">
            ← Back to Dashboard
        </a>
    </div>
    </div>

</div>

</body>
</html>