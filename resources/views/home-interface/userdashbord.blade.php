<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Library Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }


        body {
            background: #f4f7fb;
            color: #1d2433;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #062b55, #021b38);
            color: white;
            padding: 25px 15px;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
        }

        .logo-icon {
            font-size: 38px;
        }

        .logo h2 {
            font-size: 23px;
            letter-spacing: 1px;
        }

        .logo p {
            font-size: 11px;
            margin-top: 3px;
        }

        .menu {
            margin-top: 10px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .menu a:hover,
        .menu a.active {
            background: #0969e8;
        }

        .logout {
            position: absolute;
            bottom: 30px;
            left: 15px;
            right: 15px;
        }

        /* Main */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 28px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 31px;
            color: #111827;
        }

        .profile-area {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .notification {
            font-size: 24px;
            position: relative;
        }

        .notification span {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #0969e8;
            color: white;
            font-size: 11px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            text-align: center;
            line-height: 19px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-circle {
            width: 45px;
            height: 45px;
            background: #0969e8;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
        }

        .profile-info h4 {
            font-size: 16px;
        }

        .profile-info p {
            font-size: 13px;
            color: #4b5563;
            margin-top: 3px;
        }

        /* Welcome */
        .welcome-box {
            background: white;
            border-radius: 14px;
            padding: 32px 38px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }

        .welcome-box h2 {
            font-size: 29px;
            margin-bottom: 12px;
        }

        .welcome-box p {
            color: #4b5563;
            font-size: 16px;
        }

        .welcome-image {
            font-size: 80px;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 23px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card-icon {
            width: 65px;
            height: 65px;
            border-radius: 17px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 31px;
        }

        .blue { background: #e3efff; }
        .green { background: #ddf8e8; }
        .orange { background: #fff0d6; }
        .purple { background: #eee6ff; }

        .card h4 {
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 8px;
        }

        .card h2 {
            font-size: 31px;
        }

        .card small {
            color: #4b5563;
        }

        /* Middle Section */
        .middle-section {
            display: grid;
            grid-template-columns: 2.3fr 1fr;
            gap: 20px;
        }

        .box {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .box h2 {
            font-size: 22px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            text-align: left;
            padding: 13px 8px;
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
        }

        table td {
            padding: 14px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .book-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .book-cover {
            width: 35px;
            height: 45px;
            background: #062b55;
            border-radius: 3px;
        }

        .status {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
        }

        .issued {
            background: #d9f8e6;
            color: #14823d;
        }

        .due {
            background: #fff0d8;
            color: #e66c00;
        }

        .btn {
            display: inline-block;
            margin-top: 18px;
            background: #0969e8;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        /* Right Side */
        .warning {
            background: #fff4db;
            border: 1px solid #ffd887;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 15px;
            margin-bottom: 18px;
        }

        .warning-icon {
            font-size: 28px;
        }

        .warning h3 {
            color: #b45b00;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .warning p {
            font-size: 14px;
            line-height: 22px;
            color: #6b3a00;
        }

        .activity {
            background: white;
            border-radius: 12px;
            padding: 23px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .activity h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .activity-item {
            display: flex;
            gap: 13px;
            margin-bottom: 20px;
        }

        .activity-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #e4efff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .activity-item h4 {
            font-size: 14px;
            font-weight: normal;
            line-height: 20px;
        }

        .activity-item p {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .view-link {
            color: #0969e8;
            text-decoration: none;
            font-size: 14px;
        }

        /* Recommended Books */
        .recommended {
            margin-top: 20px;
        }

        .recommended-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .recommended-header h2 {
            font-size: 22px;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .recommended-book {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 13px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .recommended-cover {
            width: 70px;
            height: 105px;
            border-radius: 4px;
            background: linear-gradient(180deg, #041b38, #0b6bdc);
        }

        .recommended-book h4 {
            font-size: 15px;
            margin-bottom: 9px;
        }

        .recommended-book p {
            font-size: 12px;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .details-btn {
            display: block;
            border: 1px solid #9bc5ff;
            color: #0969e8;
            text-align: center;
            text-decoration: none;
            padding: 7px;
            border-radius: 6px;
            font-size: 12px;
        }

        @media(max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .middle-section {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .logo h2,
            .logo p,
            .menu a {
                font-size: 0;
            }

            .logo {
                padding-bottom: 30px;
                justify-content: center;
            }

            .menu a {
                text-align: center;
                padding: 15px 5px;
            }

            .menu a::first-letter {
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
                width: calc(100% - 70px);
                padding: 20px;
            }

            .cards,
            .book-grid {
                grid-template-columns: 1fr;
            }

            .welcome-image {
                display: none;
            }

            table {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <div class="sidebar">

        <div class="logo">
            <div class="logo-icon"><i class="fas fa-book-open" style="font-size:32px"></i></div>
            <div>
                <h2>LIBRARY</h2>
                <p>MANAGEMENT SYSTEM</p>
            </div>
        </div>

        <div class="menu">
            <a href="#" class="active"><i class="fas fa-house mr-2"></i>Dashboard</a>
<a href="{{ route('user.books') }}"><i class="fas fa-book mr-2"></i>Books Available</a>
            <a href="{{ route('issue.book.list') }}"><i class="fas fa-book-open mr-2"></i>My Issued Books</a>
           <a href="{{ route('user.profile') }}"><i class="fas fa-user mr-2"></i>My Profile</a>
        </div>

        <div class="mt-6 px-4">
    <a href="{{ route('logout') }}"
       class="block w-full text-center bg-gray-700 hover:bg-red-700 text-white font-semibold py-3 rounded-lg shadow-md hover:shadow-lg transition duration-300">
        <i class="fas fa-right-from-bracket mr-2"></i>Logout
    </a>
</div>

    </div>

    <div class="main-content">

        <div class="topbar">
            <h1>User Dashboard</h1>

            <div class="profile-area">
                <div class="notification">
                    
                    <span></span>
                </div>

               
                <div class="profile">
    <div class="profile-circle">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>

    <div class="profile-info">
        <h4>{{ Auth::user()->name }}</h4>
        <p>{{ Auth::user()->email }}</p>
    </div>
</div>
            </div>
        </div>

        <div class="welcome-box">
            <div>
                <h2>Welcome Back, {{ Auth::user()->name }}!</h2>
                <p>Manage your borrowed books, due dates, and library activities.</p>
            </div>

            <div class="welcome-image"><i class="fas fa-book-open" style="color:#e3efff"></i></div>
        </div>

       
    </div>

</div>

</body>
</html>