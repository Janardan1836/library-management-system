<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-2xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">

        <h2 class="text-3xl font-bold text-center text-blue-600 mb-8">
            <i class="fas fa-book-open mr-2"></i>Issue Book
        </h2>

        <form action="{{ route('issue.book') }}" method="POST">
            @csrf

            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">

            <!-- Book Name -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">
                    Book Name
                </label>

                <input
                    type="text"
                    value="{{ $book->title }}"
                    readonly
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
                >
            </div>

            <!-- User Name -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">
                    User Name
                </label>

                <input
                    type="text"
                    value="{{ Auth::user()->name }}"
                    readonly
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
                >
            </div>

            <!-- Address -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">
                    Address
                </label>

                <input
                    type="text"
                    value="{{ Auth::user()->address }}"
                    readonly
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
                >
            </div>

            <!-- Issue Date -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">
                    Issue Date
                </label>

                <input
                    type="date"
                    name="issue_date"
                    value="{{ date('Y-m-d') }}"
                    readonly
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
                >
            </div>

            <!-- Due Date -->
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    Due Date
                </label>

                <input
                    type="date"
                    name="due_date"
                    value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                    readonly
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
                >
            </div>

            <div class="mb-4 mt-8 pt-4 bg-red-100 border-l-4 border-red-600 text-red-800 p-4 rounded-lg">
                <h3 class="text-xl font-bold">
                    <i class="fas fa-triangle-exclamation mr-2"></i>WARNING
                </h3>

                <p class="mt-2">
                    If you fail to return this book on or before the due date,
                    <strong>a fine will be charged NRS 10/day for every overdue day.</strong>
                    Please return the book on time to avoid penalties and library restrictions.
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between">

                <a href="{{ url()->previous() }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">
                    <i class="fas fa-arrow-left mr-1"></i>Back
                </a>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">
                    <i class="fas fa-book-open mr-1"></i>Confirm Issue
                </button>

            </div>

        </form>

    </div>

</body>
</html>
