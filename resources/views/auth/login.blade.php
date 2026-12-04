<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Masuk · Portal Kinerja dan Mutu Audit</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/portal-audit.css') }}">

    <style>

        /* =========================================================
           RESET
        ========================================================= */

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            background: #f5f2ed;
            color: #102a43;
        }


        /* =========================================================
           MAIN BACKGROUND
        ========================================================= */

        .login-page {
            position: relative;

            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 42px;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 7% 18%,
                    rgba(255, 121, 0, .12),
                    transparent 24%
                ),

                radial-gradient(
                    circle at 93% 80%,
                    rgba(6, 63, 131, .08),
                    transparent 27%
                ),

                linear-gradient(
                    135deg,
                    #f4f0e9 0%,
                    #fffdfa 48%,
                    #f1ede6 100%
                );
        }


        /* =========================================================
           BACKGROUND ORNAMENT
        ========================================================= */

        .shape {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
        }


        .shape-one {
            width: 420px;
            height: 420px;

            top: -240px;
            left: -170px;

            border: 1px solid rgba(255, 121, 0, .16);

            background: rgba(255, 121, 0, .035);
        }


        .shape-two {
            width: 480px;
            height: 480px;

            right: -270px;
            bottom: -260px;

            border: 1px solid rgba(6, 63, 131, .12);

            background: rgba(6, 63, 131, .035);
        }


        .shape-three {
            width: 100px;
            height: 100px;

            right: 11%;
            top: 10%;

            border: 1px solid rgba(6, 63, 131, .12);

            background: rgba(6, 63, 131, .025);
        }


        .shape-four {
            width: 65px;
            height: 65px;

            left: 12%;
            bottom: 12%;

            background: rgba(255, 121, 0, .08);

            border: 1px solid rgba(255, 121, 0, .15);
        }


        /* =========================================================
           CORAK LENGKUNG
        ========================================================= */

        .curve-one {
            position: absolute;

            width: 560px;
            height: 560px;

            right: -300px;
            top: -100px;

            border: 1px solid rgba(6, 63, 131, .09);

            border-radius: 48% 52% 60% 40%;

            transform: rotate(28deg);

            pointer-events: none;
        }


        .curve-one::before {
            content: "";

            position: absolute;

            width: 430px;
            height: 430px;

            top: 65px;
            left: 65px;

            border: 1px solid rgba(255, 121, 0, .10);

            border-radius: 54% 46% 40% 60%;
        }


        .curve-two {
            position: absolute;

            width: 460px;
            height: 460px;

            left: -310px;
            bottom: -250px;

            border: 1px solid rgba(255, 121, 0, .10);

            border-radius: 55% 45% 62% 38%;

            transform: rotate(-22deg);

            pointer-events: none;
        }


        /* =========================================================
           DECORATIVE DOTS
        ========================================================= */

        .dot {
            position: absolute;

            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #ff7900;

            opacity: .45;
        }

        .dot-1 {
            top: 24%;
            left: 8%;
        }

        .dot-2 {
            top: 17%;
            right: 19%;
        }

        .dot-3 {
            bottom: 22%;
            right: 10%;
        }

        .dot-4 {
            bottom: 17%;
            left: 20%;
        }


        /* =========================================================
           LOGIN CONTAINER
        ========================================================= */

        .login-container {
            position: relative;

            z-index: 10;

            width: 100%;
            max-width: 1040px;

            min-height: 610px;

            display: grid;

            grid-template-columns: 1.02fr .98fr;

            overflow: hidden;

            background: #ffffff;

            border-radius: 26px;

            border: 1px solid rgba(6, 43, 89, .10);

            box-shadow:
                0 35px 80px rgba(20, 35, 55, .15),
                0 10px 35px rgba(20, 35, 55, .07);
        }


        /* =========================================================
           LEFT PANEL
        ========================================================= */

        .login-brand {
            position: relative;

            overflow: hidden;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

            padding: 58px;

            color: #ffffff;

            background:
                radial-gradient(
                    circle at 18% 12%,
                    rgba(8, 121, 209, .72),
                    transparent 33%
                ),

                linear-gradient(
                    145deg,
                    #041b36 0%,
                    #063f83 57%,
                    #0754a6 100%
                );
        }


        /* Lingkaran besar kiri */

        .login-brand::before {
            content: "";

            position: absolute;

            width: 410px;
            height: 410px;

            right: -185px;
            top: -110px;

            border-radius: 50%;

            border: 55px solid rgba(255,255,255,.045);

            transform: rotate(15deg);
        }


        /* Lingkaran bawah */

        .login-brand::after {
            content: "";

            position: absolute;

            width: 280px;
            height: 280px;

            left: -155px;
            bottom: -145px;

            border-radius: 50%;

            border: 34px solid rgba(255,121,0,.12);
        }


        .brand-content {
            position: relative;

            z-index: 3;
        }


        /* =========================================================
           LOGO
        ========================================================= */

        .brand-logo {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            min-width: 160px;
            min-height: 58px;

            padding: 10px 20px;

            border-radius: 13px;

            background: #ffffff;

            color: #0754a6;

            font-size: 21px;

            font-weight: 800;

            letter-spacing: -.7px;

            box-shadow:
                0 10px 25px rgba(0,0,0,.14);
        }


        .brand-logo span {
            color: #ff7900;

            margin-left: 5px;
        }


        /* =========================================================
           BADGE
        ========================================================= */

        .brand-tag {
            display: inline-flex;

            align-items: center;

            margin-top: 48px;

            padding: 8px 14px;

            border-radius: 50px;

            background: rgba(255,255,255,.09);

            border: 1px solid rgba(255,255,255,.18);

            color: rgba(255,255,255,.94);

            font-size: 10px;

            font-weight: 800;

            letter-spacing: 1.2px;

            text-transform: uppercase;

            backdrop-filter: blur(5px);
        }


        .brand-tag::before {
            content: "";

            width: 6px;
            height: 6px;

            margin-right: 8px;

            border-radius: 50%;

            background: #ff7900;

            box-shadow: 0 0 8px rgba(255,121,0,.8);
        }


        /* =========================================================
           TITLE
        ========================================================= */

        .brand-title {
            margin: 20px 0 17px;

            color: #ffffff;

            font-size: 41px;

            line-height: 1.10;

            font-weight: 800;

            letter-spacing: -1.8px;
        }


        .brand-title span {
            color: #ff7900;
        }


        .brand-description {
            max-width: 410px;

            margin: 0;

            color: rgba(255,255,255,.75);

            font-size: 13px;

            line-height: 1.8;
        }


        /* =========================================================
           BRAND FOOTER
        ========================================================= */

        .brand-footer {
            position: relative;

            z-index: 3;

            display: flex;

            align-items: center;

            gap: 9px;

            color: rgba(255,255,255,.64);

            font-size: 11px;

            font-weight: 500;
        }


        .brand-footer-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: #ff7900;

            box-shadow:
                0 0 12px rgba(255,121,0,.85);
        }


        /* =========================================================
           RIGHT PANEL
        ========================================================= */

        .login-form-panel {
            position: relative;

            display: flex;

            align-items: center;

            padding: 55px 62px;

            background:
                linear-gradient(
                    145deg,
                    #ffffff 0%,
                    #fffdf9 100%
                );
        }


        /* garis orange kecil */

        .login-form-panel::before {
            content: "";

            position: absolute;

            top: 0;
            right: 0;

            width: 100%;
            height: 4px;

            background:
                linear-gradient(
                    90deg,
                    #063f83,
                    #0879d1,
                    #ff7900
                );
        }


        .login-form {
            width: 100%;

            max-width: 410px;

            margin: auto;
        }


        /* =========================================================
           HEADING
        ========================================================= */

        .login-heading {
            margin-bottom: 32px;
        }


        .login-heading .small-title {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            margin-bottom: 12px;

            color: #ff7900;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: 1.8px;

            text-transform: uppercase;
        }


        .login-heading .small-title::before {
            content: "";

            width: 18px;
            height: 2px;

            background: #ff7900;

            border-radius: 10px;
        }


        .login-heading h1 {
            margin: 0 0 9px;

            color: #062b59;

            font-size: 31px;

            line-height: 1.2;

            font-weight: 800;

            letter-spacing: -1px;
        }


        .login-heading p {
            margin: 0;

            color: #7a899d;

            font-size: 12px;

            line-height: 1.7;
        }


        /* =========================================================
           ERROR
        ========================================================= */

        .login-error {
            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-bottom: 20px;

            padding: 12px 14px;

            border-radius: 11px;

            background: #fff5f2;

            border: 1px solid #ffd9d1;

            color: #b42318;

            font-size: 12px;

            line-height: 1.5;
        }


        .error-icon {
            width: 20px;
            height: 20px;

            flex: 0 0 20px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #ff6b4a;

            color: white;

            font-size: 11px;

            font-weight: 800;
        }


        /* =========================================================
           FORM
        ========================================================= */

        .form-group {
            margin-bottom: 19px;
        }


        .form-label {
            display: block;

            margin-bottom: 8px;

            color: #183b62;

            font-size: 11px;

            font-weight: 800;
        }


        /* =========================================================
           INPUT
        ========================================================= */

        .input-wrapper {
            position: relative;
        }


        .input-icon {
            position: absolute;

            left: 16px;
            top: 50%;

            transform: translateY(-50%);

            color: #8b9aab;

            font-size: 14px;

            pointer-events: none;

            z-index: 2;
        }


        .login-input {
            width: 100%;

            height: 52px;

            padding: 0 16px 0 45px;

            border: 1px solid #d9e1ea;

            border-radius: 11px;

            outline: none;

            background: #f9fafc;

            color: #102a43;

            font-family: inherit;

            font-size: 12px;

            transition:
                .2s ease;
        }


        .login-input:hover {
            background: #ffffff;

            border-color: #b7c5d5;
        }


        .login-input:focus {
            background: #ffffff;

            border-color: #0879d1;

            box-shadow:
                0 0 0 4px rgba(8,121,209,.08);
        }


        .login-input::placeholder {
            color: #a0acba;
        }


        /* =========================================================
           REMEMBER
        ========================================================= */

        .remember-row {
            display: flex;

            align-items: center;

            margin: 4px 0 25px;
        }


        .remember-label {
            display: flex;

            align-items: center;

            gap: 8px;

            color: #718096;

            font-size: 11px;

            cursor: pointer;
        }


        .remember-label input {
            width: 15px;
            height: 15px;

            margin: 0;

            accent-color: #0754a6;

            cursor: pointer;
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================= */

        .login-button {
            position: relative;

            overflow: hidden;

            width: 100%;

            height: 52px;

            border: none;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #ff7900 0%,
                    #ff6900 50%,
                    #ec5900 100%
                );

            color: #ffffff;

            font-family: inherit;

            font-size: 12px;

            font-weight: 800;

            letter-spacing: .2px;

            cursor: pointer;

            box-shadow:
                0 10px 24px rgba(255,121,0,.20);

            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }


        .login-button::before {
            content: "";

            position: absolute;

            top: 0;
            left: -120%;

            width: 75%;
            height: 100%;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,255,255,.25),
                    transparent
                );

            transform: skewX(-20deg);

            transition: left .6s ease;
        }


        .login-button:hover {
            transform: translateY(-2px);

            box-shadow:
                0 14px 30px rgba(255,121,0,.28);
        }


        .login-button:hover::before {
            left: 140%;
        }


        .login-button:active {
            transform: translateY(0);
        }


        /* =========================================================
           SECURITY
        ========================================================= */

        .login-security {
            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            margin-top: 23px;

            color: #9aa6b5;

            font-size: 9px;

            font-weight: 500;
        }


        .security-dot {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #1aae73;

            box-shadow:
                0 0 7px rgba(26,174,115,.4);
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 850px) {

            .login-page {
                padding: 20px;
            }


            .login-container {
                max-width: 550px;

                grid-template-columns: 1fr;
            }


            .login-brand {
                min-height: 350px;

                padding: 42px;
            }


            .brand-tag {
                margin-top: 30px;
            }


            .brand-title {
                font-size: 33px;
            }


            .login-form-panel {
                padding: 45px 40px;
            }
        }


        @media (max-width: 500px) {

            .login-page {
                padding: 12px;
            }


            .login-container {
                border-radius: 20px;
            }


            .login-brand {
                min-height: 300px;

                padding: 30px;
            }


            .brand-logo {
                min-width: 135px;

                min-height: 50px;

                font-size: 18px;
            }


            .brand-title {
                font-size: 28px;
            }


            .brand-description {
                font-size: 12px;
            }


            .login-form-panel {
                padding: 35px 25px;
            }


            .login-heading h1 {
                font-size: 27px;
            }

        }


        /* =========================================================
           LATAR FOTO · blur kebiruan + kaca (glassmorphism)
        ========================================================= */

        body {
            background: #08213f;
        }

        .login-page {
            background: #08213f;
            isolation: isolate;
        }

        /* Foto latar, diburamkan */
        .login-page::before {
            content: "";
            position: absolute;
            inset: -40px;
            z-index: 0;
            background: url('{{ asset('images/bg-login.jpg') }}') center / cover no-repeat;
            filter: blur(2px) saturate(1.2);
            transform: scale(1.02);
        }

        /* Lapisan biru + semburat oranye di atas foto */
        .login-page::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(900px 520px at 8% 6%, rgba(8, 121, 209, .40), transparent 62%),
                radial-gradient(760px 460px at 96% 96%, rgba(255, 121, 0, .24), transparent 62%),
                linear-gradient(135deg, rgba(3, 26, 53, .52) 0%, rgba(7, 84, 166, .34) 52%, rgba(3, 26, 53, .50) 100%);
            pointer-events: none;
        }

        /* Hiasan lama dimatikan; diganti dua cahaya yang melayang pelan */
        .shape-three,
        .shape-four,
        .curve-one,
        .curve-two,
        .dot {
            display: none;
        }

        .shape-one,
        .shape-two {
            z-index: 2;
            border: 0;
            filter: blur(14px);
            animation: login-melayang 14s ease-in-out infinite alternate;
        }

        .shape-one {
            width: 420px;
            height: 420px;
            top: -140px;
            left: -120px;
            background: radial-gradient(circle, rgba(255, 121, 0, .50), transparent 68%);
        }

        .shape-two {
            width: 520px;
            height: 520px;
            right: -180px;
            bottom: -200px;
            background: radial-gradient(circle, rgba(40, 196, 238, .45), transparent 68%);
            animation-delay: -6s;
        }

        @keyframes login-melayang {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(34px, 26px) scale(1.12); }
        }

        /* Kartu login berbahan kaca */
        .login-container {
            background: rgba(255, 255, 255, .10);
            -webkit-backdrop-filter: blur(20px) saturate(1.3);
                    backdrop-filter: blur(20px) saturate(1.3);
            border: 1px solid rgba(255, 255, 255, .30);
            box-shadow:
                0 40px 90px rgba(2, 16, 36, .55),
                0 10px 30px rgba(2, 16, 36, .30),
                inset 0 1px 0 rgba(255, 255, 255, .35);
            animation: login-masuk .8s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes login-masuk {
            from { opacity: 0; transform: translateY(26px) scale(.985); }
            to   { opacity: 1; transform: none; }
        }

        /* Panel kiri: biru tembus pandang dengan cahaya oranye di sudut */
        .login-brand {
            background:
                radial-gradient(520px 320px at 0% 100%, rgba(255, 121, 0, .28), transparent 65%),
                radial-gradient(circle at 18% 12%, rgba(8, 121, 209, .55), transparent 40%),
                linear-gradient(145deg, rgba(4, 27, 54, .84) 0%, rgba(6, 63, 131, .74) 57%, rgba(7, 84, 166, .64) 100%);
        }

        /* Panel kanan: putih kaca agar formulir tetap mudah dibaca */
        .login-form-panel {
            background: linear-gradient(145deg, rgba(255, 255, 255, .92) 0%, rgba(246, 250, 255, .88) 100%);
            -webkit-backdrop-filter: blur(14px);
                    backdrop-filter: blur(14px);
        }

        @media (prefers-reduced-motion: reduce) {
            .shape-one,
            .shape-two,
            .login-container { animation: none; }
        }


        /* =========================================================
           KARTU LEBIH KECIL + LOGO GAMBAR
        ========================================================= */

        .login-page {
            padding: 32px;
        }

        .login-container {
            max-width: 880px;
            min-height: 500px;
            border-radius: 24px;
            background: rgba(255, 255, 255, .08);
        }

        .login-brand {
            padding: 40px 42px;
            background:
                radial-gradient(520px 320px at 0% 100%, rgba(255, 121, 0, .26), transparent 65%),
                radial-gradient(circle at 18% 12%, rgba(8, 121, 209, .48), transparent 40%),
                linear-gradient(145deg, rgba(4, 27, 54, .76) 0%, rgba(6, 63, 131, .64) 57%, rgba(7, 84, 166, .52) 100%);
        }

        .login-form-panel {
            padding: 40px 44px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .93) 0%, rgba(246, 250, 255, .90) 100%);
        }

        .brand-title {
            font-size: 31px;
        }

        /* Logo Bank Sumut di atas pelat putih, dengan kilau yang menyapu pelan */
        .brand-logo {
            position: relative;
            overflow: hidden;
            min-width: 0;
            min-height: 0;
            padding: 12px 22px;
            border-radius: 16px;
            background: rgba(255, 255, 255, .97);
            border-bottom: 3px solid #ff7900;
            box-shadow:
                0 14px 30px rgba(2, 16, 36, .35),
                0 0 0 1px rgba(255, 255, 255, .5);
        }

        .brand-logo img {
            display: block;
            width: auto;
            height: 52px;
        }

        .brand-logo::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .85), transparent);
            transform: skewX(-18deg);
            animation: login-kilau 5.5s ease-in-out 1.2s infinite;
            pointer-events: none;
        }

        @keyframes login-kilau {
            0%, 55% { left: -60%; }
            100%    { left: 130%; }
        }

        @media (max-width: 850px) {
            .login-page { padding: 18px; }
            .login-brand { padding: 30px 28px; }
            .login-form-panel { padding: 32px 28px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-logo::after { animation: none; display: none; }
        }

    </style>
</head>


<body>

<div class="login-page">

    <!-- BACKGROUND ORNAMEN -->

    <div class="shape shape-one"></div>

    <div class="shape shape-two"></div>

    <div class="shape shape-three"></div>

    <div class="shape shape-four"></div>

    <div class="curve-one"></div>

    <div class="curve-two"></div>

    <div class="dot dot-1"></div>
    <div class="dot dot-2"></div>
    <div class="dot dot-3"></div>
    <div class="dot dot-4"></div>


    <!-- LOGIN CONTAINER -->

    <div class="login-container">


        <!-- ================================================
             PANEL KIRI
        ================================================= -->

        <section class="login-brand">

            <div class="brand-content">


                <!-- LOGO -->

                <div class="brand-logo">

                    <img src="{{ asset('images/logo.png') }}" alt="Bank Sumut">

                </div>


                <!-- DIVISI -->

                <div class="brand-tag">

                    Divisi Audit Internal

                </div>


                <!-- JUDUL -->

                <h2 class="brand-title">

                    Portal Kinerja

                    <br>

                    dan <span>Mutu Audit</span>

                </h2>


                <!-- DESKRIPSI -->

                <p class="brand-description">

                    Sistem informasi untuk mendukung pemantauan
                    kinerja, mutu, dan aktivitas audit secara
                    terstruktur dalam lingkungan kerja Bank Sumut.

                </p>

            </div>


            <!-- FOOTER -->

            <div class="brand-footer">

                <span class="brand-footer-dot"></span>

                Sistem Monitoring Internal

            </div>

        </section>



        <!-- ================================================
             PANEL KANAN
        ================================================= -->

        <section class="login-form-panel">

            <div class="login-form">


                <!-- HEADING -->

                <div class="login-heading">

                    <span class="small-title">
                        Portal Audit
                    </span>


                    <h1>
                        Selamat Datang
                    </h1>


                    <p>
                        Silakan masuk untuk mengakses
                        Portal Kinerja dan Mutu Audit.
                    </p>

                </div>


                <!-- ERROR -->

                @if ($errors->any())

                    <div
                        class="login-error"
                        role="alert"
                    >

                        <span class="error-icon">
                            !
                        </span>

                        <span>
                            {{ $errors->first() }}
                        </span>

                    </div>

                @endif


                <!-- FORM -->

                <form
                    method="POST"
                    action="{{ route('login.store') }}"
                >

                    @csrf


                    <!-- USERNAME -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="username"
                        >
                            ID Pengguna
                        </label>


                        <div class="input-wrapper">

                            <span class="input-icon">
                                👤
                            </span>


                            <input
                                id="username"
                                class="login-input"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan ID pengguna"
                                required
                                autofocus
                                autocomplete="username"
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="password"
                        >
                            Kata Sandi
                        </label>


                        <div class="input-wrapper">

                            <span class="input-icon">
                                🔒
                            </span>


                            <input
                                id="password"
                                class="login-input"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                            >

                        </div>

                    </div>


                    <!-- REMEMBER -->

                    <div class="remember-row">

                        <label class="remember-label">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >

                            <span>
                                Ingat saya
                            </span>

                        </label>

                    </div>


                    <!-- BUTTON -->

                    <button
                        class="login-button"
                        type="submit"
                    >

                        Masuk ke Portal

                    </button>

                </form>


                <!-- SECURITY -->

                <div class="login-security">

                    <span class="security-dot"></span>

                    Secure Internal Portal

                </div>

            </div>

        </section>

    </div>

</div>

</body>
</html>