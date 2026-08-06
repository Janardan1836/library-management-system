@extends('layouts.admin')

@section('title', 'Authors')
@section('page-title', 'Authors')
@section('page-subtitle', 'Manage the author directory')

@section('content')

<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500">{{ $authors->total() }} author(s) in the system</p>
    <a href="{{ route('authors.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
        <i class="fas fa-plus mr-1"></i> Add Author
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
@forelse($authors as $author)
<div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

    {{-- Photo --}}
    @if($author->cover_image)
        <img src="{{ asset('storage/' . $author->cover_image) }}"
             alt="{{ $author->name }}"
             class="w-full h-48 object-cover">
    @else
        <div class="w-full h-48 bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-5xl text-slate-400">
            <i class="fas fa-user-pen"></i>
        </div>
    @endif

    <div class="p-5">
        <h3 class="text-lg font-bold text-gray-800">{{ $author->name }}</h3>
        <p class="text-sm text-blue-600 font-medium mt-0.5">{{ $author->books_count }} book(s)</p>

        @if($author->description)
            <p class="text-sm text-gray-500 mt-2 line-clamp-3">{{ $author->description }}</p>
        @endif

        <div class="flex gap-2 mt-4">
            <a href="{{ route('authors.edit', $author->id) }}"
               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg text-sm transition">
                Edit
            </a>
            <form action="{{ route('authors.destroy', $author->id) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Delete this author? Their books will remain but lose the author link.')"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm transition">
                    Delete
                </button>
            </form>
        </div>
    </div>

</div>
@empty
<div class="col-span-full text-center py-16 text-gray-400">
    <p class="text-5xl mb-3 text-gray-300"><i class="fas fa-user-pen"></i></p>
    <p>No authors yet. <a href="{{ route('authors.create') }}" class="text-blue-600 underline">Add the first one.</a></p>
</div>
@endforelse
</div>

@if($authors->hasPages())
    <div class="mt-5">
        {{ $authors->links() }}
    </div>
@endif

@endsection
