<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Portal Kinerja dan Mutu Audit')
    </title>


    {{-- =========================================================
         CSS UTAMA APLIKASI
         Diletakkan TERLEBIH DAHULU
    ========================================================== --}}

    <link
        rel="stylesheet"
        href="{{ asset('css/portal-audit.css') }}"
    >


    <style>

        /* =========================================================
           RESET DASAR
        ========================================================= */

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }


        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }


        body {
            overflow-x: hidden;
        }


        /* =========================================================
           LAYOUT UTAMA
        ========================================================= */

        #qa-sumut-app {
            width: 100%;
            min-height: 100vh;
        }


        #qa-sumut-app .window {
            width: 100%;
            min-height: 100vh;
        }


        #qa-sumut-app .layout {

            display: flex;

            width: 100%;

            min-height:
                calc(100vh - 64px);

            margin: 0;

            padding: 0;

            overflow: visible;

            align-items: stretch;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        #qa-sumut-app .layout > aside {

            position: relative;

            flex:
                0 0 210px;

            width: 210px;

            min-width: 210px;

            max-width: 210px;

            min-height:
                calc(100vh - 64px);

            padding:
                18px 8px 28px;

            margin: 0;

            box-sizing: border-box;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 100% 0%,
                    rgba(255, 121, 0, .20),
                    transparent 27%
                ),
                radial-gradient(
                    circle at 0% 42%,
                    rgba(8, 121, 209, .20),
                    transparent 31%
                ),
                linear-gradient(
                    160deg,
                    #031a35 0%,
                    #062b59 46%,
                    #073b70 100%
                );

            border-right:
                1px solid rgba(255,255,255,.10);

            box-shadow:
                6px 0 20px rgba(3,26,53,.14);

            z-index: 20;
        }


        /* =========================================================
           CORAK LINGKARAN ATAS SIDEBAR
        ========================================================= */

        #qa-sumut-app .layout > aside::before {

            content: "";

            position: absolute;

            width: 235px;
            height: 235px;

            top: -140px;
            right: -125px;

            border-radius: 50%;

            border:
                30px solid rgba(255,121,0,.11);

            box-shadow:
                0 0 0 20px rgba(255,255,255,.025),
                0 0 0 45px rgba(255,121,0,.018);

            pointer-events: none;
        }


        /* =========================================================
           CORAK LINGKARAN BAWAH SIDEBAR
        ========================================================= */

        #qa-sumut-app .layout > aside::after {

            content: "";

            position: absolute;

            width: 270px;
            height: 270px;

            left: -195px;
            bottom: -165px;

            border-radius: 50%;

            border:
                38px solid rgba(8,121,209,.12);

            box-shadow:
                0 0 0 22px rgba(255,121,0,.035),
                0 0 0 48px rgba(255,255,255,.018);

            pointer-events: none;
        }


        /* =========================================================
           GARIS ORANGE ATAS SIDEBAR
        ========================================================= */

        #qa-sumut-app .sidebar-top-line {

            position: absolute;

            z-index: 5;

            top: 7px;

            left: 7px;
            right: 7px;

            height: 3px;

            border-radius: 10px;

            background:
                linear-gradient(
                    90deg,
                    #ff7900 0%,
                    #ff9d45 30%,
                    rgba(255,255,255,.18) 65%,
                    transparent 100%
                );

            box-shadow:
                0 2px 8px rgba(255,121,0,.25);
        }


        /* =========================================================
           MENU SIDEBAR
        ========================================================= */

        #qa-sumut-app .layout > aside a {

            --menu-color: #ff7900;
            --menu-soft: rgba(255,121,0,.17);
            --menu-hover: rgba(255,121,0,.25);
            --menu-ring: rgba(255,121,0,.22);

            position: relative;

            z-index: 3;

            display: flex;

            align-items: center;

            width: 100%;

            min-height: 44px;

            margin:
                0 0 7px;

            padding:
                9px 10px 9px 12px;

            border-radius: 9px;

            color:
                rgba(255,255,255,.92);

            text-decoration: none;

            font-size:
                11.5px;

            font-weight:
                700;

            line-height:
                1.3;

            letter-spacing:
                .02px;

            border:
                1px solid rgba(255,255,255,.055);

            border-left:
                4px solid var(--menu-color);

            background:
                linear-gradient(
                    90deg,
                    var(--menu-soft),
                    rgba(255,255,255,.035)
                );

            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.025);

            transition:
                all .22s ease;

            overflow: hidden;
        }


        /* =========================================================
           WARNA MENU 1
           EXECUTIVE SUMMARY
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(1) {

            --menu-color:
                #ff7900;

            --menu-soft:
                rgba(255,121,0,.18);

            --menu-hover:
                rgba(255,121,0,.26);

            --menu-ring:
                rgba(255,121,0,.23);
        }


        /* =========================================================
           WARNA MENU 2
           KOMPETENSI
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(2) {

            --menu-color:
                #22b8e6;

            --menu-soft:
                rgba(34,184,230,.14);

            --menu-hover:
                rgba(34,184,230,.22);

            --menu-ring:
                rgba(34,184,230,.20);
        }


        /* =========================================================
           WARNA MENU 3
           PKAT
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(3) {

            --menu-color:
                #9b6cff;

            --menu-soft:
                rgba(155,108,255,.14);

            --menu-hover:
                rgba(155,108,255,.22);

            --menu-ring:
                rgba(155,108,255,.20);
        }


        /* =========================================================
           WARNA MENU 4
           GAP
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(4) {

            --menu-color:
                #ffb02e;

            --menu-soft:
                rgba(255,176,46,.15);

            --menu-hover:
                rgba(255,176,46,.22);

            --menu-ring:
                rgba(255,176,46,.20);
        }


        /* =========================================================
           WARNA MENU 5
           ANALISIS
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(5) {

            --menu-color:
                #20c997;

            --menu-soft:
                rgba(32,201,151,.14);

            --menu-hover:
                rgba(32,201,151,.22);

            --menu-ring:
                rgba(32,201,151,.20);
        }


        /* =========================================================
           WARNA MENU 6
           LIBRARY
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(6) {

            --menu-color:
                #35b7ff;

            --menu-soft:
                rgba(53,183,255,.14);

            --menu-hover:
                rgba(53,183,255,.22);

            --menu-ring:
                rgba(53,183,255,.20);
        }


        /* =========================================================
           WARNA MENU 7
           PERJALANAN DINAS
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(7) {

            --menu-color:
                #ff6b5f;

            --menu-soft:
                rgba(255,107,95,.14);

            --menu-hover:
                rgba(255,107,95,.22);

            --menu-ring:
                rgba(255,107,95,.20);
        }


        /* =========================================================
           WARNA MENU 8
           PELATIHAN
        ========================================================= */

        #qa-sumut-app .layout > aside a:nth-of-type(8) {

            --menu-color:
                #d28cff;

            --menu-soft:
                rgba(210,140,255,.14);

            --menu-hover:
                rgba(210,140,255,.22);

            --menu-ring:
                rgba(210,140,255,.20);
        }


        /* =========================================================
           LINGKARAN PADA SETIAP MENU
        ========================================================= */

        #qa-sumut-app .layout > aside a::before {

            content: "";

            position: absolute;

            width: 43px;
            height: 43px;

            right: -17px;

            top: 50%;

            transform:
                translateY(-50%);

            border-radius: 50%;

            border:
                7px solid var(--menu-ring);

            box-shadow:
                0 0 0 6px rgba(255,255,255,.015);

            transition:
                all .25s ease;

            pointer-events: none;
        }


        /* =========================================================
           GARIS WARNA KIRI MENU
        ========================================================= */

        #qa-sumut-app .layout > aside a::after {

            content: "";

            position: absolute;

            left: 0;

            top: 7px;
            bottom: 7px;

            width: 0;

            border-radius:
                0 5px 5px 0;

            background:
                var(--menu-color);

            box-shadow:
                0 0 9px var(--menu-color);

            transition:
                width .22s ease;

            pointer-events: none;
        }


        /* =========================================================
           HOVER MENU
        ========================================================= */

        #qa-sumut-app .layout > aside a:hover {

            color:
                #ffffff;

            background:
                linear-gradient(
                    90deg,
                    var(--menu-hover),
                    rgba(255,255,255,.07)
                );

            border-color:
                rgba(255,255,255,.14);

            transform:
                translateX(3px);

            box-shadow:
                0 6px 14px rgba(0,0,0,.13),
                0 0 0 1px var(--menu-ring);
        }


        #qa-sumut-app .layout > aside a:hover::after {
            width: 4px;
        }


        #qa-sumut-app .layout > aside a:hover::before {

            transform:
                translateY(-50%)
                scale(1.10);
        }


        /* =========================================================
           MENU AKTIF
        ========================================================= */

        #qa-sumut-app .layout > aside a[aria-current="page"] {

            color:
                #062b59;

            font-weight:
                800;

            background:
                linear-gradient(
                    135deg,
                    #ffffff 0%,
                    #f8fbfe 58%,
                    var(--menu-soft) 100%
                );

            border:
                1px solid rgba(255,255,255,.80);

            border-left:
                5px solid var(--menu-color);

            transform:
                translateX(2px);

            box-shadow:
                0 7px 17px rgba(0,0,0,.16);
        }


        #qa-sumut-app .layout > aside a[aria-current="page"]::after {
            width: 5px;
        }


        /* =========================================================
           GARIS BAWAH SIDEBAR
        ========================================================= */

        #qa-sumut-app .sidebar-bottom-line {

            position: absolute;

            z-index: 4;

            left: 14px;
            right: 14px;

            bottom: 14px;

            height: 1px;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,121,0,.60),
                    rgba(255,255,255,.18),
                    transparent
                );
        }


        /* =========================================================
           =========================================================
           MAIN CONTENT
           
           BAGIAN INI YANG MEMPERBAIKI MASALAH JARAK.
           CSS DILETAKKAN SETELAH portal-audit.css.
           =========================================================
        ========================================================== */

        #qa-sumut-app .layout > main {

            position: relative;

            display: block;

            flex:
                1 1 0% !important;

            width:
                auto !important;

            min-width:
                0 !important;

            max-width:
                none !important;

            height:
                auto;

            margin:
                0 !important;

            /*
             * JARAK DARI SIDEBAR
             */
            padding:
                24px 24px 40px 24px !important;

            background:
                #f4f8fc;

            overflow-x:
                auto !important;

            overflow-y:
                visible;

            box-sizing:
                border-box !important;
        }


        /* =========================================================
           KONTEN LANGSUNG DI DALAM MAIN
        ========================================================= */

        #qa-sumut-app .layout > main > * {

            box-sizing:
                border-box;

            max-width:
                100%;
        }


        /* =========================================================
           EXECUTIVE HERO
           
           Memastikan hero tidak menarik diri kembali
           ke arah sidebar.
        ========================================================= */

        #qa-sumut-app .layout > main .dashboard-hero {

            position: relative;

            margin-left:
                0 !important;

            margin-right:
                0 !important;

            max-width:
                100% !important;
        }


        /* =========================================================
           CARD DASHBOARD
        ========================================================= */

        #qa-sumut-app .layout > main .dashboard-metric,
        #qa-sumut-app .layout > main .dashboard-card,
        #qa-sumut-app .layout > main .dashboard-section {

            box-sizing:
                border-box;

            max-width:
                100%;
        }


        /* =========================================================
           MENCEGAH ELEMEN PERTAMA MENEMPEL KE SIDEBAR
        ========================================================= */

        #qa-sumut-app .layout > main > :first-child {

            margin-left:
                0 !important;
        }


        /* =========================================================
           TOAST
        ========================================================= */

        #qa-sumut-app .toast {

            z-index:
                100;
        }


        /* =========================================================
           RESPONSIVE 1100px
        ========================================================= */

        @media (max-width: 1100px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    200px;

                width:
                    200px;

                min-width:
                    200px;

                max-width:
                    200px;
            }


            #qa-sumut-app .layout > main {

                padding:
                    20px 20px 35px 20px !important;
            }


            #qa-sumut-app .layout > aside a {

                font-size:
                    11px;

                padding-left:
                    10px;

                padding-right:
                    9px;
            }

        }


        /* =========================================================
           RESPONSIVE 800px
        ========================================================= */

        @media (max-width: 800px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    190px;

                width:
                    190px;

                min-width:
                    190px;

                max-width:
                    190px;
            }


            #qa-sumut-app .layout > main {

                padding:
                    18px 18px 30px 18px !important;
            }


            #qa-sumut-app .layout > aside a {

                min-height:
                    43px;

                font-size:
                    10.5px;
            }

        }


        /* =========================================================
           RESPONSIVE 650px
        ========================================================= */

        @media (max-width: 650px) {

            #qa-sumut-app .layout > aside {

                flex-basis:
                    175px;

                width:
                    175px;

                min-width:
                    175px;

                max-width:
                    175px;

                padding-left:
                    6px;

                padding-right:
                    6px;
            }


            #qa-sumut-app .layout > main {

                padding:
                    14px 14px 25px 14px !important;
            }


            #qa-sumut-app .layout > aside a {

                min-height:
                    41px;

                font-size:
                    10px;

                padding:
                    8px 7px 8px 9px;

                border-radius:
                    8px;
            }

        }

    </style>

</head>


<body>


@php

    $menu = [

        ['dashboard', 'Executive Summary'],

        ['kompetensi-auditor.index', 'Kompetensi Auditor'],

        ['pkat.index', 'PKAT & Audit Rating'],

        ['tindak-lanjut.index', 'GAP Tindak Lanjut'],

        ['analisis-temuan.index', 'Analisis Temuan'],

        ['library-laporan.index', 'Library Laporan'],

        ['perjalanan-dinas.index', 'Realisasi Anggaran Perjalanan Dinas'],

        ['pelatihan.index', 'Pelatihan dan Sertifikasi'],

    ];


    $metaDefault =
        'Divisi Audit Internal · '
        . config('audit.label_periode')
        . ' · Posisi '
        . \Illuminate\Support\Carbon::parse(
            config('audit.periode_selesai')
        )
        ->locale('id')
        ->translatedFormat('j F');


    $user = auth()->user();


    if (! $user->isPindiv()) {

        $menu = array_values(

            array_filter(

                $menu,

                fn ($m) =>
                    $m[0] !== 'perjalanan-dinas.index'

            )

        );

    }


    $tampilanAktif =
        session('tampilan', 'pemimpin');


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

@endphp



<div id="qa-sumut-app">


    <div class="window">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header class="brand">


            <span class="mark">

                Bank <b>Sumut</b>

            </span>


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
                    style="
                        display:inline;
                        margin-left:8px;
                    "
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

            <aside
                aria-label="Menu audit"
            >


                <div class="sidebar-top-line"></div>


                @foreach ($menu as [$rute, $label])


                    @php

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

                        {{ $label }}

                    </a>


                @endforeach


                <div class="sidebar-bottom-line"></div>


            </aside>



            {{-- =================================================
                 MAIN CONTENT
            ================================================== --}}

            <main>


                {{-- STATUS --}}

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



                {{-- ERRORS --}}

                @if ($errors->any())

                    <div
                        class="errors"
                        role="alert"
                    >

                        <ul
                            style="
                                margin:0;
                                padding-left:18px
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
                     ISI HALAMAN
                ================================================== --}}

                @yield('content')


            </main>


        </div>


    </div>


</div>


</body>

</html>