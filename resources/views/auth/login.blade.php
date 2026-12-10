<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Endeisme</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        :root {
            --red: #b82027;
            --red-dark: #8e171e;
            --black: #202124;
            --gray: #777777;
            --light: #f5f4f1;
            --white: #ffffff;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #f1f0ed;
        }

        /* CONTAINER UTAMA */
        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 640px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: var(--white);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 65px rgba(0, 0, 0, 0.09);
        }

        /* PANEL KIRI */
        .login-info {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            background: linear-gradient(145deg, #f8f7f4, #eeece7);
            overflow: hidden;
        }

        .login-info::before {
            content: "";
            position: absolute;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(184, 32, 39, 0.12);
            border-radius: 50%;
            right: -180px;
            bottom: -150px;
        }

        .login-info::after {
            content: "";
            position: absolute;
            width: 290px;
            height: 290px;
            border: 1px solid rgba(184, 32, 39, 0.10);
            border-radius: 50%;
            right: -130px;
            bottom: -100px;
        }

        /* BRAND */
        .logo-area {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            z-index: 2;
        }

        .logo-wrapper {
            width: 86px;
            height: 86px;
            padding: 4px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.10);
            flex-shrink: 0;
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .brand-name h2 {
            color: var(--black);
            font-size: 25px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .brand-name p {
            color: var(--red);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-top: 6px;
        }

        /* KONTEN KIRI */
        .info-content {
            position: relative;
            z-index: 2;
            margin: 50px 0;
            max-width: 440px;
        }

        .info-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: #ffffff;
            border: 1px solid #e7e2dc;
            border-radius: 30px;
            color: var(--red);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .info-label span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--red);
        }

        .info-content h1 {
            color: var(--black);
            font-size: 39px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .info-content h1 span {
            color: var(--red);
        }

        .info-content p {
            color: #77736e;
            font-size: 14px;
            line-height: 1.9;
            max-width: 390px;
        }

        .brand-line {
            width: 65px;
            height: 4px;
            border-radius: 10px;
            background: var(--red);
            margin-top: 28px;
        }

        /* FOOTER KIRI */
        .info-footer {
            position: relative;
            z-index: 2;
            color: #85817b;
            font-size: 11px;
            letter-spacing: 0.3px;
        }

        /* PANEL KANAN */
        .login-form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px 60px;
            background: #ffffff;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-title {
            color: var(--red);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 13px;
        }

        .form-heading h2 {
            color: var(--black);
            font-size: 31px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .form-heading p {
            color: #888888;
            font-size: 13px;
            line-height: 1.7;
        }

        /* FORM GROUP */
        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #333333;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            width: 19px;
            height: 19px;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            stroke: #999999;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            height: 53px;
            padding: 0 45px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            background: #fafafa;
            outline: none;
            color: #252525;
            font-size: 13px;
            transition: 0.25s;
        }

        .form-group input:focus {
            background: #ffffff;
            border-color: var(--red);
            box-shadow: 0 0 0 4px rgba(184, 32, 39, 0.07);
        }

        .form-group input::placeholder {
            color: #aaaaaa;
        }

        /* PASSWORD */
        .password-wrapper input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--red);
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--red-dark);
        }

        /* ERROR */
        .alert-error {
            padding: 13px 15px;
            background: #fff2f2;
            border: 1px solid #f0d0d0;
            border-left: 4px solid var(--red);
            border-radius: 8px;
            color: var(--red-dark);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .error-message {
            color: var(--red);
            font-size: 11px;
            margin-top: 7px;
        }

        /* BUTTON LOGIN */
        .login-button {
            width: 100%;
            height: 53px;
            margin-top: 7px;
            background: var(--red);
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 6px 16px rgba(184, 32, 39, 0.15);
        }

        .login-button:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(184, 32, 39, 0.20);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* FOOTER FORM */
        .login-note {
            margin-top: 32px;
            padding-top: 22px;
            border-top: 1px solid #eeeeee;
            color: #999999;
            text-align: center;
            font-size: 11px;
        }

        .login-note strong {
            color: var(--red);
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .login-container {
                max-width: 650px;
                grid-template-columns: 1fr;
            }

            .login-info {
                min-height: 310px;
                padding: 35px;
            }

            .info-content {
                margin: 30px 0;
            }

            .info-content h1 {
                font-size: 30px;
            }

            .info-footer {
                display: none;
            }

            .login-form {
                padding: 45px 40px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .login-container {
                border-radius: 16px;
            }

            .login-info {
                min-height: 260px;
                padding: 25px;
            }

            .logo-wrapper {
                width: 65px;
                height: 65px;
            }

            .brand-name h2 {
                font-size: 20px;
            }

            .info-content {
                margin: 28px 0 5px;
            }

            .info-content h1 {
                font-size: 27px;
            }

            .info-content p {
                font-size: 12px;
            }

            .login-form {
                padding: 35px 25px;
            }

            .form-heading h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- PANEL INFORMASI -->
        <section class="login-info">

            <div class="logo-area">

                <div class="logo-wrapper">
                    <img
                        src="{{ asset('images/logo-endeisme.jfif') }}"
                        alt="Logo Endeisme"
                    >
                </div>

                <div class="brand-name">
                    <h2>ENDEISME</h2>
                    <p>FASHION & LOCAL BRAND</p>
                </div>

            </div>

            <div class="info-content">

                <div class="info-label">
                    <span></span>
                    SISTEM MANAJEMEN ENDEISME
                </div>

                <h1>
                    Selamat Datang di
                    <span>Sistem Endeisme</span>
                </h1>

                <p>
                    Kelola produk, persediaan barang, dan transaksi
                    penjualan dengan lebih mudah melalui satu sistem
                    yang terintegrasi.
                </p>

                <div class="brand-line"></div>

            </div>

            <div class="info-footer">
                &copy; {{ date('Y') }} Endeisme. All rights reserved.
            </div>

        </section>


        <!-- PANEL LOGIN -->
        <section class="login-form">

            <div class="form-heading">

                <div class="small-title">
                    ENDEISME MANAGEMENT SYSTEM
                </div>

                <h2>Masuk ke Akun</h2>

                <p>
                    Silakan masukkan username dan password
                    untuk melanjutkan ke sistem.
                </p>

            </div>


            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <!-- USERNAME -->
                <div class="form-group">

                    <label for="username">Username</label>

                    <div class="input-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                    @error('username')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-wrapper password-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="toggleText"
                            onclick="togglePassword()"
                        >
                            Lihat
                        </button>

                    </div>

                    @error('password')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- TOMBOL MASUK -->
                <button type="submit" class="login-button">
                    Masuk ke Sistem
                </button>

            </form>


            <div class="login-note">
                Halaman khusus <strong>Admin</strong> dan
                <strong>Kasir</strong> Endeisme
            </div>

        </section>

    </div>


    <!-- JAVASCRIPT -->
    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const toggleText = document.getElementById('toggleText');

            if (password.type === 'password') {

                password.type = 'text';
                toggleText.textContent = 'Sembunyikan';

            } else {

                password.type = 'password';
                toggleText.textContent = 'Lihat';

            }
        }
    </script>

</body>
</html>
