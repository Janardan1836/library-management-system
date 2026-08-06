@extends('layouts.admin')

@section('title', 'Edit Author')
@section('page-title', 'Edit Author')
@section('page-subtitle', 'Update the author details')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow p-8">
        <form action="{{ route('authors.update', $author->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Author Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $author->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       required>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">About the Author</label>
                <textarea name="description" rows="5"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none resize-none">{{ old('description', $author->description) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Describe their genre, writing style, and notable works.</p>
            </div>

            {{-- Photo --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Author Photo</label>
                @if($author->cover_image)
                <div class="flex items-center gap-4 mb-3">
                    <img src="{{ asset('storage/' . $author->cover_image) }}"
                         alt="{{ $author->name }}"
                         id="img-preview"
                         class="w-32 h-40 object-cover rounded-xl shadow">
                    <p class="text-sm text-gray-500">Current photo. Upload a new image to replace it.</p>
                </div>
                @else
                <div id="preview-wrap" class="hidden mb-3">
                    <img id="img-preview" src="" alt="Preview"
                         class="w-32 h-40 object-cover rounded-xl shadow">
                </div>
                @endif
                <input type="file" name="cover_image" id="cover_image" accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP — max 2 MB. Leave blank to keep current.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Update Author
                </button>
                <a href="{{ route('authors.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('cover_image').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('img-preview');
            if (preview) {
                preview.src = e.target.result;
            }
            const wrap = document.getElementById('preview-wrap');
            if (wrap) wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush

@endsection
