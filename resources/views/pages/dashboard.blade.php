@extends('layouts.app')

@section('title', 'Executive Summary · Portal Kinerja dan Mutu Audit')

@section('content')

<style>

/* =========================================================
   GOOGLE FONT
   ========================================================= */

@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');


/* =========================================================
   DASAR DASHBOARD
   ========================================================= */

.executive-dashboard {

    --navy-950: #031a35;
    --navy-900: #062b59;
    --navy-800: #073b76;

    --blue-dark: #0754a6;
    --blue: #0879d1;
    --blue-light: #16a9df;
    --cyan: #28c4ee;

    --orange: #ff7900;
    --orange-light: #ff9d45;

    --green: #10a36b;
    --green-light: #dff7ec;

    --purple: #7655d6;
    --purple-light: #eee9ff;

    --red: #d94c4c;

    --yellow: #e4a300;
    --yellow-light: #fff4cf;

    --text: #17324d;
    --text-dark: #082f5c;
    --muted: #617991;

    --border: #d6e2ed;

    position: relative;

    min-height: 100%;

    padding: 22px;

    overflow: hidden;

    font-family:
        'Plus Jakarta Sans',
        sans-serif;

    color: var(--text);

    background:

        radial-gradient(
            circle at 5% 10%,
            rgba(8,121,209,.10),
            transparent 18%
        ),

        radial-gradient(
            circle at 96% 60%,
            rgba(255,121,0,.07),
            transparent 18%
        ),

        linear-gradient(
            135deg,
            #f4f8fc 0%,
            #eaf2f9 45%,
            #f8fbfd 100%
        );

}


/* =========================================================
   CORAK BACKGROUND
   ========================================================= */

.executive-dashboard::before {

    content: "";

    position: fixed;

    width: 430px;
    height: 430px;

    top: 110px;
    right: -270px;

    border-radius: 50%;

    border:
        50px solid rgba(7,84,166,.045);

    box-shadow:

        0 0 0 30px rgba(8,121,209,.025),

        0 0 0 75px rgba(8,121,209,.018);

    pointer-events: none;

}


.executive-dashboard::after {

    content: "";

    position: fixed;

    width: 340px;
    height: 340px;

    bottom: -220px;
    left: -210px;

    border-radius: 50%;

    border:
        42px solid rgba(255,121,0,.045);

    box-shadow:

        0 0 0 30px rgba(255,121,0,.025),

        0 0 0 70px rgba(255,121,0,.015);

    pointer-events: none;

}


.executive-dashboard > * {

    position: relative;

    z-index: 2;

}


/* =========================================================
   HERO UTAMA
   ========================================================= */

.dashboard-hero {

    position: relative;

    min-height: 205px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    overflow: hidden;

    margin-bottom: 20px;

    padding: 32px 38px;

    border-radius: 22px;

    background:

        radial-gradient(
            circle at 85% 10%,
            rgba(22,169,223,.30),
            transparent 25%
        ),

        radial-gradient(
            circle at 10% 110%,
            rgba(255,121,0,.18),
            transparent 24%
        ),

        linear-gradient(
            120deg,
            #031a35 0%,
            #062b59 45%,
            #0754a6 100%
        );

    border:
        1px solid rgba(255,255,255,.10);

    box-shadow:
        0 18px 40px rgba(3,26,53,.18);

}


/* Corak lingkaran */

.dashboard-hero::before {

    content: "";

    position: absolute;

    width: 350px;
    height: 350px;

    right: 70px;
    top: -235px;

    border-radius: 50%;

    border:
        42px solid rgba(255,255,255,.055);

    box-shadow:

        0 0 0 28px rgba(255,255,255,.025),

        0 0 0 58px rgba(255,255,255,.015);

}


/* Corak bawah kiri */

.dashboard-hero::after {

    content: "";

    position: absolute;

    width: 230px;
    height: 230px;

    left: -120px;
    bottom: -170px;

    border-radius: 50%;

    border:
        28px solid rgba(255,121,0,.14);

}


/* =========================================================
   HERO CONTENT
   ========================================================= */

.hero-content {

    position: relative;

    z-index: 5;

    max-width: 760px;

}


.hero-label {

    display: inline-flex;

    align-items: center;

    gap: 9px;

    margin-bottom: 14px;

    padding: 8px 15px;

    border-radius: 30px;

    background:
        rgba(255,121,0,.13);

    border:
        1px solid rgba(255,153,61,.45);

    color:
        #ffb56f;

    font-size: 11px;

    font-weight: 800;

    letter-spacing: 1.2px;

    text-transform: uppercase;

}


.hero-label::before {

    content: "";

    width: 8px;
    height: 8px;

    border-radius: 50%;

    background:
        #ff7900;

    box-shadow:
        0 0 12px rgba(255,121,0,.85);

}


.hero-content h1 {

    margin: 0 0 10px;

    color: #ffffff;

    font-size: 36px;

    line-height: 1.15;

    font-weight: 800;

    letter-spacing: -.9px;

}


.hero-content p {

    margin: 0;

    max-width: 690px;

    color:
        rgba(255,255,255,.82);

    font-size: 14px;

    line-height: 1.75;

}


/* =========================================================
   ICON GEDUNG
   ========================================================= */

.hero-decoration {

    position: relative;

    z-index: 5;

    width: 180px;

    display: flex;

    justify-content: center;

    align-items: center;

}


.hero-building {

    font-size: 82px;

    filter:
        drop-shadow(
            0 18px 22px rgba(0,0,0,.30)
        );

}


/* =========================================================
   METRIC GRID
   ========================================================= */

.dashboard-metrics {

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;

    margin-bottom: 19px;

}


/* =========================================================
   METRIC CARD
   ========================================================= */

.dashboard-metric {

    position: relative;

    min-height: 168px;

    overflow: hidden;

    padding: 20px;

    border-radius: 17px;

    background:
        linear-gradient(
            145deg,
            #ffffff 0%,
            #fafdff 100%
        );

    border:
        1px solid var(--border);

    box-shadow:
        0 9px 24px rgba(21,53,82,.065);

    transition:
        transform .22s ease,
        box-shadow .22s ease;

}


.dashboard-metric:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 17px 30px rgba(21,53,82,.11);

}


.dashboard-metric.blue {

    border-top:
        5px solid #0879d1;

}


.dashboard-metric.green {

    border-top:
        5px solid #10a36b;

}


.dashboard-metric.purple {

    border-top:
        5px solid #7655d6;

}


.dashboard-metric.orange {

    border-top:
        5px solid #ff7900;

}


/* =========================================================
   METRIC ICON
   ========================================================= */

.metric-icon {

    width: 42px;
    height: 42px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin-bottom: 13px;

    border-radius: 11px;

    font-size: 18px;

    font-weight: 800;

}


.blue .metric-icon {

    color: #0754a6;

    background:
        linear-gradient(
            135deg,
            #e8f3ff,
            #d7ebff
        );

}


.green .metric-icon {

    color: #0d9564;

    background:
        linear-gradient(
            135deg,
            #e7f8f0,
            #d5f1e5
        );

}


.purple .metric-icon {

    color: #7655d6;

    background:
        linear-gradient(
            135deg,
            #f1edff,
            #e5ddff
        );

}


.orange .metric-icon {

    color: #ed6b00;

    background:
        linear-gradient(
            135deg,
            #fff0df,
            #ffe1c5
        );

}


/* =========================================================
   METRIC TEXT
   ========================================================= */

.metric-title {

    display: block;

    margin-bottom: 5px;

    color: #536d85;

    font-size: 13px;

    line-height: 1.4;

    font-weight: 700;

}


.metric-value {

    display: block;

    margin-bottom: 7px;

    color:
        #082f5c;

    font-size: 32px;

    line-height: 1;

    font-weight: 800;

    letter-spacing: -.8px;

}


.metric-description {

    display: block;

    max-width: 96%;

    color:
        #6c8195;

    font-size: 12px;

    line-height: 1.55;

}


/* =========================================================
   CORAK DALAM CARD
   ========================================================= */

.dashboard-metric::after {

    content: "";

    position: absolute;

    width: 120px;
    height: 120px;

    right: -58px;
    bottom: -60px;

    border-radius: 50%;

    border:
        17px solid rgba(7,84,166,.045);

}


.dashboard-metric::before {

    content: "";

    position: absolute;

    width: 75px;
    height: 75px;

    right: -45px;
    top: 38px;

    border-radius: 50%;

    background:
        rgba(8,121,209,.025);

}


/* =========================================================
   CHART GRID
   ========================================================= */

.dashboard-grid {

    display: grid;

    grid-template-columns:
        1.2fr
        .8fr;

    gap: 17px;

    margin-bottom: 17px;

}


/* =========================================================
   CARD UMUM
   ========================================================= */

.dashboard-card {

    position: relative;

    overflow: hidden;

    padding: 24px;

    border-radius: 18px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #fbfdff
        );

    border:
        1px solid var(--border);

    box-shadow:
        0 8px 22px rgba(20,52,80,.055);

}


.dashboard-card::after {

    content: "";

    position: absolute;

    width: 150px;
    height: 150px;

    right: -95px;
    bottom: -90px;

    border-radius: 50%;

    border:
        20px solid rgba(8,121,209,.035);

}


/* =========================================================
   CARD HEADER
   ========================================================= */

.dashboard-card-header {

    position: relative;

    z-index: 2;

    margin-bottom: 22px;

}


.dashboard-card-title {

    display: flex;

    align-items: center;

    gap: 11px;

    margin: 0;

    color:
        #082f5c;

    font-size: 18px;

    font-weight: 800;

}


.dashboard-card-title::before {

    content: "";

    width: 5px;
    height: 23px;

    border-radius: 10px;

    background:
        linear-gradient(
            180deg,
            #0879d1,
            #ff7900
        );

}


.dashboard-card-subtitle {

    display: block;

    margin-top: 8px;

    color:
        #71869a;

    font-size: 12px;

    line-height: 1.55;

}


/* =========================================================
   LHA CHART
   ========================================================= */

.lha-chart {

    position: relative;

    z-index: 2;

    display: flex;

    flex-direction: column;

    gap: 20px;

}


.lha-row {

    display: grid;

    grid-template-columns:
        45px
        1fr
        30px;

    align-items: center;

    gap: 12px;

}


.lha-month {

    color:
        #536d85;

    font-size: 13px;

    font-weight: 800;

}


.lha-track {

    height: 14px;

    overflow: hidden;

    border-radius: 30px;

    background:
        linear-gradient(
            90deg,
            #e4ebf3,
            #edf3f8
        );

}


.lha-fill {

    display: block;

    height: 100%;

    min-width: 5px;

    border-radius: 30px;

    background:
        linear-gradient(
            90deg,
            #0754a6,
            #0879d1,
            #16a9df
        );

    box-shadow:
        0 4px 10px rgba(8,121,209,.25);

}


.lha-number {

    color:
        #082f5c;

    font-size: 14px;

    font-weight: 800;

    text-align: right;

}


/* =========================================================
   AUDIT RATING
   ========================================================= */

.audit-rating {

    position: relative;

    z-index: 2;

    display: flex;

    flex-direction: column;

    gap: 10px;

}


.rating-item {

    display: grid;

    grid-template-columns:
        18px
        1fr
        100px;

    align-items: center;

    gap: 10px;

    padding: 8px 10px;

    border-radius: 10px;

    background:
        linear-gradient(
            90deg,
            #f7fafc,
            #ffffff
        );

    border:
        1px solid #e5edf4;

}


.rating-dot {

    width: 10px;
    height: 10px;

    border-radius: 50%;

}


.rating-name {

    color:
        #526b82;

    font-size: 12px;

    font-weight: 700;

}


.rating-status {

    color:
        #71869a;

    font-size: 11px;

    font-weight: 600;

    text-align: right;

}


/* Warna indikator Audit Rating */

.rating-strong {

    background:
        #10a36b;

}


.rating-satisfactory {

    background:
        #0879d1;

}


.rating-improvement {

    background:
        #e4a300;

}


.rating-significant {

    background:
        #ff7900;

}


.rating-unsatisfactory {

    background:
        #d94c4c;

}


.rating-note {

    margin-top: 4px;

    padding: 8px 10px;

    border-radius: 9px;

    background:
        #f3f7fb;

    color:
        #71869a;

    font-size: 10px;

    line-height: 1.5;

    text-align: center;

}


/* =========================================================
   PRIORITAS
   ========================================================= */

.priority-card {

    position: relative;

    overflow: hidden;

    margin-bottom: 17px;

    padding: 23px 25px;

    border-radius: 18px;

    background:
        linear-gradient(
            135deg,
            #fffaf5 0%,
            #fff3e6 55%,
            #fffdfb 100%
        );

    border:
        1px solid #ffd7b4;

    border-left:
        6px solid #ff7900;

    box-shadow:
        0 8px 22px rgba(255,121,0,.07);

}


.priority-card::before {

    content: "";

    position: absolute;

    width: 190px;
    height: 190px;

    right: -110px;
    top: -110px;

    border-radius: 50%;

    border:
        21px solid rgba(255,121,0,.075);

    box-shadow:
        0 0 0 22px rgba(255,121,0,.025);

}


.priority-card::after {

    content: "";

    position: absolute;

    width: 90px;
    height: 90px;

    left: 43%;
    bottom: -70px;

    border-radius: 50%;

    background:
        rgba(255,121,0,.045);

}


.priority-header {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 10px;

}


.priority-icon {

    width: 40px;
    height: 40px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            #fff0df,
            #ffe0c3
        );

    color:
        #ed6b00;

    font-size: 18px;

    font-weight: 800;

}


.priority-title {

    color:
        #994900;

    font-size: 15px;

    font-weight: 800;

}


.priority-text {

    position: relative;

    z-index: 2;

    margin: 0;

    padding-left: 52px;

    color:
        #705946;

    font-size: 13px;

    line-height: 1.75;

}


/* =========================================================
   AGENDA
   ========================================================= */

.agenda-card {

    position: relative;

    overflow: hidden;

    padding: 24px;

    border-radius: 18px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #fbfdff
        );

    border:
        1px solid var(--border);

    box-shadow:
        0 8px 22px rgba(20,52,80,.055);

}


.agenda-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 19px;

}


.agenda-title {

    display: flex;

    align-items: center;

    gap: 11px;

    margin: 0;

    color:
        #082f5c;

    font-size: 18px;

    font-weight: 800;

}


.agenda-title::before {

    content: "";

    width: 5px;
    height: 23px;

    border-radius: 10px;

    background:
        linear-gradient(
            180deg,
            #0879d1,
            #ff7900
        );

}


.agenda-count {

    padding: 8px 13px;

    border-radius: 20px;

    background:
        linear-gradient(
            135deg,
            #eaf4ff,
            #f2f8fd
        );

    border:
        1px solid #d5e6f5;

    color:
        #0754a6;

    font-size: 11px;

    font-weight: 800;

}


/* =========================================================
   TABLE
   ========================================================= */

.agenda-table {

    width: 100%;

    border-collapse: separate;

    border-spacing: 0;

}


.agenda-table thead th {

    padding: 14px 15px;

    background:
        linear-gradient(
            90deg,
            #e8f2fb,
            #f4f8fc
        );

    color:
        #536d85;

    font-size: 12px;

    font-weight: 800;

    text-align: left;

    text-transform: uppercase;

    letter-spacing: .4px;

    border-bottom:
        1px solid #dbe5ee;

}


.agenda-table thead th:first-child {

    border-radius:
        10px 0 0 0;

}


.agenda-table thead th:last-child {

    border-radius:
        0 10px 0 0;

}


.agenda-table tbody td {

    padding: 17px 15px;

    color:
        #4d667e;

    font-size: 13px;

    line-height: 1.55;

    border-bottom:
        1px solid #e7edf3;

    vertical-align: middle;

}


.agenda-table tbody tr {

    transition:
        background .2s ease;

}


.agenda-table tbody tr:hover {

    background:
        linear-gradient(
            90deg,
            #f5faff,
            #ffffff
        );

}


.agenda-table tbody tr:last-child td {

    border-bottom: none;

}


.issue-name {

    color:
        #082f5c;

    font-size: 13px;

    font-weight: 800;

}


.issue-position {

    color:
        #647b90;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   BUTTON
   ========================================================= */

.agenda-button {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 105px;

    padding: 9px 14px;

    border-radius: 9px;

    background:
        linear-gradient(
            135deg,
            #eef6fd,
            #e5f1fa
        );

    border:
        1px solid #bfd6e9;

    color:
        #0754a6;

    font-size: 12px;

    font-weight: 800;

    text-decoration: none;

    transition:
        all .2s ease;

}


.agenda-button:hover {

    background:
        linear-gradient(
            135deg,
            #0754a6,
            #0879d1
        );

    border-color:
        #0754a6;

    color:
        #ffffff;

    transform:
        translateY(-2px);

    box-shadow:
        0 7px 15px rgba(7,84,166,.20);

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 1150px) {

    .dashboard-metrics {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }

}


@media (max-width: 900px) {

    .dashboard-grid {

        grid-template-columns:
            1fr;

    }

    .hero-decoration {

        display: none;

    }

}


@media (max-width: 650px) {

    .executive-dashboard {

        padding: 12px;

    }


    .dashboard-metrics {

        grid-template-columns:
            1fr;

    }


    .dashboard-hero {

        padding:
            26px 22px;

    }


    .hero-content h1 {

        font-size:
            28px;

    }


    .hero-content p {

        font-size:
            13px;

    }


    .dashboard-card {

        padding:
            19px;

    }


    .agenda-card {

        overflow-x:
            auto;

    }


    .agenda-table {

        min-width:
            700px;

    }

}

</style>



<div class="executive-dashboard">


    {{-- =====================================================
         HERO DASHBOARD
    ====================================================== --}}

    <section class="dashboard-hero">

        <div class="hero-content">

            <span class="hero-label">
                Executive Dashboard
            </span>

            <h1>
                Executive Summary
            </h1>

            <p>
                Ringkasan kinerja, mutu audit, tindak lanjut,
                dan pemantauan aktivitas audit secara terintegrasi.
            </p>

        </div>


        <div class="hero-decoration">

            <div class="hero-building">
                🏢
            </div>

        </div>

    </section>



    {{-- =====================================================
         METRIC CARDS
    ====================================================== --}}

    <div class="dashboard-metrics">


        {{-- =================================================
             REALISASI PKAT
        ================================================== --}}

        <div class="dashboard-metric blue">

            <div class="metric-icon">
                ✓
            </div>

            <span class="metric-title">
                Realisasi PKAT
            </span>

            <strong class="metric-value">
                {{ $pkatPct }}%
            </strong>

            <span class="metric-description">
                {{ $pkatTerbit }}
                dari
                {{ $pkatTotal }}
                penugasan terbit
            </span>

        </div>



        {{-- =================================================
             KETEPATAN LAPORAN
             Menggunakan data $kpi yang sama seperti
             Laporan tepat waktu sebelumnya.
        ================================================== --}}

        <div class="dashboard-metric green">

            <div class="metric-icon">
                ◷
            </div>

            <span class="metric-title">
                Ketepatan laporan
            </span>

            <strong class="metric-value">
                {{ round($kpi['pct']) }}%
            </strong>

            <span class="metric-description">
                {{ $kpi['dasar'] }}
            </span>

        </div>



        {{-- =================================================
             TINDAK LANJUT
        ================================================== --}}

        <div class="dashboard-metric purple">

            <div class="metric-icon">
                ↗
            </div>

            <span class="metric-title">
                Tindak lanjut
            </span>

            <strong class="metric-value">
                {{ $tlPct }}%
            </strong>

            <span class="metric-description">
                {{ $tlSelesai }}
                dari
                {{ $tlTotal }}
                terverifikasi
            </span>

        </div>



        {{-- =================================================
             RISIKO TINGGI
        ================================================== --}}

        <div class="dashboard-metric orange">

            <div class="metric-icon">
                !
            </div>

            <span class="metric-title">
                Risiko tinggi tertunda
            </span>

            <strong class="metric-value">
                {{ $tertunda->count() }}
            </strong>

            <span class="metric-description">

                {{ $tertunda->map(
                    fn ($r) =>
                    $r->kode.' · '.$r->unitKerja->nama
                )->implode(', ')
                ?: 'Tidak ada risiko tertunda'
                }}

            </span>

        </div>

    </div>



    {{-- =====================================================
         CHARTS
    ====================================================== --}}

    <div class="dashboard-grid">


        {{-- =================================================
             PENERBITAN LHA
        ================================================== --}}

        <section class="dashboard-card">

            <div class="dashboard-card-header">

                <h3 class="dashboard-card-title">
                    Penerbitan LHA
                </h3>

                <span class="dashboard-card-subtitle">
                    Jumlah laporan final per bulan
                </span>

            </div>


            <div class="lha-chart">

                @foreach ($perBulan as $b)

                    <div class="lha-row">

                        <span class="lha-month">
                            {{ $b['bulan'] }}
                        </span>


                        <span class="lha-track">

                            <i
                                class="lha-fill"
                                style="
                                    width:
                                    {{
                                        $maksBulan > 0
                                        ? ($b['jumlah'] / $maksBulan * 100)
                                        : 0
                                    }}%;
                                "
                            ></i>

                        </span>


                        <b class="lha-number">
                            {{ $b['jumlah'] }}
                        </b>

                    </div>

                @endforeach

            </div>

        </section>



        {{-- =================================================
             AUDIT RATING
        ================================================== --}}

        <section class="dashboard-card">

            <div class="dashboard-card-header">

                <h3 class="dashboard-card-title">
                    Audit Rating
                </h3>

                <span class="dashboard-card-subtitle">
                    5 indikator penilaian mutu audit
                </span>

            </div>


            <div class="audit-rating">


                {{-- STRONG --}}

                <div class="rating-item">

                    <span class="rating-dot rating-strong"></span>

                    <span class="rating-name">
                        Strong
                    </span>

                    <span class="rating-status">
                        Indikator 1
                    </span>

                </div>


                {{-- SATISFACTORY --}}

                <div class="rating-item">

                    <span class="rating-dot rating-satisfactory"></span>

                    <span class="rating-name">
                        Satisfactory
                    </span>

                    <span class="rating-status">
                        Indikator 2
                    </span>

                </div>


                {{-- NEED IMPROVEMENT --}}

                <div class="rating-item">

                    <span class="rating-dot rating-improvement"></span>

                    <span class="rating-name">
                        Need Improvement
                    </span>

                    <span class="rating-status">
                        Indikator 3
                    </span>

                </div>


                {{-- NEED SIGNIFICANT IMPROVEMENT --}}

                <div class="rating-item">

                    <span class="rating-dot rating-significant"></span>

                    <span class="rating-name">
                        Need Significant Improvement
                    </span>

                    <span class="rating-status">
                        Indikator 4
                    </span>

                </div>


                {{-- UNSATISFACTORY --}}

                <div class="rating-item">

                    <span class="rating-dot rating-unsatisfactory"></span>

                    <span class="rating-name">
                        Unsatisfactory
                    </span>

                    <span class="rating-status">
                        Indikator 5
                    </span>

                </div>


                <div class="rating-note">
                    Audit Rating terdiri dari lima tingkatan penilaian.
                    Data nilai dapat dihubungkan dengan database atau
                    data Excel pada tahap berikutnya.
                </div>

            </div>

        </section>

    </div>



    {{-- =====================================================
         PRIORITAS PEMIMPIN DIVISI
    ====================================================== --}}

    <section class="priority-card">


        <div class="priority-header">

            <div class="priority-icon">
                !
            </div>

            <span class="priority-title">
                {{ $judulPosisi }}
            </span>

        </div>


        <p class="priority-text">
            {{ $aksi }}
        </p>


    </section>



    {{-- =====================================================
         AGENDA PEMANTAUAN
    ====================================================== --}}

    <section class="agenda-card">


        <div class="agenda-header">

            <h3 class="agenda-title">
                Agenda pemantauan
            </h3>


            <span class="agenda-count">

                {{ count($agenda) }}

                agenda

            </span>

        </div>


        <table class="agenda-table">

            <thead>

                <tr>

                    <th>
                        Isu
                    </th>

                    <th>
                        Posisi bulan ini
                    </th>

                    <th>
                        Telusuri
                    </th>

                </tr>

            </thead>


            <tbody>

                @foreach ($agenda as $a)

                    <tr>

                        <td>

                            <span class="issue-name">
                                {{ $a['isu'] }}
                            </span>

                        </td>


                        <td>

                            <span class="issue-position">
                                {{ $a['posisi'] }}
                            </span>

                        </td>


                        <td>

                            <a
                                class="agenda-button"
                                href="{{ $a['tautan'] }}"
                            >
                                {{ $a['label'] }}
                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>


    </section>


</div>

@endsection