<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AYOMOCO</title>
    <style>
        body {
            box-sizing: border-box;
            font-family: sans-serif;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px 16px;
            isolation: isolate;
            overflow-x: hidden;
            background: linear-gradient(-45deg, #0f172a, #172554, #1e2a4a, #1d3557);
            background-size: 300% 300%;
            animation: ayomocoBgShift 14s ease infinite;
        }

        @keyframes ayomocoBgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Layer latar buku melayang */
        .library-bg {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: -1;
        }

        .library-bg::before,
        .library-bg::after {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            filter: blur(75px);
            opacity: 0.25;
            pointer-events: none;
        }

        .library-bg::before {
            top: -80px;
            left: -60px;
            background: #3b82f6;
        }

        .library-bg::after {
            bottom: -90px;
            right: -50px;
            background: #60a5fa;
        }

        .floating-book {
            position: absolute;
            bottom: -110px;
            color: rgba(147, 197, 253, 0.22);
            animation: floatUp linear infinite;
        }

        .floating-book svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .fb-1 { left: 7%;  width: 58px; height: 44px; animation-duration: 18s; animation-delay: -2s; }
        .fb-2 { left: 19%; width: 38px; height: 50px; animation-duration: 22s; animation-delay: -11s; }
        .fb-3 { left: 30%; width: 34px; height: 44px; animation-duration: 20s; animation-delay: -6s; color: rgba(147, 197, 253, 0.14); }
        .fb-4 { left: 72%; width: 42px; height: 54px; animation-duration: 24s; animation-delay: -8s; }
        .fb-5 { left: 83%; width: 64px; height: 48px; animation-duration: 19s; animation-delay: -14s; }
        .fb-6 { left: 91%; width: 36px; height: 48px; animation-duration: 21s; animation-delay: -4s; color: rgba(147, 197, 253, 0.15); }

        @keyframes floatUp {
            0% {
                transform: translateY(0) rotate(-10deg);
                opacity: 0;
            }
            12% {
                opacity: 1;
            }
            85% {
                opacity: 1;
            }
            100% {
                transform: translateY(-120vh) rotate(14deg);
                opacity: 0;
            }
        }

        /* Kartu Login */
        form {
            position: relative;
            z-index: 1;
            box-sizing: border-box;
            background: #fff;
            padding: 32px;
            border-radius: 14px;
            width: 364px;
            max-width: 100%;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            animation: fadeInUp 0.65s ease-out both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi buku 3D membalik halaman */
        .book-loader,
        .book-loader * {
            box-sizing: border-box;
        }

        .book-loader {
            width: 68px;
            height: 46px;
            margin: 0 auto 14px;
            position: relative;
            perspective: 260px;
        }

        .book-cover-left,
        .book-cover-right {
            position: absolute;
            top: 2px;
            width: 34px;
            height: 42px;
            background: #2f5bea;
            box-shadow: 0 8px 18px rgba(47, 91, 234, 0.28);
        }

        .book-cover-left {
            left: 0;
            border-radius: 5px 2px 2px 5px;
        }

        .book-cover-right {
            right: 0;
            border-radius: 2px 5px 5px 2px;
        }

        .book-spine {
            position: absolute;
            left: 50%;
            top: 2px;
            transform: translateX(-50%);
            width: 6px;
            height: 42px;
            background: #1e3a8a;
            border-radius: 3px;
            z-index: 10;
        }

        .book-page-base {
            position: absolute;
            top: 5px;
            width: 30px;
            height: 36px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .book-page-base.left {
            left: 4px;
            border-radius: 2px 0 0 2px;
        }

        .book-page-base.right {
            right: 4px;
            border-radius: 0 2px 2px 0;
        }

        .book-page-base::before,
        .book-page-base::after,
        .book-page::before,
        .book-page::after {
            content: "";
            position: absolute;
            left: 5px;
            right: 5px;
            height: 2px;
            border-radius: 2px;
        }

        .book-page-base::before,
        .book-page::before {
            top: 9px;
            background: #93c5fd;
            box-shadow: 0 6px 0 #bfdbfe, 0 12px 0 #bfdbfe;
        }

        .book-page-base::after,
        .book-page::after {
            top: 27px;
            right: 11px;
            background: #93c5fd;
        }

        .book-page {
            position: absolute;
            top: 5px;
            left: 34px;
            width: 30px;
            height: 36px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 0 2px 2px 0;
            transform-origin: left center;
            animation: flipBookPage 2.7s ease-in-out infinite;
        }

        .book-page.delay-1 { animation-delay: -0.9s; }
        .book-page.delay-2 { animation-delay: -1.8s; }

        @keyframes flipBookPage {
            0% {
                transform: rotateY(0deg);
                opacity: 1;
                z-index: 4;
                background: #ffffff;
            }
            15% {
                z-index: 6;
            }
            40% {
                transform: rotateY(-180deg);
                opacity: 1;
                z-index: 6;
                background: #dbeafe;
            }
            70% {
                transform: rotateY(-180deg);
                opacity: 1;
                z-index: 3;
                background: #eff6ff;
            }
            90%, 100% {
                transform: rotateY(-180deg);
                opacity: 0;
                z-index: 2;
            }
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #0f172a;
        }

        input, button {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease, background-color 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: #2f5bea;
            box-shadow: 0 0 0 3px rgba(47, 91, 234, 0.18);
        }

        label {
            display: block;
            margin-top: 12px;
            font-size: 14px;
            color: #334155;
        }

        button {
            margin-top: 20px;
            background: #2f5bea;
            color: #fff;
            border: 0;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #254bc7;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(47, 91, 234, 0.35);
        }

        button:active {
            transform: translateY(0);
        }

        .error {
            color: #c0392b;
            font-size: 14px;
        }

        /* Teks sambutan di bawah tombol masuk */
        .login-welcome {
            margin-top: 18px;
            padding: 12px 14px;
            text-align: center;
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            border: 1px solid #dbeafe;
            border-radius: 10px;
            animation: fadeInUp 0.8s ease-out 0.15s both;
        }

        .login-welcome-title {
            margin: 0 0 4px;
            font-size: 13px;
            font-weight: 700;
            color: #1e3a8a;
        }

        .login-welcome-title span {
            color: #2f5bea;
        }

        .login-welcome-text {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.55;
            color: #475569;
        }

        .login-welcome-tagline {
            display: inline-block;
            margin-top: 8px;
            padding-top: 7px;
            border-top: 1px dashed #bfdbfe;
            font-size: 11.5px;
            font-style: italic;
            color: #64748b;
        }

        @media (prefers-reduced-motion: reduce) {
            body,
            .floating-book,
            .book-page,
            form,
            .login-welcome {
                animation: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="library-bg" aria-hidden="true">
        <div class="floating-book fb-1">
            <svg viewBox="0 0 64 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M32 10C26 6 16 6 8 9v30c8-3 18-3 24 1 6-4 16-4 24-1V9c-8-3-18-3-24 1z"/>
                <line x1="32" y1="10" x2="32" y2="40"/>
            </svg>
        </div>
        <div class="floating-book fb-2">
            <svg viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 8h24a4 4 0 0 1 4 4v44H14a4 4 0 0 1-4-4V8z"/>
                <path d="M10 48h28"/>
                <line x1="16" y1="18" x2="30" y2="18"/>
                <line x1="16" y1="26" x2="26" y2="26"/>
            </svg>
        </div>
        <div class="floating-book fb-3">
            <svg viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8h24v48l-12-9-12 9V8z"/>
            </svg>
        </div>
        <div class="floating-book fb-4">
            <svg viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 8h24a4 4 0 0 1 4 4v44H14a4 4 0 0 1-4-4V8z"/>
                <path d="M10 48h28"/>
                <line x1="16" y1="18" x2="30" y2="18"/>
                <line x1="16" y1="26" x2="26" y2="26"/>
            </svg>
        </div>
        <div class="floating-book fb-5">
            <svg viewBox="0 0 64 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M32 10C26 6 16 6 8 9v30c8-3 18-3 24 1 6-4 16-4 24-1V9c-8-3-18-3-24 1z"/>
                <line x1="32" y1="10" x2="32" y2="40"/>
            </svg>
        </div>
        <div class="floating-book fb-6">
            <svg viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8h24v48l-12-9-12 9V8z"/>
            </svg>
        </div>
    </div>

    <form method="POST" action="/login">
        @csrf
        <div class="book-loader" aria-hidden="true">
            <div class="book-cover-left"></div>
            <div class="book-cover-right"></div>
            <div class="book-page-base left"></div>
            <div class="book-page-base right"></div>
            <div class="book-page"></div>
            <div class="book-page delay-1"></div>
            <div class="book-page delay-2"></div>
            <div class="book-spine"></div>
        </div>
        <h2>Login AYOMOCO</h2>
        @if ($errors->any())
            <p class="error" role="alert">{{ $errors->first() }}</p>
        @endif
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required>
        <button type="submit">Masuk</button>

        <div class="login-welcome">
            <p class="login-welcome-title">
                Selamat datang di <span>Perpustakaan AYOMOCO</span>!
            </p>
            <p class="login-welcome-text">
                Silakan masuk dengan akun Anda untuk mengelola koleksi, peminjaman, dan pengembalian buku.
            </p>
            <span class="login-welcome-tagline">
                “Ayo moco, buka jendela dunia.”
            </span>
        </div>
    </form>
</body>
</html>