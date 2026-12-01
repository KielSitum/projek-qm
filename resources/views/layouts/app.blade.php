```blade
<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Portal Kinerja dan Mutu Audit')
    </title>

    {{-- =========================================================
         FONT
    ========================================================== --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    {{-- =========================================================
         CSS APLIKASI
    ========================================================== --}}

    <link
        rel="stylesheet"
        href="{{ asset('css/portal-audit.css') }}"
    >

    <style>

        /* =========================================================
           RESET
        ========================================================== */

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;

            width: 100%;
            min-height: 100vh;

            overflow-x: hidden;

            font-family:
                'Plus Jakarta Sans',
                Arial,
                sans-serif;

            background: #f3f7fb;

            color: #1e293b;
        }

        button,
        input,
        select,
        textarea {
            font-family:
                'Plus Jakarta Sans',
                Arial,
                sans-serif;
        }


        /* =========================================================
           APP
        ========================================================== */

        #qa-sumut-app {
            width: 100%;
            min-height: 100vh;
        }

        #qa-sumut-app .window {
            width: 100%;
            min-height: 100vh;
        }


        /* =========================================================
           HEADER
        ========================================================== */

        #qa-sumut-app .brand {

            position: relative;
            z-index: 1000;

            width: 100%;
            height: 60px;
            min-height: 60px;

            display: flex;
            align-items: center;

            padding: 0 20px;

            background:
                linear-gradient(
                    135deg,
                    #062b59 0%,
                    #073e7d 55%,
                    #062b59 100%
                );

            border-bottom: 3px solid #ff7900;

            color: #ffffff;
        }


        #qa-sumut-app .brand > strong {

            color: #ffffff;

            font-size: 16px;
            font-weight: 800;

            letter-spacing: -.3px;

            line-height: 1;

            white-space: nowrap;
        }


        #qa-sumut-app .brand .demo {

            margin-left: auto;

            display: flex;
            align-items: center;

            color: rgba(255,255,255,.85);

            font-size: 11px;
            font-weight: 500;

            white-space: nowrap;
        }


        #qa-sumut-app .brand .btn {

            margin-left: 9px;

            padding: 7px 13px;

            border: 0;
            border-radius: 7px;

            background: #ffffff;

            color: #0754a6;

            font-size: 11px;
            font-weight: 700;

            cursor: pointer;

            transition: .2s ease;
        }


        #qa-sumut-app .brand .btn:hover {

            background: #fff0e1;

            color: #d66c00;
        }


        /* =========================================================
           LAYOUT UTAMA
        ========================================================== */

        #qa-sumut-app .layout {

            position: relative;

            display: flex;

            width: 100%;

            min-height:
                calc(100vh - 60px);

            align-items: stretch;

            background: #f3f7fb;
        }


        /* =========================================================
           SIDEBAR
           
           PENTING:
           SIDEBAR SEKARANG SELALU PENUH TINGGI
        ========================================================== */

        #qa-sumut-app .layout > aside {

            position: sticky !important;

            top: 60px !important;

            align-self: flex-start !important;

            flex: 0 0 276px !important;

            width: 276px !important;

            min-width: 276px !important;

            max-width: 276px !important;

            height:
                calc(100vh - 60px) !important;

            min-height:
                calc(100vh - 60px) !important;

            max-height:
                calc(100vh - 60px) !important;

            overflow: hidden !important;

            margin: 0 !important;

            padding: 0 !important;

            background:
                linear-gradient(
                    180deg,
                    #075aaa 0%,
                    #07519c 42%,
                    #064680 100%
                ) !important;

            border-right:
                1px solid rgba(255,255,255,.12) !important;

            box-shadow:
                7px 0 24px rgba(3,26,53,.12) !important;

            z-index: 100 !important;
        }


        /* =========================================================
           DEKORASI SIDEBAR
        ========================================================== */

        #qa-sumut-app .layout > aside::before {

            content: "";

            position: absolute;

            width: 390px;
            height: 390px;

            right: -285px;
            top: 170px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.035);

            pointer-events: none;

            z-index: 0;
        }


        #qa-sumut-app .layout > aside::after {

            content: "";

            position: absolute;

            width: 330px;
            height: 330px;

            left: -245px;
            bottom: 80px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.025);

            pointer-events: none;

            z-index: 0;
        }


        /* =========================================================
           LOGO BANK SUMUT
           
           FULL PUTIH
        ========================================================== */

        #qa-sumut-app .sidebar-logo {

            position: relative !important;

            z-index: 20 !important;

            width: 100% !important;

            height: 110px !important;

            min-height: 110px !important;

            max-height: 110px !important;

            display: flex !important;

            flex-direction: column !important;

            justify-content: center !important;

            padding:
                14px 22px 12px !important;

            margin: 0 !important;

            background: #ffffff !important;

            border: 0 !important;

            border-bottom:
                3px solid #ff7900 !important;

            overflow: hidden !important;
        }


        /* HILANGKAN SEMUA DEKORASI DI AREA PUTIH */

        #qa-sumut-app .sidebar-logo::before,
        #qa-sumut-app .sidebar-logo::after {

            content: none !important;

            display: none !important;
        }


        /* =========================================================
           LOGO
        ========================================================== */

        #qa-sumut-app .bank-logo {

            position: relative;

            z-index: 5;

            display: flex;

            align-items: center;

            gap: 10px;

            height: 35px;

            margin: 0;
        }


        #qa-sumut-app .bank-symbol {

            position: relative;

            width: 27px;
            height: 19px;

            flex: 0 0 27px;

            transform: rotate(-12deg);
        }


        #qa-sumut-app .bank-symbol::before {

            content: "";

            position: absolute;

            left: 0;
            top: 2px;

            width: 27px;
            height: 15px;

            border: 2px solid #df8a19;

            border-left-color: transparent;

            border-radius: 50%;
        }


        #qa-sumut-app .bank-symbol::after {

            content: "";

            position: absolute;

            left: 3px;
            top: 3px;

            width: 21px;
            height: 12px;

            border: 2px solid #0754a6;

            border-right-color: transparent;

            border-radius: 50%;
        }


        #qa-sumut-app .bank-name {

            display: flex;

            align-items: baseline;

            gap: 3px;

            line-height: 1;

            white-space: nowrap;

            letter-spacing: -.6px;
        }


        #qa-sumut-app .bank-name .bank-orange {

            color: #df7d12;

            font-size: 18px;

            font-weight: 800;
        }


        #qa-sumut-app .bank-name .bank-blue {

            color: #0754a6;

            font-size: 18px;

            font-weight: 900;
        }


        #qa-sumut-app .division-name {

            position: relative;

            z-index: 5;

            margin-left: 37px;

            margin-top: 7px;

            color: #7a8795;

            font-size: 8.5px;

            font-weight: 800;

            letter-spacing: 1.25px;

            line-height: 1;

            white-space: nowrap;
        }


        /* =========================================================
           AREA MENU
        ========================================================== */

        #qa-sumut-app .sidebar-menu-area {

            position: relative;

            z-index: 10;

            width: 100%;

            height:
                calc(100% - 110px) !important;

            min-height:
                calc(100% - 110px) !important;

            padding:
                21px 12px 92px !important;

            margin: 0 !important;

            overflow-y: auto !important;

            overflow-x: hidden !important;
        }


        #qa-sumut-app .sidebar-menu-area::-webkit-scrollbar {

            width: 4px;
        }


        #qa-sumut-app .sidebar-menu-area::-webkit-scrollbar-track {

            background: transparent;
        }


        #qa-sumut-app .sidebar-menu-area::-webkit-scrollbar-thumb {

            background:
                rgba(255,121,0,.55);

            border-radius: 10px;
        }


        /* =========================================================
           JUDUL SECTION MENU
        ========================================================== */

        #qa-sumut-app .menu-section-title {

            margin:
                0 8px 9px !important;

            color:
                rgba(255,255,255,.62) !important;

            font-size:
                9px !important;

            font-weight:
                800 !important;

            letter-spacing:
                1.2px !important;

            line-height:
                1.2 !important;

            text-transform:
                uppercase !important;
        }


        #qa-sumut-app .menu-section-title:not(:first-child) {

            margin-top:
                21px !important;
        }


        /* =========================================================
           MENU
        ========================================================== */

        #qa-sumut-app .layout > aside a {

            position: relative !important;

            z-index: 20 !important;

            display: flex !important;

            align-items: center !important;

            width: 100% !important;

            min-height: 46px !important;

            margin:
                0 0 4px !important;

            padding:
                8px 11px !important;

            border:
                1px solid transparent !important;

            border-radius:
                9px !important;

            background:
                transparent !important;

            color:
                rgba(255,255,255,.92) !important;

            text-decoration:
                none !important;

            font-size:
                11.5px !important;

            font-weight:
                600 !important;

            line-height:
                1.35 !important;

            transition:
                all .2s ease !important;
        }


        #qa-sumut-app .menu-icon {

            width:
                29px;

            min-width:
                29px;

            height:
                29px;

            display:
                inline-flex;

            align-items:
                center;

            justify-content:
                center;

            margin-right:
                7px;

            color:
                rgba(255,255,255,.78);

            font-size:
                13px;
        }


        #qa-sumut-app .menu-label {

            display: block;

            flex: 1;

            min-width: 0;
        }


        /* =========================================================
           GARIS ORANGE
        ========================================================== */

        #qa-sumut-app .layout > aside a::before {

            content: "";

            position: absolute;

            left: 0;

            top: 8px;

            bottom: 8px;

            width: 0;

            background: #ff7900;

            border-radius:
                0 5px 5px 0;

            box-shadow:
                0 0 10px rgba(255,121,0,.55);

            transition: .2s ease;
        }


        #qa-sumut-app .layout > aside a:hover {

            background:
                rgba(255,255,255,.09) !important;

            color:
                #ffffff !important;

            transform:
                translateX(2px);
        }


        #qa-sumut-app .layout > aside a:hover::before {

            width: 3px;
        }


        #qa-sumut-app .layout > aside a:hover .menu-icon {

            color:
                #ffb267;
        }


        /* =========================================================
           MENU AKTIF
        ========================================================== */

        #qa-sumut-app .layout > aside a[aria-current="page"] {

            background:
                linear-gradient(
                    90deg,
                    #ff7900 0%,
                    #ff7900 70%,
                    #ff8d20 100%
                ) !important;

            color:
                #ffffff !important;

            font-weight:
                800 !important;

            border:
                1px solid rgba(255,205,150,.45) !important;

            box-shadow:
                0 7px 18px rgba(255,121,0,.28) !important;

            transform:
                none !important;
        }


        #qa-sumut-app .layout > aside a[aria-current="page"]::before {

            width: 0 !important;
        }


        #qa-sumut-app .layout > aside a[aria-current="page"] .menu-icon {

            color:
                #ffffff !important;
        }


        /* =========================================================
           PROFILE BAWAH SIDEBAR
        ========================================================== */

        #qa-sumut-app .sidebar-user {

            position: absolute !important;

            z-index: 100 !important;

            left: 12px !important;

            right: 12px !important;

            bottom: 13px !important;

            width:
                calc(100% - 24px) !important;

            min-height: 64px !important;

            display: flex !important;

            align-items: center !important;

            padding:
                8px 10px !important;

            border:
                1px solid rgba(255,255,255,.20) !important;

            border-radius:
                13px !important;

            background:
                rgba(255,255,255,.10) !important;

            box-shadow:
                0 8px 20px rgba(0,0,0,.14) !important;

            backdrop-filter:
                blur(5px);
        }


        #qa-sumut-app .sidebar-user-avatar {

            width: 38px !important;

            min-width: 38px !important;

            height: 38px !important;

            display: flex !important;

            align-items: center !important;

            justify-content: center !important;

            margin-right: 9px !important;

            border-radius: 50% !important;

            background: #ffffff !important;

            color: #0754a6 !important;

            font-size: 13px !important;

            font-weight: 900 !important;
        }


        #qa-sumut-app .sidebar-user-info {

            min-width: 0 !important;

            flex: 1 !important;
        }


        #qa-sumut-app .sidebar-user-name {

            color: #ffffff !important;

            font-size: 10.5px !important;

            font-weight: 800 !important;

            line-height: 1.3 !important;

            white-space: nowrap !important;

            overflow: hidden !important;

            text-overflow: ellipsis !important;
        }


        #qa-sumut-app .sidebar-user-role {

            margin-top: 3px !important;

            color:
                rgba(255,255,255,.58) !important;

            font-size: 7.5px !important;

            font-weight: 700 !important;

            letter-spacing: .7px !important;

            line-height: 1.2 !important;

            text-transform: uppercase !important;
        }


        #qa-sumut-app .sidebar-power {

            width: 28px !important;

            height: 28px !important;

            display: flex !important;

            align-items: center !important;

            justify-content: center !important;

            color:
                rgba(255,255,255,.70) !important;

            font-size: 15px !important;
        }


        /* =========================================================
           MAIN CONTENT
           
           DIBERI JARAK DARI SIDEBAR
        ========================================================== */

        #qa-sumut-app .layout > main {

            position: relative !important;

            flex:
                1 1 0% !important;

            width:
                auto !important;

            min-width:
                0 !important;

            max-width:
                none !important;

            margin:
                0 !important;

            padding:
                28px 30px 50px 32px !important;

            background:
                #f3f7fb !important;

            overflow-x:
                hidden !important;

            overflow-y:
                visible !important;

            box-sizing:
                border-box !important;
        }


        /* =========================================================
           JUDUL HALAMAN
        ========================================================== */

        #qa-sumut-app .page-hero {

            position:
                relative;

            width:
                100%;

            min-height:
                195px;

            margin:
                0 0 24px;

            padding:
                32px 40px;

            overflow:
                hidden;

            border-radius:
                16px;

            background:
                linear-gradient(
                    115deg,
                    #17233b 0%,
                    #062b59 45%,
                    #0754a6 100%
                );

            border-top:
                4px solid #ff7900;

            box-shadow:
                0 10px 25px rgba(6,43,89,.12);
        }


        #qa-sumut-app .page-hero::before {

            content: "";

            position: absolute;

            width: 300px;
            height: 300px;

            left: -110px;
            bottom: -215px;

            border-radius: 50%;

            border:
                34px solid rgba(255,121,0,.16);

            pointer-events: none;
        }


        #qa-sumut-app .page-hero::after {

            content: "";

            position: absolute;

            width: 350px;
            height: 350px;

            right: -190px;
            top: -240px;

            border-radius: 50%;

            border:
                40px solid rgba(53,183,255,.09);

            pointer-events: none;
        }


        #qa-sumut-app .page-hero-content {

            position:
                relative;

            z-index:
                5;

            max-width:
                850px;
        }


        #qa-sumut-app .page-hero-label {

            display:
                inline-flex;

            align-items:
                center;

            gap:
                8px;

            margin-bottom:
                13px;

            padding:
                7px 13px;

            border-radius:
                30px;

            color:
                #ffb56d;

            background:
                rgba(255,121,0,.10);

            border:
                1px solid rgba(255,121,0,.40);

            font-size:
                9px;

            font-weight:
                800;

            letter-spacing:
                1px;

            text-transform:
                uppercase;
        }


        #qa-sumut-app .page-hero-label::before {

            content: "";

            width: 7px;
            height: 7px;

            border-radius: 50%;

            background:
                #ff7900;
        }


        #qa-sumut-app .page-hero h1 {

            margin:
                0 0 9px;

            color:
                #ffffff;

            font-size:
                31px;

            font-weight:
                800;

            line-height:
                1.15;

            letter-spacing:
                -.7px;
        }


        #qa-sumut-app .page-hero p {

            margin:
                0;

            max-width:
                820px;

            color:
                rgba(255,255,255,.80);

            font-size:
                12.5px;

            font-weight:
                500;

            line-height:
                1.65;
        }


        #qa-sumut-app .page-hero-accent {

            position:
                absolute;

            left:
                40px;

            bottom:
                16px;

            width:
                82px;

            height:
                4px;

            border-radius:
                10px;

            background:
                linear-gradient(
                    90deg,
                    #ff7900,
                    #ffad63
                );
        }


        /* =========================================================
           TOAST
        ========================================================== */

        #qa-sumut-app .toast {

            position: fixed;

            top: 75px;
            right: 25px;

            z-index: 9999;

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 12px 15px;

            border-radius: 10px;

            background: #ffffff;

            box-shadow:
                0 12px 35px rgba(0,0,0,.15);

            font-size: 12px;

            font-weight: 600;
        }


        #qa-sumut-app .toast-icon {

            color: #ffffff;

            width: 24px;
            height: 24px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #16a36b;
        }


        #qa-sumut-app .toast button {

            border: 0;

            background: transparent;

            font-size: 18px;

            cursor: pointer;

            color: #64748b;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================== */

        @media (max-width: 1100px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    260px !important;

                width:
                    260px !important;

                min-width:
                    260px !important;

                max-width:
                    260px !important;
            }


            #qa-sumut-app .layout > main {

                padding:
                    22px 22px 40px 24px !important;
            }
        }


        @media (max-width: 850px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    245px !important;

                width:
                    245px !important;

                min-width:
                    245px !important;

                max-width:
                    245px !important;
            }


            #qa-sumut-app .bank-name .bank-orange,
            #qa-sumut-app .bank-name .bank-blue {

                font-size:
                    16px;
            }


            #qa-sumut-app .layout > aside a {

                font-size:
                    11px !important;
            }
        }


        @media (max-width: 700px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    225px !important;

                width:
                    225px !important;

                min-width:
                    225px !important;

                max-width:
                    225px !important;
            }


            #qa-sumut-app .brand {

                padding:
                    0 15px;
            }


            #qa-sumut-app .brand > strong {

                font-size:
                    14px;
            }


            #qa-sumut-app .layout > main {

                padding:
                    18px !important;
            }
        }


        @media (max-width: 550px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    210px !important;

                width:
                    210px !important;

                min-width:
                    210px !important;

                max-width:
                    210px !important;
            }


            #qa-sumut-app .sidebar-logo {

                padding-left:
                    14px !important;

                padding-right:
                    14px !important;
            }


            #qa-sumut-app .bank-name .bank-orange,
            #qa-sumut-app .bank-name .bank-blue {

                font-size:
                    14px;
            }


            #qa-sumut-app .division-name {

                margin-left:
                    34px;

                font-size:
                    7px;
            }


            #qa-sumut-app .layout > aside a {

                font-size:
                    10px !important;
            }
        }

    </style>

</head>


<body>


@php

    /* =========================================================
       MENU
    ========================================================== */

    $menu = [

        [
            'dashboard',
            'Executive Summary',
            'fa-solid fa-chart-line'
        ],

        [
            'kompetensi-auditor.index',
            'Kompetensi Auditor',
            'fa-solid fa-user-tie'
        ],

        [
            'pkat.index',
            'PKAT & Audit Rating',
            'fa-solid fa-clipboard-check'
        ],

        [
            'tindak-lanjut.index',
            'GAP Tindak Lanjut',
            'fa-solid fa-rotate'
        ],

        [
            'analisis-temuan.index',
            'Analisis Temuan',
            'fa-solid fa-layer-group'
        ],

        [
            'library-laporan.index',
            'Library Laporan',
            'fa-solid fa-file-lines'
        ],

        [
            'perjalanan-dinas.index',
            'Realisasi Anggaran Perjalanan Dinas',
            'fa-solid fa-route'
        ],

        [
            'pelatihan.index',
            'Pelatihan dan Sertifikasi',
            'fa-solid fa-graduation-cap'
        ],

    ];


    /* =========================================================
       META
    ========================================================== */

    $metaDefault =

        'Divisi Audit Internal · '

        . config('audit.label_periode')

        . ' · Posisi '

        . \Illuminate\Support\Carbon::parse(
            config('audit.periode_selesai')
        )
        ->locale('id')
        ->translatedFormat('j F');


    /* =========================================================
       USER
    ========================================================== */

    $user = auth()->user();


    /* =========================================================
       FILTER MENU
    ========================================================== */

    if (! $user->isPindiv()) {

        $menu = array_values(

            array_filter(

                $menu,

                fn ($m) =>
                    $m[0] !== 'perjalanan-dinas.index'

            )

        );

    }


    /* =========================================================
       JUDUL HALAMAN
    ========================================================== */

    $judulHalaman =

        collect($menu)

            ->first(

                fn ($m) =>

                    request()->routeIs($m[0])

                    ||

                    request()->routeIs(
                        explode('.', $m[0])[0] . '.*'
                    )

            )[1]

            ??

            'Portal Kinerja dan Mutu Audit';


    /* =========================================================
       DESKRIPSI HALAMAN
    ========================================================== */

    $deskripsiHalaman = [

        'Executive Summary' =>
            'Ringkasan kinerja, mutu audit, tindak lanjut, dan pemantauan aktivitas audit secara terintegrasi.',

        'Kompetensi Auditor' =>
            'Pemantauan kompetensi, penilaian, dan perkembangan kinerja auditor secara terstruktur.',

        'PKAT & Audit Rating' =>
            'Pemantauan Program Kerja Audit Tahunan dan hasil penilaian audit secara terintegrasi.',

        'GAP Tindak Lanjut' =>
            'Pemantauan perkembangan tindak lanjut hasil audit dan identifikasi gap penyelesaiannya.',

        'Analisis Temuan' =>
            'Analisis temuan audit untuk membantu pemantauan pola, kategori, dan prioritas perbaikan.',

        'Library Laporan' =>
            'Pusat penyimpanan dan pengelolaan laporan audit serta dokumen pendukung secara terstruktur.',

        'Realisasi Anggaran Perjalanan Dinas' =>
            'Pemantauan realisasi anggaran perjalanan dinas dalam mendukung kegiatan audit internal.',

        'Pelatihan dan Sertifikasi' =>
            'Pemantauan kegiatan pelatihan, sertifikasi, dan pengembangan kompetensi auditor.',

    ];


    $deskripsiHalamanAktif =

        $deskripsiHalaman[$judulHalaman]

        ??

        'Portal informasi dan pemantauan kegiatan Divisi Audit Internal.';


    /* =========================================================
       INITIAL USER
    ========================================================== */

    $initial =

        strtoupper(

            mb_substr(

                $user->name ?? 'U',

                0,

                1

            )

        );

@endphp



<div id="qa-sumut-app">


    <div class="window">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header class="brand">


            <strong>

                Portal Kinerja dan Mutu Audit

            </strong>


            <span class="demo">

                {{ $user->name }}

                ·

                {{ $user->isPindiv()
                    ? 'Pemimpin Divisi'
                    : 'Auditor'
                }}


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    style="display:inline;"
                >

                    @csrf

                    <button
                        type="submit"
                        class="btn"
                    >

                        Keluar

                    </button>

                </form>

            </span>


        </header>



        {{-- =====================================================
             LAYOUT
        ====================================================== --}}

        <div class="layout">


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside aria-label="Menu audit">


                {{-- =================================================
                     LOGO BANK SUMUT
                ================================================== --}}

                <div class="sidebar-logo">


                    <div class="bank-logo">

                        <div class="bank-symbol"></div>


                        <div class="bank-name">

                            <span class="bank-orange">
                                Bank
                            </span>

                            <span class="bank-blue">
                                SUMUT
                            </span>

                        </div>

                    </div>


                    <div class="division-name">

                        DIVISI AUDIT INTERNAL

                    </div>


                </div>



                {{-- =================================================
                     MENU
                ================================================== --}}

                <div class="sidebar-menu-area">


                    {{-- MAIN MENU --}}

                    <div class="menu-section-title">

                        Main Menu

                    </div>


                    @foreach ($menu as $item)

                        @php

                            [$rute, $label, $icon] = $item;

                            if ($rute !== 'dashboard') {
                                continue;
                            }

                            $aktif =

                                request()->routeIs($rute)

                                ||

                                request()->routeIs(
                                    explode('.', $rute)[0] . '.*'
                                );

                        @endphp


                        <a
                            href="{{ route($rute) }}"

                            @if($aktif)
                                aria-current="page"
                            @endif
                        >


                            <span class="menu-icon">

                                <i class="{{ $icon }}"></i>

                            </span>


                            <span class="menu-label">

                                {{ $label }}

                            </span>


                        </a>


                    @endforeach



                    {{-- MANAGEMENT --}}

                    <div class="menu-section-title">

                        Management

                    </div>


                    @foreach ($menu as $item)

                        @php

                            [$rute, $label, $icon] = $item;

                            if ($rute === 'dashboard') {
                                continue;
                            }

                            $aktif =

                                request()->routeIs($rute)

                                ||

                                request()->routeIs(
                                    explode('.', $rute)[0] . '.*'
                                );

                        @endphp


                        <a
                            href="{{ route($rute) }}"

                            @if($aktif)
                                aria-current="page"
                            @endif
                        >


                            <span class="menu-icon">

                                <i class="{{ $icon }}"></i>

                            </span>


                            <span class="menu-label">

                                {{ $label }}

                            </span>


                        </a>


                    @endforeach


                </div>



                {{-- =================================================
                     USER
                ================================================== --}}

                <div class="sidebar-user">


                    <div class="sidebar-user-avatar">

                        {{ $initial }}

                    </div>


                    <div class="sidebar-user-info">


                        <div class="sidebar-user-name">

                            {{ $user->name }}

                        </div>


                        <div class="sidebar-user-role">

                            {{ $user->isPindiv()
                                ? 'Pemimpin Divisi'
                                : 'Auditor'
                            }}

                        </div>


                    </div>


                    <div class="sidebar-power">

                        <i class="fa-solid fa-power-off"></i>

                    </div>


                </div>


            </aside>



            {{-- =================================================
                 ISI APLIKASI
            ================================================== --}}

            <main>


                {{-- =================================================
                     HEADER HALAMAN
                ================================================== --}}

                @if (!request()->routeIs('dashboard'))

                    <section class="page-hero">


                        <div class="page-hero-content">


                            <span class="page-hero-label">

                                Divisi Audit Internal

                            </span>


                            <h1>

                                {{ $judulHalaman }}

                            </h1>


                            <p>

                                {{ $deskripsiHalamanAktif }}

                            </p>


                        </div>


                        <div
                            class="page-hero-accent"
                        ></div>


                    </section>

                @endif



                {{-- =================================================
                     STATUS
                ================================================== --}}

                @if (session('status'))

                    <div
                        class="toast"
                        role="status"
                        id="toast"
                    >

                        <span
                            class="toast-icon"
                            aria-hidden="true"
                        >
                            &#10003;
                        </span>


                        <span>

                            {{ session('status') }}

                        </span>


                        <button
                            type="button"
                            aria-label="Tutup"
                            onclick="
                                this.parentElement.remove()
                            "
                        >

                            &times;

                        </button>


                    </div>


                    <script>

                        setTimeout(function () {

                            var t =
                                document.getElementById('toast');

                            if (t) {

                                t.classList.add(
                                    'toast-out'
                                );

                                setTimeout(
                                    function () {

                                        t.remove();

                                    },
                                    300
                                );

                            }

                        }, 4500);

                    </script>

                @endif



                {{-- =================================================
                     ERROR
                ================================================== --}}

                @if ($errors->any())

                    <div
                        class="errors"
                        role="alert"
                    >

                        <ul
                            style="
                                margin:0;
                                padding-left:18px;
                            "
                        >

                            @foreach ($errors->all() as $e)

                                <li>

                                    {{ $e }}

                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif



                {{-- =================================================
                     CONTENT
                ================================================== --}}

                @yield('content')


            </main>


        </div>


    </div>


</div>


</body>

</html>
```