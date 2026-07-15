<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded shadow">

<h2 class="text-3xl font-bold mb-6">
Edit User
</h2>

<form action="/users/update/{{ $user->id }}" method="POST">

@csrf

<label>Name</label>

<input
type="text"
name="name"
value="{{ $user->name }}"
class="w-full border p-3 rounded mb-4">

<label>Email</label>

<input
type="email"
name="email"
value="{{ $user->email }}"
class="w-full border p-3 rounded mb-4">



<label>Address</label>

<input
type="text"
name="address"
value="{{ $user->address }}"
class="w-full border p-3 rounded mb-4">

<button
class="bg-green-600 text-white px-6 py-3 rounded">

Update User

</button>

<a href="/users"
class="ml-4">

Cancel

</a>

</form>

</div>

</body>
</html>