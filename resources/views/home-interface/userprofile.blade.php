<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10">

    <div class="bg-white shadow-lg rounded-lg p-8">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-blue-700">
                <i class="fas fa-user mr-2"></i>My Profile
            </h2>

            <a href="{{ route('user.dashboard') }}"
               class="bg-gray-700 text-white px-5 py-2 rounded hover:bg-gray-800">
                <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
            </a>
        </div>

        <div class="flex items-center space-x-6 mb-8">

            <div class="w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

            <div>
                <h3 class="text-2xl font-bold">
                    {{ Auth::user()->name }}
                </h3>

                <p class="text-gray-500">
                    {{ Auth::user()->email }}
                </p>
            </div>

        </div>

        <table class="w-full border border-gray-300">

            <tr class="border-b">
                <th class="bg-gray-100 p-4 text-left w-1/3">User ID</th>
                <td class="p-4">{{ Auth::user()->id }}</td>
            </tr>

            <tr class="border-b">
                <th class="bg-gray-100 p-4 text-left">Full Name</th>
                <td class="p-4">{{ Auth::user()->name }}</td>
            </tr>

            <tr class="border-b">
                <th class="bg-gray-100 p-4 text-left">Email</th>
                <td class="p-4">{{ Auth::user()->email }}</td>
            </tr>

            <tr class="border-b">
                <th class="bg-gray-100 p-4 text-left">Address</th>
                <td class="p-4">{{ Auth::user()->address }}</td>
            </tr>

            <tr>
                <th class="bg-gray-100 p-4 text-left">Member Since</th>
                <td class="p-4">{{ Auth::user()->created_at->format('d M Y') }}</td>
            </tr>

        </table>

        <div class="mt-8">
            <a href="{{ route('logout') }}"
               class="bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700">
                <i class="fas fa-right-from-bracket mr-1"></i>Logout
            </a>
        </div>

    </div>

</div>

</body>
</html>
