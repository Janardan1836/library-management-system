<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Issued Books</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-book-open mr-2 text-blue-600"></i>My Issued Books
        </h2>

        <a href="{{ route('user.dashboard') }}"
           class="bg-gray-700 text-white px-5 py-2 rounded hover:bg-gray-800">
            <i class="fas fa-arrow-left mr-1"></i>Back
        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">

       <table class="w-full">

    <thead class="bg-blue-600 text-white">
        <tr>
            <th class="p-3">Book</th>
            <th class="p-3">Author</th>
            <th class="p-3">Issue Date</th>
            <th class="p-3">Due Date</th>
            <th class="p-3">Fine</th>
            <th class="p-3">Status</th>
            <th class="p-3">Action</th>
        </tr>
    </thead>

    <tbody>

    @forelse($issuedBooks as $issue)

        @php
            $today = \Carbon\Carbon::today();
            $due = \Carbon\Carbon::parse($issue->due_date);

            $daysLate = $today->gt($due)
                ? $today->diffInDays($due)
                : 0;

            // Fine: Rs.10 per day after due date
            $fine = $daysLate * 10;
        @endphp

        <tr class="border-t text-center hover:bg-gray-50">

            <td class="p-3 font-semibold">
                {{ $issue->book->title }}
            </td>

            <td class="p-3">
                {{ $issue->book->author->name ?? '—' }}
            </td>

            <td class="p-3">
                {{ $issue->issue_date }}
            </td>

            <td class="p-3">
                {{ $issue->due_date }}
            </td>

            <td class="p-3">

                @if($fine > 0)
                    <span class="text-red-600 font-bold">
                        Rs. {{ $fine }}
                    </span>
                @else
                    <span class="text-green-600 font-semibold">
                        No Fine
                    </span>
                @endif

            </td>

            <td class="p-3">

                @if($issue->status == 'Issued')

                    <span class="bg-green-600 text-white px-3 py-1 rounded">
                        Issued
                    </span>

                @else

                    <span class="bg-gray-600 text-white px-3 py-1 rounded">
                        Returned
                    </span>

                @endif

            </td>

            <td class="p-3">

                @if($issue->status == 'Issued')

                    <a href="{{ route('user.return.book', $issue->id) }}"
                       onclick="return confirm('Are you sure you want to return this book?')"
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                        <i class="fas fa-rotate-left mr-1"></i>Return Book

                    </a>

                @else

                    <span class="bg-blue-600 text-white px-4 py-2 rounded">
                        <i class="fas fa-check mr-1"></i>Returned
                    </span>

                @endif

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="7" class="text-center p-6 text-gray-500">
                No issued books found.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>
    </div>

    @if($issuedBooks->hasPages())
        <div class="mt-5">
            {{ $issuedBooks->links() }}
        </div>
    @endif

</div>

</body>
</html>
