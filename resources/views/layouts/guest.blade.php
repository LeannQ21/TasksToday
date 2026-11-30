@extends('layout')

@section('title', 'Welcome to Sweet Tasks')

@section('content')
    <style>
        .account-page {
            max-width: 1050px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .account-intro {
            min-height: 520px;
            padding: 48px;
            border-radius: 28px;
            background: linear-gradient(145deg, #f7c7ad, #f3a6a6);
            color: #51332d;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 14px 30px rgba(81, 51, 45, 0.12);
        }

        .account-icon {
            font-size: 64px;
            margin-bottom: 18px;
        }

        .account-intro h1 {
            margin: 0 0 14px;
            font-size: 42px;
        }

        .account-intro p {
            max-width: 360px;
            font-size: 18px;
            line-height: 1.6;
        }

        .account-form {
            min-height: 520px;
            padding: 42px;
            border-radius: 28px;
            background: #ffffff;
            border: 1px solid #ead8ca;
            box-shadow: 0 14px 30px rgba(81, 51, 45, 0.10);
        }

        .account-form h2 {
            margin: 0 0 8px;
            color: #51332d;
            font-size: 30px;
        }

        .account-form .intro-text {
            margin-bottom: 26px;
            color: #7b5146;
        }

        .account-form input {
            border-color: #ead8ca !important;
            border-radius: 12px !important;
            padding: 11px 14px !important;
        }

        .account-form input:focus {
            border-color: #d99545 !important;
            box-shadow: 0 0 0 3px rgba(217, 149, 69, 0.18) !important;
        }

        .account-form button {
            border-radius: 999px !important;
            background: #7b5146 !important;
            padding: 11px 20px !important;
        }

        .account-form button:hover {
            background: #d99545 !important;
        }

        @media (max-width: 760px) {
            .account-page {
                grid-template-columns: 1fr;
            }

            .account-intro {
                min-height: auto;
                padding: 34px;
            }

            .account-form {
                min-height: auto;
                padding: 30px;
            }
        }
    </style>

    <div class="account-page">
        <section class="account-intro">
            <div class="account-icon">🧁</div>

            <h1>Welcome to Sweet Tasks</h1>

            <p>
                Keep your pastry business organized, one delicious task at a time.
            </p>

            <p>
                Sign in to manage your daily baking checklist.
            </p>
        </section>

        <section class="account-form">
            {{ $slot }}
        </section>
    </div>
@endsection