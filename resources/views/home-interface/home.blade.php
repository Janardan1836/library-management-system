<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }


        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #071a38, #174b9b);
            color: white;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.025) 0px,
                rgba(255, 255, 255, 0.025) 25px,
                transparent 25px,
                transparent 55px
            );
            pointer-events: none;
        }

        .main-container {
            width: 1160px;
            max-width: 92%;
            margin: 150px auto 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            position: relative;
            z-index: 1;
        }

        .hero-section {
            width: 620px;
            min-height: 520px;
            padding: 55px 52px;
            background:
                linear-gradient(rgba(9, 31, 69, 0.72), rgba(20, 67, 145, 0.68)),
                url("https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=1200&q=80");
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section h1 {
            font-size: 72px;
            line-height: 1;
            margin: 35px 0 20px;
            font-weight: bold;
        }

        .blue-text {
            color: #58a0ff;
        }

        .white-text,
        .dot {
            color: white;
        }

        .tag {
            display: inline-block;
            background: rgba(90, 132, 193, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 13px 20px;
            border-radius: 18px;
            font-size: 14px;
        }

        .hero-section h3 {
            font-size: 20px;
            color: #bfcce1;
            font-weight: normal;
            margin-bottom: 28px;
        }

        .hero-section p {
            color: #c8d2e3;
            font-size: 16px;
            line-height: 1.9;
            width: 90%;
            margin-bottom: 45px;
        }

        .learn-btn {
            display: inline-block;
            text-decoration: none;
            color: white;
            border: 1px solid white;
            border-radius: 25px;
            padding: 12px 52px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .slider-dots {
            position: absolute;
            bottom: 15px;
            left: 52px;
            display: flex;
            gap: 8px;
        }

        .slider-dots span {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
        }

        .slider-dots span:first-child {
            width: 32px;
            border-radius: 10px;
            background: #55a2ff;
        }

        .login-card {
            width: 420px;
            min-height: 550px;
            background: #ffffff;
            color: #555;
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .login-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: #e8f4ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.12);
        }

        .login-card h2 {
            text-align: center;
            font-size: 12px;
            letter-spacing: 5px;
            color: #7e8794;
            margin-bottom: 28px;
        }

        .message-success,
        .message-error {
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .message-success {
            color: green;
        }

        .message-error {
            color: red;
        }

        .form-group {
            margin-bottom: 27px;
        }

        .form-group label {
            display: block;
            color: #9aa1ab;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 12px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #d9dce2;
            outline: none;
            padding: 8px 0;
            font-size: 15px;
        }

        .form-group input:focus {
            border-bottom: 2px solid #2357bd;
        }

        .login-btn {
            width: 100%;
            margin-top: 25px;
            padding: 16px;
            border: none;
            border-radius: 10px;
            color: white;
            background: linear-gradient(90deg, #174887, #245dd4);
            font-weight: bold;
            letter-spacing: 3px;
            cursor: pointer;
            font-size: 14px;
        }

        .login-options {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #9ca3af;
        }

        .login-options a {
            text-decoration: none;
            color: #8b929d;
        }

        .register-text {
            text-align: center;
            margin-top: 50px;
            color: #737a85;
            font-size: 14px;
        }

        .register-text a {
            color: #173c72;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 900px) {
            .main-container {
                margin-top: 60px;
                flex-direction: column;
            }

            .hero-section,
            .login-card {
                width: 100%;
                max-width: 620px;
            }

            .hero-section h1 {
                font-size: 55px;
            }
        }

        @media (max-width: 550px) {
            .hero-section {
                padding: 35px 25px;
                min-height: 450px;
            }

            .hero-section h1 {
                font-size: 46px;
            }

            .login-card {
                padding: 38px 25px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <main class="main-container">

        <section class="hero-section">

            <div class="tag"><i class="fas fa-book-open"></i> &nbsp; 500+ Books Available</div>

            <h1>
                <span class="blue-text">Smart</span><br>
                <span class="white-text">Library</span><span class="dot">.</span>
            </h1>

            <h3>Library Management Platform</h3>

            <p>
                A library is a treasure of knowledge where books open the door
                to endless learning and imagination.
            </p>

            <a href="{{ route('admin.login') }}" class="learn-btn">
    Admin Login
</a>

            <div class="slider-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </section>

        <section class="login-card">

            <div class="login-logo"><i class="fas fa-book" style="color:#1a56bd"></i></div>

            <h2>MEMBER LOGIN</h2>

            @if(session('success'))
                <p class="message-success">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('error'))
                <p class="message-error">
                    {{ session('error') }}
                </p>
            @endif

            @if($errors->any())
                <div class="message-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label>ENTER EMAIL</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>ENTER PASSWORD</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="login-btn">
                    LOGIN
                </button>

                <div class="login-options">
                    <label>
                        <input type="checkbox" name="remember">
                        REMEMBER
                    </label>

                    <!-- <a href="#">FORGOT THE PASSWORD?</a> -->
                </div>
            </form>

            <p class="register-text">
                Don't have an account?
                <a href="{{ route('register') }}">Register</a>
            </p>

        </section>

    </main>

</body>
</html>