<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Register</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            overflow-x:hidden;
        }

        /* Animated Background */
        .animated-bg{
            background: linear-gradient(-45deg,#2563eb,#1e3a8a,#0f172a,#3b82f6);
            background-size:400% 400%;
            animation:gradient 15s ease infinite;
        }

        @keyframes gradient{
            0%{background-position:0% 50%;}
            50%{background-position:100% 50%;}
            100%{background-position:0% 50%;}
        }

        /* Floating circles */
        .blob{
            position:absolute;
            border-radius:9999px;
            filter:blur(70px);
            opacity:.45;
            animation:float 10s ease-in-out infinite;
        }

        .blob2{
            animation-delay:3s;
        }

        .blob3{
            animation-delay:6s;
        }

        @keyframes float{
            0%,100%{
                transform:translateY(0px) translateX(0px);
            }
            50%{
                transform:translateY(-35px) translateX(25px);
            }
        }

        /* Card Animation */
        .card{
            animation:show .8s ease;
        }

        @keyframes show{
            from{
                opacity:0;
                transform:translateY(40px) scale(.9);
            }
            to{
                opacity:1;
                transform:translateY(0px) scale(1);
            }
        }

        /* Input */
        .input{
            transition:.3s;
        }

        .input:focus{
            transform:scale(1.02);
            box-shadow:0 0 18px rgba(37,99,235,.35);
        }

        /* Button */
        .btn{
            transition:.35s;
        }

        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 18px 35px rgba(37,99,235,.45);
        }

        .btn:active{
            transform:scale(.97);
        }
    </style>

</head>
<body class="animated-bg min-h-screen flex items-center justify-center px-4 py-10 relative">

    <!-- Background Blobs -->
    <div class="blob bg-blue-400 w-72 h-72 top-10 left-10"></div>

    <div class="blob blob2 bg-indigo-500 w-80 h-80 bottom-10 right-10"></div>

    <div class="blob blob3 bg-sky-400 w-60 h-60 top-1/2 left-1/2"></div>


    <div class="card w-full max-w-md bg-white/20 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 p-8">

        <!-- Logo -->
        <div class="flex justify-center mb-5">

            <div class="w-20 h-20 rounded-full bg-white flex items-center justify-center shadow-xl text-3xl text-blue-600">

                <i class="fas fa-book-open"></i>

            </div>

        </div>

        <h2 class="text-3xl font-bold text-center text-white mb-2">
            Library Register
        </h2>

        <p class="text-center text-blue-100 mb-8">
            Create your library account
        </p>

        {{-- Success --}}
        @if(session('success'))

            <div class="bg-green-500 text-white rounded-lg p-3 mb-5 text-center">

                {{ session('success') }}

            </div>

        @endif

        {{-- Errors --}}
        @if($errors->any())

            <div class="bg-red-500 text-white rounded-lg p-3 mb-5">

                <ul class="list-disc ml-5">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">

            @csrf

            <!-- Name -->
            <div>

                <label class="text-white font-semibold block mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    required
                    class="input w-full rounded-xl bg-white/80 px-4 py-3 outline-none border-2 border-transparent focus:border-blue-600"
                >

            </div>

            <!-- Email -->
            <div>

                <label class="text-white font-semibold block mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter email"
                    required
                    class="input w-full rounded-xl bg-white/80 px-4 py-3 outline-none border-2 border-transparent focus:border-blue-600"
                >

            </div>

            <!-- Password -->
            <div>

                <label class="text-white font-semibold block mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                    class="input w-full rounded-xl bg-white/80 px-4 py-3 outline-none border-2 border-transparent focus:border-blue-600"
                >

            </div>

            <!-- Confirm Password -->
            <div>

                <label class="text-white font-semibold block mb-2">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm password"
                    required
                    class="input w-full rounded-xl bg-white/80 px-4 py-3 outline-none border-2 border-transparent focus:border-blue-600"
                >

            </div>

            <!-- Address -->
            <div>

                <label class="text-white font-semibold block mb-2">
                    Address
                </label>

                <textarea
                    name="address"
                    rows="3"
                    placeholder="Enter your address"
                    required
                    class="input w-full rounded-xl bg-white/80 px-4 py-3 outline-none border-2 border-transparent focus:border-blue-600 resize-none"
                ></textarea>

            </div>

            <!-- Register Button -->
            <button
                type="submit"
                class="btn w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-3 rounded-xl font-bold text-lg"
            >

                Register

            </button>

        </form>

        <!-- Login -->
        <p class="text-center mt-7 text-white">

            Already have an account?

            <a
                href="{{ route('home') }}"
                class="font-bold text-yellow-300 hover:text-yellow-400 transition"
            >
                Login
            </a>

        </p>

    </div>

</body>
</html>