<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Library Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-400 to-indigo-700 flex items-center justify-center">

    <!-- Background Blur -->
    <div class="absolute w-96 h-96 bg-blue-500 opacity-20 rounded-full blur-3xl top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-500 opacity-20 rounded-full blur-3xl bottom-10 right-10"></div>

    <div class="relative z-10 w-full max-w-md px-6">

        <!-- Card -->
        <div class="backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8">

            <!-- Logo -->
            <div class="text-center">

                <div class="w-20 h-20 mx-auto bg-blue-600 rounded-full flex items-center justify-center text-3xl text-white shadow-lg">
                    <i class="fas fa-book-open"></i>
                </div>

                <h2 class="text-3xl font-bold text-white mt-5">
                    Admin Login
                </h2>

                <p class="text-blue-100 mt-2">
                    Library Management System
                </p>

            </div>

            <!-- Error -->
            @if(session('error'))
            <div class="mt-6 bg-red-500/20 border border-red-400 text-red-100 rounded-lg px-4 py-3">
                {{ session('error') }}
            </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label class="block text-white mb-2 font-medium">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter admin email"
                        class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                </div>

                <div>
                    <label class="block text-white mb-2 font-medium">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-3 rounded-xl font-semibold text-lg shadow-lg hover:from-blue-700 hover:to-indigo-800 transition duration-300">
                    <i class="fas fa-lock mr-2"></i>Login
                </button>

            </form>

            <!-- Footer -->
            <!-- <div class="mt-8 text-center">

                <a href="{{ route('home') }}"
                   class="text-blue-200 hover:text-white transition">
                    ← Back to User Login
                </a>

            </div> -->

        </div>

        <p class="text-center text-gray-300 mt-6 text-sm">
            © {{ date('Y') }} Library Management System
        </p>

    </div>
    

</body>
</html>