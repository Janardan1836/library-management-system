<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen p-4 sm:p-6">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Issue Book
        </h1>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('issue.store') }}" method="POST">

            @csrf

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Select Book
                </label>

                <select name="book_id"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300"
                    required>

                    <option value="">
                        Choose Book
                    </option>

                    @foreach($books as $book)

                    <option value="{{ $book->id }}">
                        {{ $book->title }}
                    </option>

                    @endforeach

                </select>

            </div>


            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Select User
                </label>

                <select name="user_id"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300"
                    required>

                    <option value="">
                        Choose User
                    </option>

                    @foreach($users as $user)

                    <option value="{{ $user->id }}">
                        {{ $user->name }}
                    </option>

                    @endforeach

                </select>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>

                    <label class="block font-semibold mb-2">
                        Issue Date
                    </label>

                    <input type="date"
                        name="issue_date"
                        class="w-full border rounded-lg p-3"
                        required>

                </div>


                <div>

                    <div>
    <label class="block font-semibold mb-2">
        Due Date
    </label>

    <input type="date"
        name="due_date"
        class="w-full border rounded-lg p-3"
        required>
</div>

            </div>


            <button type="submit"
                class="mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">

                Issue Book

            </button>

        </form>

    </div>
<div class="mt-6">
        <a href="/dashboard"
           class="bg-gray-700 text-white px-5 py-2 rounded">
            ← Back to Dashboard
        </a>
    </div>
</div>

</body>
</html> -->

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Requests</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


<div class="py-10">


    <div class="max-w-7xl mx-auto px-5">



        <!-- Header -->

        <div class="flex justify-between items-center mb-8">


            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    📚 Book Requests

                </h1>


                <p class="text-gray-600 mt-2">

                    Manage user book issue requests

                </p>


            </div>




            <a href="{{ route('issued.index') }}"
               class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-lg shadow">

                ← Issued Books

            </a>



        </div>






        <!-- Messages -->


        @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-lg mb-5">

            {{ session('success') }}

        </div>

        @endif





        @if(session('error'))

        <div class="bg-red-100 border border-red-400 text-red-700 px-5 py-3 rounded-lg mb-5">

            {{ session('error') }}

        </div>

        @endif







        <!-- Request Card -->


        <div class="bg-white rounded-xl shadow-lg overflow-hidden">



            <!-- Card Header -->


            <div class="bg-blue-600 px-6 py-5">


                <h2 class="text-xl font-bold text-white">

                    📖 Pending Book Requests

                </h2>


            </div>






            <!-- Table -->


            <div class="overflow-x-auto">


            <table class="w-full">



                <thead class="bg-gray-100 border-b">


                    <tr>


                        <th class="px-6 py-4 text-left font-semibold text-gray-700">
                            User
                        </th>


                        <th class="px-6 py-4 text-left font-semibold text-gray-700">
                            Book
                        </th>


                        <th class="px-6 py-4 text-left font-semibold text-gray-700">
                            Issue Date
                        </th>


                        <th class="px-6 py-4 text-left font-semibold text-gray-700">
                            Due Date
                        </th>


                        <th class="px-6 py-4 text-left font-semibold text-gray-700">
                            Status
                        </th>


                        <th class="px-6 py-4 text-center font-semibold text-gray-700">
                            Action
                        </th>


                    </tr>


                </thead>






                <tbody>



                @forelse($requests as $request)



                <tr class="border-b hover:bg-gray-50">





                    <!-- User -->


                    <td class="px-6 py-4">


                        <h3 class="font-semibold text-gray-800">

                            {{ $request->user->name }}

                        </h3>


                        <p class="text-sm text-gray-500">

                            {{ $request->user->email }}

                        </p>


                    </td>







                    <!-- Book -->


                    <td class="px-6 py-4">


                        <span class="font-medium text-gray-800">

                            📖 {{ $request->book->title }}

                        </span>


                    </td>







                    <!-- Issue Date -->


                    <td class="px-6 py-4 text-gray-600">


                        {{ $request->issue_date }}


                    </td>







                    <!-- Due Date -->


                    <td class="px-6 py-4 text-gray-600">


                        {{ $request->due_date }}


                    </td>







                    <!-- Status -->


                    <td class="px-6 py-4 text-center">

    @if($request->status == 'Pending')

        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full font-semibold">
            ⏳ Pending
        </span>


    @elseif($request->status == 'Approved')

        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold">
            ✅ Approved
        </span>


    @elseif($request->status == 'Rejected')

        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-semibold">
            ❌ Rejected
        </span>


    @else

        <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full font-semibold">
            {{ $request->status }}
        </span>

    @endif

</td>







                    <!-- Action -->


                    <td class="px-6 py-4 text-center">


                        @if($request->status == 'Pending')



                        <form action="{{ route('approve.request',$request->id) }}"
                              method="POST">


                            @csrf



                            <button type="submit"

                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow">


                                ✔ Confirm


                            </button>



                        </form>



                        @else



                        <span class="text-gray-500">

                            Completed

                        </span>



                        @endif



                    </td>





                </tr>





                @empty




                <tr>


                    <td colspan="6"
                    class="text-center py-10 text-gray-500">


                        No pending requests found.



                    </td>



                </tr>




                @endforelse





                </tbody>




            </table>



            </div>




        </div>




    </div>



</div>



</body>

</html>