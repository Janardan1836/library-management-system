@extends('layouts.admin')

@section('title', 'Edit Book')
@section('page-title', 'Edit Book')
@section('page-subtitle', 'Update the book details below')

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow p-8">

        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Book Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       required>
            </div>

            {{-- Author + Category --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Author</label>
                    <select name="author_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none bg-white">
                        <option value="">— Select Author —</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}"
                                {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none bg-white">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- ISBN + Publisher --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            {{-- Published Year + Quantity --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Published Year</label>
                    <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           min="1000" max="{{ date('Y') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" value="{{ old('quantity', $book->quantity) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           min="0" required>
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none resize-none">{{ old('description', $book->description) }}</textarea>
            </div>

            {{-- Cover Image --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cover Image</label>
                @if($book->cover_image)
                <div class="flex items-center gap-4 mb-3">
                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                         alt="{{ $book->title }}"
                         class="w-20 h-28 object-cover rounded-lg shadow">
                    <p class="text-sm text-gray-500">Current cover. Upload a new image to replace it.</p>
                </div>
                @endif
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP — max 2 MB.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Update Book
                </button>
                <a href="{{ route('books.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
