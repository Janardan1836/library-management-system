<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800"><i class="fas fa-book mr-2 text-blue-600"></i>Available Books</h2>
            <p class="text-gray-500 mt-1">{{ $books->total() }} book(s) available &mdash; Browse and request from the library</p>
        </div>
        <a href="{{ route('user.dashboard') }}"
           class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg transition">
            <i class="fas fa-arrow-left mr-1"></i>Dashboard
        </a>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4"><i class="fas fa-circle-check mr-1"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4"><i class="fas fa-circle-exclamation mr-1"></i>{{ session('error') }}</div>
    @endif

    {{-- Advanced Search --}}
    <form method="GET" action="{{ route('user.books') }}"
          class="bg-white rounded-2xl shadow p-4 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">
                    <i class="fas fa-search mr-1"></i>Title
                </label>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Search by title..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">
                    <i class="fas fa-pen-nib mr-1"></i>Author
                </label>
                <select name="author_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">All Authors</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">
                    <i class="fas fa-tag mr-1"></i>Category
                </label>
                <select name="category_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-search mr-1"></i>Search
                </button>
                @if(request()->hasAny(['q','author_id','category_id']))
                    <a href="{{ route('user.books') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg text-sm transition">
                        <i class="fas fa-xmark"></i>
                    </a>
                @endif
            </div>

        </div>
    </form>

    {{-- Book Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

    @forelse($books as $book)

        @php
            $requestStatus = \App\Models\UserBook::where('book_id', $book->id)
                ->where('user_id', Auth::id())
                ->orderBy('id', 'desc')
                ->first();
        @endphp

        <div class="bg-white rounded-2xl shadow hover:shadow-xl transition flex flex-col overflow-hidden">

            {{-- Cover --}}
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}"
                     alt="{{ $book->title }}"
                     class="w-full h-52 object-cover">
            @else
                <div class="w-full h-52 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center text-5xl text-indigo-300">
                    <i class="fas fa-book"></i>
                </div>
            @endif

            {{-- Info --}}
            <div class="p-5 flex flex-col flex-1">
                <h3 class="font-bold text-gray-800 text-lg leading-snug">{{ $book->title }}</h3>

                <p class="text-sm text-blue-600 font-medium mt-1">
                    <i class="fas fa-pen-nib mr-1"></i>{{ $book->author->name ?? 'Unknown Author' }}
                </p>

                @if($book->category)
                    <span class="inline-block mt-1 text-xs bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full font-medium">
                        <i class="fas fa-tag mr-1"></i>{{ $book->category->name }}
                    </span>
                @endif

                @if($book->description)
                    <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $book->description }}</p>
                @endif

                <div class="mt-3 text-xs text-gray-400 space-y-0.5">
                    @if($book->publisher)
                        <p><i class="fas fa-building mr-1"></i>{{ $book->publisher }}{{ $book->published_year ? ' · ' . $book->published_year : '' }}</p>
                    @endif
                    @if($book->isbn)
                        <p><i class="fas fa-barcode mr-1"></i>ISBN: {{ $book->isbn }}</p>
                    @endif
                </div>

                <div class="mt-auto pt-4">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-gray-500">Available: <strong class="text-gray-800">{{ $book->quantity }}</strong></span>
                        @if($book->quantity > 0)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">In Stock</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Out of Stock</span>
                        @endif
                    </div>

                    @if($book->quantity <= 0)
                        <button disabled
                                class="w-full bg-gray-300 text-gray-500 py-2 rounded-xl text-sm cursor-not-allowed">
                            Out of Stock
                        </button>
                    @elseif($requestStatus && $requestStatus->status == 'Pending')
                        <button disabled
                                class="w-full bg-yellow-100 text-yellow-700 py-2 rounded-xl text-sm cursor-not-allowed font-semibold">
                            <i class="fas fa-hourglass-half mr-1"></i>Request Pending
                        </button>
                    @elseif($requestStatus && $requestStatus->status == 'Approved')
                        <button disabled
                                class="w-full bg-green-100 text-green-700 py-2 rounded-xl text-sm cursor-not-allowed font-semibold">
                            <i class="fas fa-circle-check mr-1"></i>Already Issued
                        </button>
                    @else
                        <a href="{{ route('issue.form', $book->id) }}"
                           class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-sm font-semibold transition">
                            <i class="fas fa-book-open mr-1"></i>Request Book
                        </a>
                    @endif
                </div>
            </div>

        </div>

    @empty
        <div class="col-span-full text-center py-16 text-gray-400">
            <p class="text-5xl mb-3 text-gray-300"><i class="fas fa-book-open"></i></p>
            @if(request()->hasAny(['q','author_id','category_id']))
                <p class="text-lg">No books match your search.</p>
                <a href="{{ route('user.books') }}" class="text-blue-600 underline text-sm mt-1 inline-block">Clear filters</a>
            @else
                <p class="text-lg">No books are currently available.</p>
            @endif
        </div>
    @endforelse

    </div>

    {{-- Pagination --}}
    @if($books->hasPages())
        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @endif

</div>

</body>
</html>
