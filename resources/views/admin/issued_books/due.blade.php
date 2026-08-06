@extends('layouts.admin')

@section('title', 'Due Books')
@section('page-title', 'Due Books')
@section('page-subtitle', 'Books that are past or approaching their due date')

@section('content')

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
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Days Overdue</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Fine</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($dueBooks as $record)
                @php
                    $today   = \Carbon\Carbon::today();
                    $dueDate = \Carbon\Carbon::parse($record->due_date);
                    $daysLate = $today->gt($dueDate) ? $today->diffInDays($dueDate) : 0;
                    $fine = $daysLate * 10;
                @endphp
                <tr class="border-t hover:bg-red-50 transition">
                    <td class="px-4 py-3 text-gray-400 text-sm">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $record->book->title ?? 'N/A' }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $record->user->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $record->user->email ?? '' }}</p>
                    </td>
                    <td class="px-4 py-3 text-center text-gray-600 text-sm">{{ $record->issue_date }}</td>
                    <td class="px-4 py-3 text-center text-red-600 font-semibold text-sm">{{ $record->due_date }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($daysLate > 0)
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $daysLate }} day(s)
                            </span>
                        @else
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">Due today</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($fine > 0)
                            <span class="text-red-600 font-bold">Rs. {{ $fine }}</span>
                        @else
                            <span class="text-orange-500 text-sm">Due today</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('return.book', $record->id) }}"
                           onclick="return confirm('Mark as returned?')"
                           class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                            Return
                        </a>
                    </td>
                </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-12 text-gray-400">
                    <p class="text-4xl mb-2 text-green-400"><i class="fas fa-circle-check"></i></p>
                    No overdue books. All clear!
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($dueBooks->hasPages())
    <div class="mt-5">
        {{ $dueBooks->links() }}
    </div>
@endif

@endsection
