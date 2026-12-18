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


        /* Kerangka setinggi layar: header dan sidebar selalu tetap,
           hanya area konten (main) yang di-scroll. */
        #qa-sumut-app:not(.login-wrap) {
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            overflow: hidden;
        }

        #qa-sumut-app .window {
            width: 100%;
            height: 100%;
            min-height: 0;
            overflow: hidden;
        }

        #qa-sumut-app .window > .brand {
            flex: 0 0 auto;
        }


        #qa-sumut-app .layout {

            display: flex;

            width: 100%;

            flex: 1 1 0;

            min-height: 0;

            margin: 0;

            padding: 0;

            overflow: hidden;

            align-items: stretch;
        }


        /* =========================================================
           SIDEBAR · minimalis, navy Bank Sumut dengan aksen oranye
        ========================================================= */

        #qa-sumut-app .layout > aside {
            --sb-bg: #0b2f5b;
            --sb-text: #b9cde4;
            --sb-accent: #f68932;

            position: relative;
            align-self: stretch;
            flex: 0 0 248px;
            width: 248px;
            min-width: 0;
            max-width: none;
            height: auto;
            min-height: 0;
            margin: 0;
            padding: 22px 14px 18px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            overflow: hidden;
            background:
                radial-gradient(circle at 100% 0%, rgba(255, 121, 0, .24), transparent 30%),
                radial-gradient(circle at 0% 45%, rgba(8, 121, 209, .22), transparent 34%),
                radial-gradient(circle at 100% 100%, rgba(255, 121, 0, .12), transparent 28%),
                linear-gradient(160deg, #031a35 0%, #062b59 46%, #073b70 100%);
            border-right: 1px solid rgba(255, 255, 255, .10);
            box-shadow: 6px 0 20px rgba(3, 26, 53, .14);
            z-index: 20;
        }

        /* Corak lingkaran halus di pojok atas sidebar */
        #qa-sumut-app .layout > aside::before {
            content: "";
            position: absolute;
            top: -70px;
            right: -70px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .10);
            box-shadow: 0 0 0 26px rgba(255, 255, 255, .03), 0 0 0 52px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        #qa-sumut-app .layout > aside > * {
            position: relative;
            z-index: 1;
        }

        /* Logo di puncak sidebar: pelat putih rapi, logo di tengah, keterangan sejajar */
        #qa-sumut-app .sb-brand {
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin: 0 0 18px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        #qa-sumut-app .sb-brand-logo {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 66px;
            padding: 10px 16px 6px;
            border-radius: 14px;
            background: #fff;
            box-shadow:
                0 10px 22px rgba(2, 16, 36, .28),
                0 0 0 1px rgba(255, 255, 255, .55);
        }

        #qa-sumut-app .sb-brand-logo img {
            display: block;
            width: auto;
            height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        #qa-sumut-app .sb-brand-teks {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            text-align: center;
            line-height: 1.3;
        }

        #qa-sumut-app .sb-brand-teks b {
            color: #fff;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: .01em;
        }

        #qa-sumut-app .sb-brand-teks small {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffb070;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        #qa-sumut-app .sb-brand-teks small::before,
        #qa-sumut-app .sb-brand-teks small::after {
            content: "";
            width: 14px;
            height: 1px;
            background: rgba(255, 176, 112, .6);
        }

        #qa-sumut-app .sb-label {
            margin: 0 10px 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(185, 205, 228, .55);
        }

        #qa-sumut-app .layout > aside a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            margin: 0;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.3;
            color: var(--sb-text);
            text-decoration: none;
            background: transparent;
            box-shadow: none;
            transition: background .15s ease, color .15s ease;
        }

        #qa-sumut-app .layout > aside a svg {
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
            opacity: .85;
        }

        #qa-sumut-app .layout > aside a:hover {
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        #qa-sumut-app .layout > aside a:hover svg {
            opacity: 1;
        }

        #qa-sumut-app .layout > aside a[aria-current="page"] {
            background: linear-gradient(135deg, #ff9a45, #f26f0f);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(242, 111, 15, .35);
        }

        #qa-sumut-app .layout > aside a[aria-current="page"] svg {
            color: #fff;
            opacity: 1;
        }

        #qa-sumut-app .layout > aside a:focus-visible {
            outline: 2px solid var(--sb-accent);
            outline-offset: 2px;
        }

        #qa-sumut-app .sb-foot {
            margin-top: auto;
            padding: 14px 10px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
            font-size: 12px;
            line-height: 1.5;
            color: rgba(185, 205, 228, .65);
        }

        #qa-sumut-app .sb-foot b {
            display: block;
            color: #fff;
            font-weight: 600;
        }

        #qa-sumut-app .sb-user {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: auto;
            padding: 10px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .10);
        }

        #qa-sumut-app .sb-avatar {
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9a45, #f26f0f);
            color: #fff;
            font-weight: 700;
        }

        #qa-sumut-app .sb-user-info {
            flex: 1;
            min-width: 0;
            line-height: 1.3;
        }

        #qa-sumut-app .sb-user-info b {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        #qa-sumut-app .sb-user-info small {
            color: rgba(185, 205, 228, .75);
            font-size: 12px;
        }

        #qa-sumut-app .sb-user form {
            margin: 0;
        }

        #qa-sumut-app .sb-keluar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #ffb070;
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        #qa-sumut-app .sb-keluar:hover {
            background: #f26f0f;
            color: #fff;
        }

        #qa-sumut-app .sb-keluar:focus-visible {
            outline: 2px solid var(--sb-accent);
            outline-offset: 2px;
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

            align-self:
                stretch !important;

            overflow:
                auto !important;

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
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1100px) {
            #qa-sumut-app .layout > main {
                padding: 20px 20px 35px 20px !important;
            }

            #qa-sumut-app .layout > aside {
                flex-basis: 224px;
                width: 224px;
            }
        }

        @media (max-width: 800px) {
            #qa-sumut-app .layout {
                flex-direction: column;
            }

            /* Menu menjadi bilah horizontal yang bisa digeser */
            #qa-sumut-app .layout > aside {
                position: relative;
                flex: none;
                width: 100%;
                height: auto;
                flex-direction: row;
                align-items: center;
                gap: 6px;
                padding: 10px 12px;
                overflow-x: auto;
                overflow-y: hidden;
            }

            #qa-sumut-app .sb-label,
            #qa-sumut-app .sb-foot {
                display: none;
            }

            #qa-sumut-app .sb-brand {
                flex: 0 0 auto;
                margin: 0 6px 0 0;
                padding: 0;
                border: 0;
            }

            #qa-sumut-app .sb-brand-teks {
                display: none;
            }

            #qa-sumut-app .sb-brand-logo {
                height: 40px;
                padding: 6px 12px 4px;
                border-radius: 10px;
            }

            #qa-sumut-app .sb-user {
                flex: 0 0 auto;
                margin: 0 0 0 auto;
                padding: 4px 6px;
            }

            #qa-sumut-app .sb-user-info {
                display: none;
            }

            #qa-sumut-app .layout > aside a {
                flex: 0 0 auto;
                min-height: 40px;
                padding: 8px 12px;
                font-size: 13px;
                white-space: nowrap;
            }

            #qa-sumut-app .layout > main {
                padding: 16px 14px 28px 14px !important;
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

        ['laporan-wajib.index', 'Laporan Wajib'],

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


    $ikon = [
        'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'kompetensi-auditor.index' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'pkat.index' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
        'tindak-lanjut.index' => '<path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/>',
        'analisis-temuan.index' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
        'library-laporan.index' => '<path d="M4 19.5V5a2 2 0 0 1 2-2h12v16H6a2 2 0 0 0-2 2z"/><path d="M4 19.5A2 2 0 0 0 6 21h12"/>',
        'laporan-wajib.index' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6"/><path d="M9 17h6"/>',
        'perjalanan-dinas.index' => '<rect x="2" y="6" width="20" height="13" rx="2"/><path d="M2 11h20"/><path d="M16 15h2"/>',
        'pelatihan.index' => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-4.5"/>',
    ];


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
             LAYOUT
        ====================================================== --}}

        <div class="layout">


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside
                aria-label="Menu audit"
            >


                <div class="sb-brand">
                    <span class="sb-brand-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Bank Sumut">
                    </span>
                    <span class="sb-brand-teks">
                        <b>Portal Kinerja &amp; Mutu Audit</b>
                        <small>Divisi Audit Internal</small>
                    </span>
                </div>


                <p class="sb-label">Menu</p>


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

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ikon[$rute] ?? '' !!}</svg>

                        <span>{{ $label }}</span>

                    </a>


                @endforeach


                <div class="sb-user">
                    <span class="sb-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div class="sb-user-info">
                        <b>{{ $user->name }}</b>
                        <small>{{ $user->isPindiv() ? 'Pemimpin Divisi' : 'Auditor' }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sb-keluar" title="Keluar" aria-label="Keluar">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                        </button>
                    </form>
                </div>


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