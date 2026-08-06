@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')

{{-- Welcome Banner --}}
<div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl text-white p-8 shadow-xl mb-8">
    <h2 class="text-4xl font-bold">Welcome, {{ session('admin_name') }}</h2>
    <p class="mt-2 text-blue-100">Manage books, users, categories and library records from one powerful dashboard.</p>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500">Total Books</p>
                <h2 class="text-4xl font-bold text-blue-600 mt-2">{{ $totalBooks }}</h2>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl text-blue-600"><i class="fas fa-book"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500">Members</p>
                <h2 class="text-4xl font-bold text-green-600 mt-2">{{ $totalUsers }}</h2>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-2xl text-green-600"><i class="fas fa-users"></i></div>
        </div>
        <p class="text-green-600 text-sm mt-5">Active Library Users</p>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500">Issued Books</p>
                <h2 class="text-4xl font-bold text-orange-500 mt-2">{{ $totalBooksIssued }}</h2>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-2xl text-orange-500"><i class="fas fa-book-open"></i></div>
        </div>
        <p class="text-orange-500 text-sm mt-5">Currently Issued</p>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500">Available</p>
                <h2 class="text-4xl font-bold text-purple-600 mt-2">{{ $availableBooks }}</h2>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-2xl text-purple-600"><i class="fas fa-circle-check"></i></div>
        </div>
        <p class="text-purple-600 text-sm mt-5">Ready for Borrow</p>
    </div>

</div>

{{-- Secondary Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-gradient-to-r from-green-500 to-green-700 text-white rounded-2xl p-6 shadow-lg">
        <h3 class="text-lg">Books Returned</h3>
        <h2 class="text-3xl font-bold mt-1">{{ $booksReturned }}</h2>
        <p class="mt-3 text-green-100">Returned Successfully</p>
    </div>

    <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-2xl p-6 shadow-lg">
        <h3 class="text-lg">Due Soon</h3>
        <h2 class="text-3xl font-bold mt-1">{{ $booksDueSoon }}</h2>
        <p class="mt-3 text-orange-100">Need Attention</p>
    </div>

    <div class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-2xl p-6 shadow-lg">
        <h3 class="text-lg">New Registrations</h3>
        <h2 class="text-3xl font-bold mt-1">{{ $newRegistrations }}</h2>
        <p class="mt-3 text-blue-100">Registered Today</p>
    </div>

</div>

{{-- Recent Books + Quick Actions --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg">
        <div class="flex justify-between items-center p-6 border-b">
            <div>
                <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-book mr-2 text-blue-600"></i>Recent Books</h2>
                <p class="text-gray-500 text-sm">Latest books added</p>
            </div>
            <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 text-sm">
                View All
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-gray-600 font-semibold">Title</th>
                        <th class="text-left px-6 py-4 text-gray-600 font-semibold">Author</th>
                        <th class="text-left px-6 py-4 text-gray-600 font-semibold">Category</th>
                        <th class="text-left px-6 py-4 text-gray-600 font-semibold">Qty</th>
                        <th class="text-left px-6 py-4 text-gray-600 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recentBooks as $book)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-3 font-medium">{{ $book->title }}</td>
                    <td class="px-6 py-3 text-gray-600">{{ $book->author->name ?? '—' }}</td>
                    <td class="px-6 py-3 text-gray-600">{{ $book->category->name ?? '—' }}</td>
                    <td class="px-6 py-3 text-center">{{ $book->quantity }}</td>
                    <td class="px-6 py-3">
                        @if($book->quantity > 0)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Available</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Out of Stock</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-400">No books added yet.</td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-5"><i class="fas fa-bolt mr-2 text-yellow-500"></i>Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('books.create') }}"      class="block bg-blue-600   text-white text-center py-3 rounded-xl hover:bg-blue-700   transition"><i class="fas fa-plus mr-2"></i>Add New Book</a>
                <a href="{{ route('authors.create') }}"  class="block bg-teal-600   text-white text-center py-3 rounded-xl hover:bg-teal-700   transition"><i class="fas fa-pen-nib mr-2"></i>Add Author</a>
                <a href="{{ route('categories.create') }}" class="block bg-indigo-600 text-white text-center py-3 rounded-xl hover:bg-indigo-700 transition"><i class="fas fa-tag mr-2"></i>Add Category</a>
                <a href="{{ route('users.index') }}"     class="block bg-purple-600 text-white text-center py-3 rounded-xl hover:bg-purple-700 transition"><i class="fas fa-users mr-2"></i>Manage Users</a>
                <a href="{{ route('issue.create') }}"    class="block bg-orange-500 text-white text-center py-3 rounded-xl hover:bg-orange-600 transition"><i class="fas fa-book-open mr-2"></i>Book Requests</a>
            </div>
        </div>
    </div>

</div>

@endsection
