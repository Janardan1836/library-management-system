@extends('layouts.admin')

@section('title', 'Add Book')
@section('page-title', 'Add New Book')
@section('page-subtitle', 'Fill in the details below to add a book to the catalogue')

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow p-8">

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Book Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="e.g. The Great Gatsby" required>
            </div>

            {{-- Author + Category --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Author</label>
                    <select name="author_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none bg-white">
                        <option value="">— Select Author —</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('authors.create') }}" class="text-blue-600 text-xs mt-1 inline-block hover:underline">
                        <i class="fas fa-plus"></i> Add new author
                    </a>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none bg-white">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('categories.create') }}" class="text-blue-600 text-xs mt-1 inline-block hover:underline">
                        <i class="fas fa-plus"></i> Add new category
                    </a>
                </div>
            </div>

            {{-- ISBN + Publisher --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           placeholder="e.g. 978-3-16-148410-0">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           placeholder="e.g. Penguin Books">
                </div>
            </div>

            {{-- Published Year + Quantity --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Published Year</label>
                    <input type="number" name="published_year" value="{{ old('published_year') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           placeholder="e.g. 2020" min="1000" max="{{ date('Y') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                           placeholder="e.g. 5" min="1" required>
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none resize-none"
                          placeholder="A short synopsis of the book...">{{ old('description') }}</textarea>
            </div>

            {{-- Cover Image --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Cover Image</label>
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP — max 2 MB. Leave blank for no cover image.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Save Book
                </button>
                <a href="{{ route('books.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
