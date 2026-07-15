<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Books</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">


<div class="max-w-7xl mx-auto mt-10">


    <!-- Header -->
    <div class="flex justify-between items-center mb-6">

        <h2 class="text-3xl font-bold text-gray-800">
            📚 Available Books
        </h2>


        <a href="{{ route('user.dashboard') }}"
           class="bg-gray-700 text-white px-5 py-2 rounded hover:bg-gray-800">
            ← Back to Dashboard
        </a>

    </div>




    <!-- Success Message -->

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">

            {{ session('success') }}

        </div>

    @endif





    <!-- Error Message -->

    @if(session('error'))

        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">

            {{ session('error') }}

        </div>

    @endif






    <div class="bg-white shadow-lg rounded-lg overflow-hidden">


    <table class="w-full">


        <thead class="bg-blue-600 text-white">

            <tr>

                <th class="p-3">ID</th>

                <th class="p-3">Title</th>

                <th class="p-3">Author</th>

                <th class="p-3">Category</th>

                <th class="p-3">Available</th>

                <th class="p-3">Action</th>

            </tr>

        </thead>





        <tbody>


        @forelse($books as $book)


        <tr class="border-t text-center hover:bg-gray-50">


            <td class="p-3">
                {{ $book->id }}
            </td>



            <td class="p-3 font-semibold">
                {{ $book->title }}
            </td>



            <td class="p-3">
                {{ $book->author }}
            </td>



            <td class="p-3">
                {{ $book->category }}
            </td>



            <td class="p-3">
                {{ $book->quantity }}
            </td>





            <td class="p-3">


               @php

    $requestStatus = \App\Models\UserBook::where('book_id', $book->id)
        ->where('user_id', Auth::id())
        ->orderBy('id', 'desc')
        ->first();

@endphp





                @if($book->quantity <= 0)


                    <span class="bg-red-600 text-white px-4 py-2 rounded">

                        Out of Stock

                    </span>





                @elseif($requestStatus && $requestStatus->status == 'Pending')


                    <span class="bg-yellow-500 text-white px-4 py-2 rounded">

                        ⏳ Pending

                    </span>





                @elseif($requestStatus && $requestStatus->status == 'Approved')


                    <span class="bg-green-600 text-white px-4 py-2 rounded">

                        ✅ Issued

                    </span>





                @else


                    <a href="{{ route('issue.form',$book->id) }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded inline-block">

                        📖 Issue Book

                    </a>



                @endif



            </td>



        </tr>



        @empty



        <tr>

            <td colspan="6" class="text-center p-6 text-gray-500">

                No books available.

            </td>

        </tr>



        @endforelse



        </tbody>



    </table>


    </div>



</div>


</body>

</html>