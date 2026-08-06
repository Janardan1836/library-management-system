@extends('layouts.admin')

@section('title', 'Books')
@section('page-title', 'Books')
@section('page-subtitle', 'Manage the book catalogue')

@section('content')

<div class="flex justify-between items-center mb-4">
    <p class="text-gray-500">{{ $books->total() }} book(s) in the system</p>
    <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-1"></i> Add Book
    </a>
</div>

{{-- Advanced Search --}}
<form method="GET" action="{{ route('books.index') }}" class="bg-white rounded-2xl shadow p-4 mb-6">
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
                <a href="{{ route('books.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg text-sm transition">
                    <i class="fas fa-xmark"></i>
                </a>
            @endif
        </div>

    </div>
</form>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-4 text-left text-gray-600 font-semibold w-20">Cover</th>
                <th class="px-4 py-4 text-left text-gray-600 font-semibold">Title</th>
                <th class="px-4 py-4 text-left text-gray-600 font-semibold">Author</th>
                <th class="px-4 py-4 text-left text-gray-600 font-semibold">Category</th>
                <th class="px-4 py-4 text-left text-gray-600 font-semibold">ISBN</th>
                <th class="px-4 py-4 text-center text-gray-600 font-semibold">Qty</th>
                <th class="px-4 py-4 text-center text-gray-600 font-semibold">Status</th>
                <th class="px-4 py-4 text-center text-gray-600 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($books as $book)
        <tr class="border-t hover:bg-gray-50 transition">

            <td class="px-4 py-3">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                         alt="{{ $book->title }}"
                         class="w-12 h-16 object-cover rounded shadow">
                @else
                    <div class="w-12 h-16 bg-gray-100 rounded flex items-center justify-center text-xl text-gray-400 shadow"><i class="fas fa-book"></i></div>
                @endif
            </td>

            <td class="px-4 py-3">
                <p class="font-semibold text-gray-800">{{ $book->title }}</p>
                @if($book->publisher)
                    <p class="text-xs text-gray-400">{{ $book->publisher }} {{ $book->published_year ? '(' . $book->published_year . ')' : '' }}</p>
                @endif
            </td>

            <td class="px-4 py-3 text-gray-600">{{ $book->author->name ?? '—' }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $book->category->name ?? '—' }}</td>
            <td class="px-4 py-3 text-gray-500 text-sm">{{ $book->isbn ?? '—' }}</td>

            <td class="px-4 py-3 text-center font-semibold text-gray-800">{{ $book->quantity }}</td>

            <td class="px-4 py-3 text-center">
                @if($book->quantity > 0)
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Available</span>
                @else
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Out of Stock</span>
                @endif
            </td>

            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('books.edit', $book->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        Edit
                    </a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Delete this book?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                            Delete
                        </button>
                    </form>
                </div>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center py-12 text-gray-400">
                <p class="text-5xl mb-3 text-gray-300"><i class="fas fa-book-open"></i></p>
                @if(request()->hasAny(['q','author_id','category_id']))
                    <p>No books match your search. <a href="{{ route('books.index') }}" class="text-blue-600 underline">Clear filters</a></p>
                @else
                    <p>No books found. <a href="{{ route('books.create') }}" class="text-blue-600 underline">Add the first one.</a></p>
                @endif
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($books->hasPages())
    <div class="mt-5">
        {{ $books->links() }}
    </div>
@endif

@endsection
