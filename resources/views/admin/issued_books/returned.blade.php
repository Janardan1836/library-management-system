@extends('layouts.admin')

@section('title', 'Returned Books')
@section('page-title', 'Returned Books')
@section('page-subtitle', 'Books successfully returned by members')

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
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Return Date</th>
                    <th class="px-4 py-4 text-center text-gray-600 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($returnedBooks as $record)
            <tr class="border-t hover:bg-gray-50 transition">
                <td class="px-4 py-3 text-gray-400 text-sm">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $record->book->title ?? 'N/A' }}</td>
                <td class="px-4 py-3">
                    <p class="font-medium text-gray-800">{{ $record->user->name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $record->user->email ?? '' }}</p>
                </td>
                <td class="px-4 py-3 text-center text-gray-600 text-sm">{{ $record->issue_date }}</td>
                <td class="px-4 py-3 text-center text-gray-600 text-sm">{{ $record->due_date }}</td>
                <td class="px-4 py-3 text-center text-gray-600 text-sm font-medium">{{ $record->return_date }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-circle-check mr-1"></i>Returned
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-12 text-gray-400">No returned books yet.</td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($returnedBooks->hasPages())
    <div class="mt-5">
        {{ $returnedBooks->links() }}
    </div>
@endif

@endsection
