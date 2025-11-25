<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kasir App') }} - Login</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Nunito', sans-serif;
            background: radial-gradient(ellipse at bottom, #1b2735 0%, #090a0f 100%);
            overflow: hidden;
            color: #fff;
        }

        /* Shooting stars background */
        .stars {
            width: 100%;
            height: 100%;
            position: absolute;
            background: transparent;
            overflow: hidden;
            z-index: 1;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 100px;
            background: linear-gradient(-45deg, #fff, rgba(255, 255, 255, 0));
            opacity: 0;
            transform: rotate(45deg);
            animation: shooting 3s linear infinite;
        }

        @keyframes shooting {
            0% {
                transform: translate(0, 0) rotate(45deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            100% {
                transform: translate(1000px, 1000px) rotate(45deg);
                opacity: 0;
            }
        }

        .login-box {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            padding: 2rem;
            backdrop-filter: blur(10px);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo-container i {
            font-size: 3rem;
            color: #00c3ff;
            animation: glow 1.5s infinite alternate;
        }

        @keyframes glow {
            0% {
                text-shadow: 0 0 5px #00c3ff, 0 0 10px #00c3ff;
            }
            100% {
                text-shadow: 0 0 20px #00c3ff, 0 0 40px #00c3ff;
            }
        }

        .logo-container h1 {
            font-size: 1.8rem;
            margin-top: 0.5rem;
            font-weight: bold;
            color: #fff;
        }

        .form-label {
            color: #fff;
            font-size: 0.9rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 6px;
            padding: 0.8rem;
            color: #fff;
            width: 100%;
            margin-bottom: 1rem;
        }

        .form-control:focus {
            outline: 2px solid #00c3ff;
        }

        .btn-primary {
            background: #00c3ff;
            border: none;
            padding: 0.8rem;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background: #008ecc;
        }

        .register-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .register-link a {
            text-decoration: none;
            color: #00c3ff;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="stars" id="stars"></div>

    <div class="login-box">
        <div class="logo-container">
            <i class="fas fa-cash-register"></i>
            <h1>S-KASIR</h1>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required>
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-sign-in-alt me-1"></i> {{ __('Login') }}
            </button>

            <div class="register-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </div>
        </form>
    </div>

    <script>
        const starsContainer = document.getElementById('stars');

        function createStar() {
            const star = document.createElement('div');
            star.classList.add('star');

            const top = Math.random() * window.innerHeight + 'px';
            const left = Math.random() * window.innerWidth + 'px';
            const delay = Math.random() * 5 + 's';
            const duration = Math.random() * 3 + 2 + 's';

            star.style.top = top;
            star.style.left = left;
            star.style.animationDelay = delay;
            star.style.animationDuration = duration;

            starsContainer.appendChild(star);

            setTimeout(() => {
                star.remove();
            }, 5000);
        }

        setInterval(createStar, 300);
    </script>
</body>
</html>
