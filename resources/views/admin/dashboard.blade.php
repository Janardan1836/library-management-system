<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->

    <aside class="w-72 bg-slate-900 text-white shadow-2xl">

        <!-- Logo -->

        <div class="flex items-center gap-3 px-8 py-6 border-b border-slate-700">

            <div class="bg-blue-600 w-12 h-12 rounded-xl flex items-center justify-center text-2xl">

                📚

            </div>

            <div>

                <h1 class="text-xl font-bold">

                    Library

                </h1>

                <p class="text-gray-400 text-sm">

                    Management System

                </p>

            </div>

        </div>

        <!-- Menu -->

        <div class="mt-8">

            <p class="px-8 text-xs uppercase tracking-widest text-gray-500">

                MAIN MENU

            </p>

            <a href="/dashboard"
               class="flex items-center gap-4 px-8 py-4 mt-4 bg-blue-600 rounded-r-full">

                <span class="text-xl">🏠</span>

                Dashboard

            </a>

            <a href="/books"
               class="flex items-center gap-4 px-8 py-4 hover:bg-slate-800 transition">

                <span class="text-xl">📚</span>

                Books

            </a>

            <a href="/users"
               class="flex items-center gap-4 px-8 py-4 hover:bg-slate-800 transition">

                <span class="text-xl">👥</span>

                Users

            </a>


                   <a href="/issue-book"class="flex items-center gap-4 px-8 py-4 hover:bg-slate-800 transition">

    <span class="text-xl">📖</span>

    Issue Book

</a>

          <a href="/issued-books"
               class="flex items-center gap-4 px-8 py-4 hover:bg-slate-800 transition">

                <span class="text-xl">📖</span>

                Issued Books

            </a>
    
<a href="/returned-books"
   class="flex items-center gap-4 px-8 py-4 hover:bg-slate-800 transition">

    <span class="text-xl">📥</span>

    Returned Books

</a>

          <div class="mt-12 px-4">
        <a href="{{ route('admin.logout') }}"
           class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-red-500 to-red-700 text-white font-semibold py-3 rounded-xl shadow-lg hover:from-red-600 hover:to-red-800 transition duration-300">
            🚪 <span>Logout</span>
        </a>
    </div>

<!-- ......... -->

        </div>

    </aside>

    <!-- Main Content -->

    <div class="flex-1">

        <!-- Top Navbar -->

        <div class="bg-white shadow px-10 py-5 flex justify-between items-center">
<div>

    <h1 class="text-3xl font-bold text-gray-800">
        Dashboard
    </h1>

    @php
    $hour = now()->timezone('Asia/Kathmandu')->hour;

    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Good Morning';
    } elseif ($hour >= 12 && $hour < 17) {
        $greeting = 'Good Afternoon';
    } elseif ($hour >= 17 && $hour < 21) {
        $greeting = 'Good Evening';
    } else {
        $greeting = 'Good Night';
    }
@endphp

<p class="text-gray-500 font-medium">
    Welcome Back! {{ $greeting }} 👋
</p>

</div>

            <!-- Right Side -->

            <div class="flex items-center gap-6">

                <!-- Search -->

                <!-- <input
                    type="text"
                    placeholder="Search..."
                    class="border rounded-lg px-4 py-2 w-72 focus:ring-2 focus:ring-blue-500 outline-none">
 -->

                <!-- Profile -->

                <div class="flex items-center gap-3">

                    <div>

                        <h3 class="font-bold">

                            {{ session('user_name') }}

                        </h3>

                        <p class="text-sm text-gray-500">

                            {{ session('user_email') }}

                        </p>

                    </div>

                    <div
                        class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">

                        {{ strtoupper(substr(session('user_name'),0,1)) }}

                    </div>

                </div>

            </div>

        </div>

        <!-- Welcome Card -->

        <div class="p-8">

            <div
                class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl text-white p-8 shadow-xl">

                <h2 class="text-4xl font-bold">

                    Welcome,
                    {{ session('user_name') }} 👋

                </h2>

                <p class="mt-3 text-blue-100">

                    Manage books, users, categories and library records
                    from one powerful dashboard.

                </p>

            </div>

        </div>
                <!-- Statistics Cards -->

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 px-8 pb-8">

            <!-- Total Books -->

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500">
                            Total Books
                        </p>

                        <h2 class="text-4xl font-bold text-blue-600 mt-2">
                            {{ $totalBooks }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">

                        📚

                    </div>

                </div>

           

            </div>


            <!-- Total Users -->

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500">
                            Members
                        </p>

                        <h2 class="text-4xl font-bold text-green-600 mt-2">
                            {{ $totalUsers }}
                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">

                        👥

                    </div>

                </div>

                <p class="text-green-600 text-sm mt-5">

                    Active Library Users

                </p>

            </div>


            <!-- Issued Books -->

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500">
                            Issued Books
                        </p>

                        <h2 class="text-4xl font-bold text-orange-500 mt-2">
    {{ $totalBooksIssued }}
</h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">

                        📖

                    </div>

                </div>

                <p class="text-orange-500 text-sm mt-5">

                    Currently Issued

                </p>

            </div>


            <!-- Available Books -->

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500">
                            Available
                        </p>

                        <h2 class="text-4xl font-bold text-purple-600 mt-2">

                            {{ $availableBooks }}

                        </h2>

                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl">

                        ✅

                    </div>

                </div>

                <p class="text-purple-600 text-sm mt-5">

                    Ready for Borrow

                </p>

            </div>

        </div>
              
 <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-8 pb-8">

            <div
                class="bg-gradient-to-r from-green-500 to-green-700 text-white rounded-2xl p-6 shadow-lg">

                <h3 class="text-lg">

                    Books Returned

                </h3>

               <h2 class="text-3xl font-bold">{{ $booksReturned }}</h2>

                <p class="mt-3 text-green-100">

                    Returned Successfully

                </p>

            </div>


            <div
                class="bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-2xl p-6 shadow-lg">

                <h3 class="text-lg">

                    Pending Returns

                </h3>

               <h2 class="text-3xl font-bold">{{ $booksDueSoon }}</h2>

                <p class="mt-3 text-orange-100">

                    Need Attention

                </p>

            </div>


            <div
                class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-2xl p-6 shadow-lg">

                <h3 class="text-lg">

                    New Registrations

                </h3>

                <h2 class="text-3xl font-bold">{{ $newRegistrations }}</h2>

                <p class="mt-3 text-blue-100">

                    Registered Members

                </p>

            </div>

        </div>
                <!-- Recent Books & Side Panel -->

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 px-8 pb-8">

            <!-- Recent Books -->

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg">

                <div class="flex justify-between items-center p-6 border-b">

                    <div>

                        <h2 class="text-2xl font-bold text-gray-800">

                            📚 Recent Books

                        </h2>

                        <p class="text-gray-500">

                            Latest Books Added

                        </p>

                    </div>

                    <a href="/books"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">

                        View All

                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-gray-100">

                            <tr>

                                <th class="text-left px-6 py-4">Title</th>

                                <th class="text-left px-6 py-4">Author</th>

                                <th class="text-left px-6 py-4">Category</th>
                                <th class="text-left px-6 py-4">Quantity</th>


                                <th class="text-left px-6 py-4">Status</th>

                            </tr>

                        </thead>
<tbody>

@forelse($recentBooks as $book)

<tr class="border-b hover:bg-gray-50">

    <td class="px-4 py-3">
        {{ $book->title }}
    </td>

    <td class="px-4 py-3">
        {{ $book->author }}
    </td>

    <td class="px-4 py-3">
        {{ $book->category }}
    </td>

    <td class="px-4 py-3 text-center">
        {{ $book->quantity }}
    </td>

    <td class="px-4 py-3">

        @if($book->quantity > 0)

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                Available
            </span>

        @else

            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                Out of Stock
            </span>

        @endif

    </td>

</tr>

@empty

<tr>

    <td colspan="5" class="text-center py-6 text-gray-500">
        No books available.
    </td>

</tr>

@endforelse

</tbody>

                    </table>

                </div>

            </div>

            <!-- Right Side -->

            <div class="space-y-6">

                <!-- Quick Actions -->

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold text-gray-800 mb-5">

                        ⚡ Quick Actions

                    </h2>

                    <div class="space-y-4">

                        <a href="/books/create"
                           class="block bg-blue-600 text-white text-center py-3 rounded-xl hover:bg-blue-700">

                            ➕ Add New Book

                        </a>

                        <a href="/books"
                           class="block bg-green-600 text-white text-center py-3 rounded-xl hover:bg-green-700">

                            📚 View Books

                        </a>

                        <a href="/users"
                           class="block bg-purple-600 text-white text-center py-3 rounded-xl hover:bg-purple-700">

                            👥 Manage Users

                        </a>

                       <a href="{{ url('/admin/logout') }}"
   class="block bg-red-600 text-white text-center py-3 rounded-xl hover:bg-red-700">
    🚪 Logout
</a>
                    </div>
                </div>
            </div>
          
        </div>
            <div>
<footer class="bg-white border-t mt-6 px-8 py-5 flex justify-between items-center">

            <p class="text-gray-500">

                © {{ date('Y') }} Library Management System

            </p>

            <div class="text-gray-600">

                <span id="currentDateTime"></span>

            </div>

        </footer>

    </div>

</div>
            </div>

        </div>


        
<!-- Chart.js -->

<script>

const ctx = document.getElementById('libraryChart');

if(ctx){

new Chart(ctx, {

type: 'line',

data: {

labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'],

datasets: [{

label: 'Books Issued',

data: [12,19,10,25,18,30,22],

borderColor: '#2563eb',

backgroundColor: 'rgba(37,99,235,0.2)',

fill:true,

tension:0.4

}]

},

options: {

responsive:true,

plugins:{

legend:{

display:true

}

}

}

});

}



const pie = document.getElementById('categoryChart');

if(pie){

new Chart(pie, {

type:'doughnut',

data:{

labels:['Programming','Database','Networking','Others'],

datasets:[{

data:[40,25,20,15],

backgroundColor:[

'#2563eb',

'#16a34a',

'#f97316',

'#9333ea'

]

}]

},

options:{

responsive:true,

plugins:{

legend:{

position:'bottom'

}

}

}

});

}



// Live Date & Time

function updateTime(){

const now=new Date();

document.getElementById("currentDateTime").innerHTML=

now.toLocaleDateString()+" | "+now.toLocaleTimeString();

}

setInterval(updateTime,1000);

updateTime();

</script>

</body>
</html>