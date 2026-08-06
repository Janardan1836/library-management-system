@extends('layouts.admin')

@section('title', 'Book Requests & Direct Issue')
@section('page-title', 'Book Requests')
@section('page-subtitle', 'Approve pending requests or directly issue a book to a member')

@section('content')

{{-- ── Direct Issue Form ── --}}
<div class="bg-white rounded-2xl shadow mb-8">
    <div class="bg-indigo-600 px-6 py-5 rounded-t-2xl">
        <h2 class="text-xl font-bold text-white"><i class="fas fa-book-open mr-2"></i>Direct Issue Book</h2>
        <p class="text-indigo-200 text-sm mt-1">Issue a book directly to a member without a prior request</p>
    </div>

    <form action="{{ route('issue.store') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Book --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-book mr-1 text-indigo-500"></i>Book
                </label>
                <select name="book_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                    <option value="">— Select Book —</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}"
                            {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }}
                            @if($book->quantity <= 0)
                                (Out of Stock)
                            @else
                                ({{ $book->quantity }} left)
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Member --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-user mr-1 text-indigo-500"></i>Member
                </label>
                <select name="user_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                    <option value="">— Select Member —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} &mdash; {{ $user->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Issue Date --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-calendar mr-1 text-indigo-500"></i>Issue Date
                </label>
                <input type="date" name="issue_date" required
                       value="{{ old('issue_date', date('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            {{-- Due Date --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-calendar-xmark mr-1 text-indigo-500"></i>Due Date
                </label>
                <input type="date" name="due_date" required
                       value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

        </div>

        <div class="mt-5 flex justify-end">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition">
                <i class="fas fa-circle-check mr-2"></i>Issue Book Now
            </button>
        </div>

    </form>
</div>

{{-- ── Pending Requests ── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <div class="bg-blue-600 px-6 py-5">
        <h2 class="text-xl font-bold text-white"><i class="fas fa-inbox mr-2"></i>Pending Requests</h2>
        <p class="text-blue-200 text-sm mt-1">Book requests submitted by library members</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-gray-600 font-semibold">User</th>
                    <th class="px-6 py-4 text-left text-gray-600 font-semibold">Book</th>
                    <th class="px-6 py-4 text-left text-gray-600 font-semibold">Issue Date</th>
                    <th class="px-6 py-4 text-left text-gray-600 font-semibold">Due Date</th>
                    <th class="px-6 py-4 text-center text-gray-600 font-semibold">Status</th>
                    <th class="px-6 py-4 text-center text-gray-600 font-semibold">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($requests as $req)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-semibold text-gray-800">{{ $req->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $req->user->email }}</p>
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">
                    <i class="fas fa-book mr-1 text-blue-500"></i>{{ $req->book->title }}
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $req->issue_date }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $req->due_date }}</td>
                <td class="px-6 py-4 text-center">
                    @if($req->status == 'Pending')
                        <span class="bg-yellow-100 text-yellow-700 px-4 py-1.5 rounded-full text-sm font-semibold">
                            <i class="fas fa-hourglass-half mr-1"></i>Pending
                        </span>
                    @elseif($req->status == 'Approved')
                        <span class="bg-green-100 text-green-700 px-4 py-1.5 rounded-full text-sm font-semibold">
                            <i class="fas fa-circle-check mr-1"></i>Approved
                        </span>
                    @else
                        <span class="bg-gray-100 text-gray-600 px-4 py-1.5 rounded-full text-sm">{{ $req->status }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if($req->status == 'Pending')
                        <form action="{{ route('approve.request', $req->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm transition">
                                <i class="fas fa-check mr-1"></i>Approve
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-sm">Completed</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-12 text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2 block"></i>
                    No pending requests.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $requests->links() }}
        </div>
    @endif
</div>

@endsection
