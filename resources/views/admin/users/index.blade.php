@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Users')
@section('page-subtitle', 'Manage registered library members')

@section('content')

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">#</th>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">Name</th>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">Email</th>
                <th class="px-6 py-4 text-left text-gray-600 font-semibold">Address</th>
                <th class="px-6 py-4 text-center text-gray-600 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
        <tr class="border-t hover:bg-gray-50 transition">
            <td class="px-6 py-3 text-gray-400 text-sm">{{ $loop->iteration }}</td>
            <td class="px-6 py-3 font-medium text-gray-800">{{ $user->name }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $user->email }}</td>
            <td class="px-6 py-3 text-gray-500 text-sm">{{ $user->address ?? '—' }}</td>
            <td class="px-6 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="/users/edit/{{ $user->id }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        Edit
                    </a>
                    <a href="/users/delete/{{ $user->id }}"
                       onclick="return confirm('Delete this user?')"
                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        Delete
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center py-12 text-gray-400">No registered users found.</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
    <div class="mt-5">
        {{ $users->links() }}
    </div>
@endif

@endsection
