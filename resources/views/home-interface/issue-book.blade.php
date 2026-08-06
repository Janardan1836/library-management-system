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
        <h2 class="text-3xl font-bold">My Issued Books</h2>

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

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded-lg">

        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="p-3">Book</th>
                <th class="p-3">Author</th>
                <th class="p-3">Issue Date</th>
                <th class="p-3">Due Date</th>
                <th class="p-3">Status</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($issuedBooks as $issue)

        <tr class="border-t text-center hover:bg-gray-50">

            <td class="p-3">{{ $issue->book->title }}</td>
            <td class="p-3">{{ $issue->book->author->name ?? '—' }}</td>
            <td class="p-3">{{ $issue->issue_date }}</td>
            <td class="p-3">{{ $issue->due_date }}</td>

            <td class="p-3">
                @if($issue->status == 'Issued')
                    <span class="bg-green-600 text-white px-3 py-1 rounded">
                        Issued
                    </span>
                @elseif($issue->status == 'Cancelled')
                    <span class="bg-red-600 text-white px-3 py-1 rounded">
                        Cancelled
                    </span>
                @else
                    <span class="bg-blue-600 text-white px-3 py-1 rounded">
                        {{ $issue->status }}
                    </span>
                @endif
            </td>

            <td class="p-3">

                @if($issue->status == 'Issued')
                <form action="{{ route('cancel.issue', $issue->id) }}" method="POST">
                    @csrf

                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        Cancel
                    </button>
                </form>
                @else
                    <span class="text-gray-500">No Action</span>
                @endif

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="6" class="p-5 text-gray-500 text-center">
                No books issued yet.
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>