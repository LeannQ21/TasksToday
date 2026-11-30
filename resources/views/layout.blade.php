<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sweet Tasks')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --cream: #fff8ef;
            --white: #ffffff;
            --cocoa: #51332d;
            --brown: #7b5146;
            --peach: #f7c7ad;
            --pink: #f3a6a6;
            --gold: #d99545;
            --border: #ead8ca;
            --soft-pink: #fff0eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, #ffe3cf 0, transparent 30%),
                var(--cream);
            color: var(--cocoa);
            font-family: Georgia, "Times New Roman", serif;
        }

        a {
            color: var(--brown);
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: var(--gold);
        }

        .site-header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 3px 12px rgba(81, 51, 45, 0.08);
        }

        .header-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            font-size: 32px;
        }

        .brand-name {
            margin: 0;
            font-size: 26px;
        }

        .brand-subtitle {
            margin: 3px 0 0;
            color: var(--brown);
            font-size: 13px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .logout-form {
            display: inline;
        }

        .logout-button,
        .button {
            border: 0;
            border-radius: 999px;
            padding: 10px 17px;
            background: var(--brown);
            color: var(--white);
            cursor: pointer;
            font-family: inherit;
            font-weight: bold;
        }

        .logout-button:hover,
        .button:hover {
            background: var(--gold);
        }

        .page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 44px 24px;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(81, 51, 45, 0.08);
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 38px;
        }

        .page-heading p {
            margin: 0 0 25px;
            color: var(--brown);
            font-size: 17px;
        }

        .success-message {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 12px;
            background: #fff0c9;
            color: #76521b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
        }

        th {
            background: var(--soft-pink);
            text-align: left;
        }

        th,
        td {
            border-bottom: 1px solid var(--border);
            padding: 15px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .site-footer {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 24px 35px;
            color: var(--brown);
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            .header-content {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 30px;
            }

            .content-card {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="brand">
                <div class="brand-icon">🧁</div>

                <div>
                    <h1 class="brand-name">Sweet Tasks</h1>
                    <p class="brand-subtitle">
                        A little organization, freshly baked
                    </p>
                </div>
            </div>

            <nav>
                <a href="{{ route('home') }}">Today</a>
                <a href="{{ route('tasks.index') }}">All Tasks</a>
                <a href="{{ route('about') }}">About</a>

                @auth
                    <a href="{{ route('profile.edit') }}">Profile</a>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="logout-form"
                    >
                        @csrf

                        <button type="submit" class="logout-button">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page">
        @yield('content')
    </main>

    <footer class="site-footer">
        Sweet Tasks · Made for productive pastry days
    </footer>
</body>
</html>