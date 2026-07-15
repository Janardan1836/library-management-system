<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

    <h2 class="text-3xl font-bold mb-6">
        Users List
    </h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded">

    <thead class="bg-gray-200">

        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Name</th>
            <th class="p-3">Email</th>
            <th class="p-3">Address</th>
            <th class="p-3">Action</th>
        </tr>

    </thead>

    <tbody>

    @foreach($users as $user)

    <tr class="border-t text-center">

        <td class="p-3">{{ $user->id }}</td>
        <td class="p-3">{{ $user->name }}</td>
        <td class="p-3">{{ $user->email }}</td>
        <td class="p-3">{{ $user->address }}</td>

        <td class="p-3">

            <a href="/users/edit/{{ $user->id }}"
               class="bg-yellow-500 text-white px-3 py-1 rounded">
                Edit
            </a>

            <a href="/users/delete/{{ $user->id }}"
               onclick="return confirm('Delete this user?')"
               class="bg-red-600 text-white px-3 py-1 rounded ml-2">
                Delete
            </a>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

    <div class="mt-6">

        <a href="/dashboard"
           class="bg-gray-700 text-white px-5 py-2 rounded">

            ← Back Dashboard

        </a>

    </div>

</div>

</body>
</html>