<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issued Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="p-4 sm:p-6">

    <div class="max-w-7xl mx-auto bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Issued Books
            </h1>

            <a href="{{ route('issue.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Issue Book
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">

            <table class="w-full border border-gray-300">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-3">SN</th>
                        <th class="border p-3">Book</th>
                        <th class="border p-3">User</th>
                        <th class="border p-3">Issue Date</th>
                        <th class="border p-3">Due Date</th>
                        <th class="border p-3">Status</th>
                        <th class="border p-3">Fine</th>
                        <!-- <th class="border p-3">Action</th> -->
                    </tr>
                </thead>

                <tbody>

                @forelse($issuedBooks as $book)

                    @php
                        $today = \Carbon\Carbon::today();
                        $dueDate = \Carbon\Carbon::parse($book->due_date);

                        if($book->status == 'Returned'){
                            $fine = 0;
                        }else{
                            $daysLate = $today->gt($dueDate)
                                ? $today->diffInDays($dueDate)
                                : 0;

                            $fine = $daysLate * 10; // Rs.10 per day
                        }
                    @endphp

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

                        <td class="border p-3 text-center">
                            {{ $book->issue_date }}
                        </td>

                        <td class="border p-3 text-center">
                            {{ $book->due_date }}
                        </td>

                        <td class="border p-3 text-center">

                            @if($book->status == 'Returned')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    Returned
                                </span>

                            @else

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                    Issued
                                </span>

                            @endif

                        </td>

                        <td class="border p-3 text-center">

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

                        <!-- <td class="border p-3 text-center">

                            @if($book->status != 'Returned')

                                <a href="{{ route('return.book',$book->id) }}"
                                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                                    Return
                                </a>

                            @else

                                <span class="text-gray-500 font-medium">
                                    Completed
                                </span>

                            @endif

                        </td> -->

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center p-5 text-gray-500">
                            No issued books found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-6">
            <a href="/dashboard"
               class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg">
                ← Back to Dashboard
            </a>
        </div>

    </div>

</div>

</body>
</html>