@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', 'Manage book categories')

@section('content')

<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500">{{ $categories->total() }} category/ies in the system</p>
    <a href="{{ route('categories.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
        <i class="fas fa-plus mr-1"></i> Add Category
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">#</th>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">Name</th>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">Description</th>
                <th class="px-6 py-4 text-center text-gray-600 font-semibold">Books</th>
                <th class="px-6 py-4 text-center text-gray-600 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($categories as $category)
        <tr class="border-t hover:bg-gray-50 transition">
            <td class="px-6 py-4 text-gray-400 text-sm">{{ $loop->iteration }}</td>
            <td class="px-6 py-4">
                <span class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-semibold text-sm">
                    <i class="fas fa-tag"></i> {{ $category->name }}
                </span>
            </td>
            <td class="px-6 py-4 text-gray-500 text-sm">{{ $category->description ?? '—' }}</td>
            <td class="px-6 py-4 text-center">
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $category->books_count }}
                </span>
            </td>
            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('categories.edit', $category->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        Edit
                    </a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Delete this category? Books in this category will remain but lose the category link.')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                            Delete
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center py-12 text-gray-400">
                <p class="text-4xl mb-2 text-gray-300"><i class="fas fa-tag"></i></p>
                <p>No categories yet. <a href="{{ route('categories.create') }}" class="text-blue-600 underline">Add the first one.</a></p>
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($categories->hasPages())
    <div class="mt-5">
        {{ $categories->links() }}
    </div>
@endif

@endsection
