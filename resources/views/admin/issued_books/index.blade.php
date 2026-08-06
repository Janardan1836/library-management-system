@extends('layouts.admin')

@section('title', 'Issued Books')
@section('page-title', 'Issued Books')
@section('page-subtitle', 'Books currently issued to members')

@section('content')

<div class="flex justify-end mb-6">
    <a href="{{ route('issue.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm transition">
        <i class="fas fa-inbox mr-1"></i> View Requests
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-4 text-left text-gray-600 font-semibold">#</th>
                    <th class="px-4 py-4 text-left text-gray-600 font-semibold">Book</th>
                    <th class="px-4 py-4 text-left text-gray-600 font-semibold">Member</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Issue Date</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Due Date</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Status</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Fine</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($issuedBooks as $record)
                @php
                    $today   = \Carbon\Carbon::today();
                    $dueDate = \Carbon\Carbon::parse($record->due_date);
                    $daysLate = ($today->gt($dueDate)) ? $today->diffInDays($dueDate) : 0;
                    $fine = $daysLate * 10;
                @endphp
                <tr class="border-t hover:bg-gray-50 transition {{ $daysLate > 0 ? 'bg-red-50' : '' }}">
                    <td class="px-4 py-3 text-gray-400 text-sm">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $record->book->title ?? 'N/A' }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $record->user->name ?? 'N/A' }}</p>
                    </td>
                    <td class="px-4 py-3 text-center text-gray-600 text-sm">{{ $record->issue_date }}</td>
                    <td class="px-4 py-3 text-center text-sm {{ $daysLate > 0 ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                        {{ $record->due_date }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm"><i class="fas fa-book-open mr-1"></i>Issued</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($fine > 0)
                            <span class="text-red-600 font-bold text-sm">Rs. {{ $fine }}</span>
                        @else
                            <span class="text-green-600 text-sm">No Fine</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('return.book', $record->id) }}"
                           onclick="return confirm('Mark this book as returned?')"
                           class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                            Return
                        </a>
                    </td>
                </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-12 text-gray-400">No books currently issued.</td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($issuedBooks->hasPages())
    <div class="mt-5">
        {{ $issuedBooks->links() }}
    </div>
@endif

@endsection
