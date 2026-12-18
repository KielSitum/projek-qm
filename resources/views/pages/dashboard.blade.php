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

.temuan-eksternal { grid-column: 1 / -1; }
.temuan-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 32px;
}
.temuan-grid .temuan-note { grid-column: 1 / -1; }
@media (max-width: 720px) {
    .temuan-grid { grid-template-columns: 1fr; }
}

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
        auto;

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


.rating-tahun select {

    height: 30px;

    padding: 0 8px;

    border: 1px solid #d6e0ea;

    border-radius: 8px;

    background: #fff;

    color: #16324d;

    font: inherit;

    font-size: 12px;

    font-weight: 600;

    cursor: pointer;

}


.rating-status b {

    color: #16324d;

    font-size: 13px;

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

<style>

/* =========================================================
   TAMPILAN MODERN · lapisan penyempurna
   (sengaja diletakkan setelah gaya dasar agar menimpanya)
   ========================================================= */

.executive-dashboard {
    --radius: 18px;
    --shadow-sm: 0 1px 2px rgba(16,42,67,.05), 0 6px 18px rgba(16,42,67,.05);
    --shadow-md: 0 2px 4px rgba(16,42,67,.06), 0 14px 30px rgba(16,42,67,.09);

    padding: 28px;
    background:
        radial-gradient(1000px 420px at 100% -10%, rgba(255,121,0,.07), transparent 60%),
        radial-gradient(900px 420px at -10% 0%, rgba(8,121,209,.08), transparent 60%),
        #f4f7fb;
}

/* Hilangkan lingkaran dekoratif yang menumpuk */
.executive-dashboard::before,
.executive-dashboard::after,
.executive-dashboard .dashboard-metric::before,
.executive-dashboard .dashboard-metric::after,
.executive-dashboard .priority-card::before,
.executive-dashboard .priority-card::after,
.executive-dashboard .dashboard-hero::after {
    display: none;
}

/* Muncul halus saat halaman dibuka */
@keyframes dash-naik {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: none; }
}

.executive-dashboard > *,
.executive-dashboard .dashboard-metric,
.executive-dashboard .dashboard-card {
    animation: dash-naik .5s ease backwards;
}

.executive-dashboard .dashboard-metric:nth-child(2) { animation-delay: .05s; }
.executive-dashboard .dashboard-metric:nth-child(3) { animation-delay: .10s; }
.executive-dashboard .dashboard-metric:nth-child(4) { animation-delay: .15s; }

@media (prefers-reduced-motion: reduce) {
    .executive-dashboard > *,
    .executive-dashboard .dashboard-metric,
    .executive-dashboard .dashboard-card { animation: none; }
}


/* ---------- HERO ---------- */

.executive-dashboard .dashboard-hero {
    min-height: 230px;
    margin-bottom: 22px;
    padding: 36px 44px;
    border-radius: 24px;
    border: 0;
    background:
        radial-gradient(520px 260px at 0% 100%, rgba(255,121,0,.22), transparent 70%),
        linear-gradient(115deg, #031a35 0%, #062b59 48%, #0754a6 100%);
    box-shadow: var(--shadow-md);
}

.executive-dashboard .dashboard-hero::before {
    width: 420px;
    height: 420px;
    right: 120px;
    top: -260px;
    border-width: 1px;
    border-color: rgba(255,255,255,.10);
    box-shadow:
        0 0 0 40px rgba(255,255,255,.022),
        0 0 0 80px rgba(255,255,255,.014);
}

.executive-dashboard .hero-content h1 {
    font-size: 40px;
    letter-spacing: -1.2px;
}

.executive-dashboard .hero-content p {
    color: rgba(255,255,255,.78);
    font-size: 14.5px;
}

.executive-dashboard .hero-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.executive-dashboard .hero-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border-radius: 999px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.16);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(6px);
}

.executive-dashboard .hero-chip svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: #ffa561;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Foto gedung memudar ke kiri menjadi latar hero */
.executive-dashboard .hero-decoration {
    position: absolute;
    inset: 0 0 0 auto;
    width: 46%;
    z-index: 1;
    pointer-events: none;
}

.executive-dashboard .hero-decoration img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: .55;
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 55%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 55%);
    mix-blend-mode: luminosity;
}

.executive-dashboard .hero-decoration::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(3,26,53,.0), rgba(255,121,0,.16));
}


/* ---------- KARTU METRIK ---------- */

.executive-dashboard .dashboard-metrics {
    gap: 18px;
    margin-bottom: 22px;
}

.executive-dashboard .dashboard-metric {
    min-height: 0;
    padding: 22px 22px 20px;
    border-radius: var(--radius);
    background: #fff;
    border: 1px solid #e3eaf2;
    border-top: 1px solid #e3eaf2;
    box-shadow: var(--shadow-sm);
}

.executive-dashboard .dashboard-metric:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.executive-dashboard .dashboard-metric.blue,
.executive-dashboard .dashboard-metric.green,
.executive-dashboard .dashboard-metric.purple,
.executive-dashboard .dashboard-metric.orange {
    border-top: 1px solid #e3eaf2;
}

.executive-dashboard .metric-icon {
    width: 46px;
    height: 46px;
    margin-bottom: 16px;
    border-radius: 14px;
}

.executive-dashboard .metric-icon svg {
    width: 22px;
    height: 22px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.1;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.executive-dashboard .blue   .metric-icon { color: #0b66c3; background: #e6f1fd; }
.executive-dashboard .green  .metric-icon { color: #0d9564; background: #e2f6ed; }
.executive-dashboard .purple .metric-icon { color: #6a49cc; background: #ede8fd; }
.executive-dashboard .orange .metric-icon { color: #e46500; background: #ffeedd; }

.executive-dashboard .metric-title {
    color: #5d7389;
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: .2px;
}

.executive-dashboard .metric-value {
    margin-bottom: 8px;
    font-size: 36px;
    letter-spacing: -1.2px;
}

.executive-dashboard .metric-description {
    max-width: 100%;
    color: #70859a;
}

.executive-dashboard .metric-bar {
    height: 6px;
    margin-top: 16px;
    overflow: hidden;
    border-radius: 999px;
    background: #eaf0f6;
}

.executive-dashboard .metric-bar i {
    display: block;
    height: 100%;
    border-radius: inherit;
    transition: width .8s cubic-bezier(.2,.8,.2,1);
}

.executive-dashboard .blue   .metric-bar i { background: linear-gradient(90deg, #0879d1, #28c4ee); }
.executive-dashboard .green  .metric-bar i { background: linear-gradient(90deg, #10a36b, #4fd6a0); }
.executive-dashboard .purple .metric-bar i { background: linear-gradient(90deg, #7655d6, #a58cf0); }


/* ---------- KARTU GRAFIK ---------- */

.executive-dashboard .dashboard-grid {
    gap: 18px;
    margin-bottom: 22px;
}

.executive-dashboard .dashboard-card {
    padding: 24px;
    border-radius: var(--radius);
    background: #fff;
    border: 1px solid #e3eaf2;
    box-shadow: var(--shadow-sm);
}

.executive-dashboard .dashboard-card-header {
    flex-wrap: wrap;
    gap: 8px 12px;
}

.executive-dashboard .dashboard-card-title {
    font-size: 17px;
    letter-spacing: -.2px;
}

.executive-dashboard .lha-track {
    height: 12px;
    border-radius: 999px;
    background: #edf2f7;
}

.executive-dashboard .lha-fill {
    border-radius: 999px;
    background: linear-gradient(90deg, #0879d1, #28c4ee);
    box-shadow: 0 2px 8px rgba(8,121,209,.28);
}

/* Audit rating: baris ringkas, filter tahun di pojok kanan atas */

.executive-dashboard .rating-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.executive-dashboard .rating-head .rating-tahun {
    flex: 0 0 auto;
    margin: 0;
}

.executive-dashboard .audit-rating {
    gap: 6px;
}

.executive-dashboard .rating-item {
    grid-template-columns: 10px 1fr auto;
    align-items: center;
    column-gap: 10px;
    row-gap: 5px;
    padding: 8px 12px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e8eef4;
    transition: border-color .2s ease, background .2s ease;
}

.executive-dashboard .rating-item:hover {
    background: #fff;
    border-color: #cfdceb;
}

.executive-dashboard .rating-dot {
    width: 9px;
    height: 9px;
    box-shadow: 0 0 0 3px rgba(16,42,67,.05);
}

.executive-dashboard .rating-name {
    color: #35506a;
    font-size: 12px;
    line-height: 1.3;
}

.executive-dashboard .rating-status {
    font-size: 11px;
    white-space: nowrap;
}

.executive-dashboard .rating-status b {
    font-size: 13px;
}

.executive-dashboard .rating-bar {
    grid-column: 1 / -1;
    height: 3px;
    overflow: hidden;
    border-radius: 999px;
    background: #e8eef4;
}

.executive-dashboard .rating-bar i {
    display: block;
    height: 100%;
    min-width: 0;
    border-radius: inherit;
    transition: width .8s cubic-bezier(.2,.8,.2,1);
}

.executive-dashboard .rating-note {
    margin-top: 4px;
    padding: 7px 10px;
    border-radius: 8px;
    background: #f1f6fb;
    color: #6a8097;
    font-size: 11px;
    line-height: 1.5;
    text-align: left;
}

.executive-dashboard .rating-tahun select {
    height: 30px;
    padding: 0 10px;
    border-radius: 999px;
    background: #f4f8fc;
    font-size: 12px;
}


/* ---------- PRIORITAS ---------- */

.executive-dashboard .priority-card {
    margin-bottom: 22px;
    padding: 22px 26px;
    border-radius: var(--radius);
    border: 1px solid #ffdcbc;
    border-left: 6px solid #ff7900;
    background: linear-gradient(100deg, #fff6ec 0%, #fffaf5 60%, #fff 100%);
    box-shadow: var(--shadow-sm);
}

.executive-dashboard .priority-icon {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: #ffe9d4;
}

.executive-dashboard .priority-text {
    font-size: 13.5px;
}


/* ---------- AGENDA ---------- */

.executive-dashboard .agenda-card {
    padding: 26px;
    border-radius: var(--radius);
    background: #fff;
    border: 1px solid #e3eaf2;
    box-shadow: var(--shadow-sm);
}

.executive-dashboard .agenda-table thead th {
    padding: 12px 16px;
    background: #f4f8fc;
    color: #6a8097;
    font-size: 11px;
    letter-spacing: .8px;
    border-bottom: 1px solid #e3eaf2;
}

.executive-dashboard .agenda-table thead th:first-child { border-radius: 12px 0 0 12px; }
.executive-dashboard .agenda-table thead th:last-child  { border-radius: 0 12px 12px 0; }

.executive-dashboard .agenda-table tbody td {
    padding: 16px;
    border-bottom: 1px solid #edf2f7;
}

.executive-dashboard .agenda-table tbody tr:hover {
    background: #f8fbfe;
}

.executive-dashboard .agenda-button {
    min-width: 0;
    padding: 8px 16px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid #cfe0f0;
    color: #0b5cae;
}

.executive-dashboard .agenda-button::after {
    content: "→";
    margin-left: 7px;
    transition: transform .2s ease;
}

.executive-dashboard .agenda-button:hover {
    background: #0754a6;
    border-color: #0754a6;
    color: #fff;
    transform: none;
    box-shadow: 0 6px 14px rgba(7,84,166,.22);
}

.executive-dashboard .agenda-button:hover::after {
    transform: translateX(3px);
}


/* ---------- RESPONSIF ---------- */

@media (max-width: 900px) {
    .executive-dashboard .hero-decoration { display: block; width: 100%; opacity: .45; }
    .executive-dashboard .dashboard-hero { padding: 30px 26px; }
}

@media (max-width: 650px) {
    .executive-dashboard { padding: 14px; }
    .executive-dashboard .hero-content h1 { font-size: 30px; }
}

</style>


<style>

/* =========================================================
   WARNA · MOTIF · GERAK  (biru & oranye)
   ========================================================= */

.executive-dashboard {
    --glow-biru: 0 14px 34px rgba(8,121,209,.22);
    --glow-oranye: 0 14px 34px rgba(255,121,0,.24);

    /* Latar bermotif titik halus */
    background:
        radial-gradient(900px 420px at 100% -8%, rgba(255,121,0,.13), transparent 60%),
        radial-gradient(900px 460px at -8% 0%, rgba(8,121,209,.15), transparent 60%),
        radial-gradient(rgba(7,84,166,.10) 1.2px, transparent 1.4px) 0 0 / 22px 22px,
        #f2f6fb;
}

/* Semua kotak: bergerak saat disorot dan menekan saat diklik */
.executive-dashboard .dashboard-metric,
.executive-dashboard .dashboard-card,
.executive-dashboard .priority-card,
.executive-dashboard .agenda-card,
.executive-dashboard .rating-item {
    transition:
        transform .28s cubic-bezier(.2,.8,.2,1),
        box-shadow .28s ease,
        border-color .28s ease,
        background .28s ease;
    will-change: transform;
}

.executive-dashboard .dashboard-metric {
    display: block;
    color: inherit;
    text-decoration: none;
    cursor: pointer;
}

.executive-dashboard .dashboard-metric:hover {
    transform: translateY(-7px) scale(1.012);
}

.executive-dashboard .dashboard-card:hover,
.executive-dashboard .priority-card:hover,
.executive-dashboard .agenda-card:hover {
    transform: translateY(-4px);
}

.executive-dashboard .rating-item:hover {
    transform: translateX(5px);
}

.executive-dashboard .dashboard-metric:active,
.executive-dashboard .dashboard-card:active,
.executive-dashboard .priority-card:active,
.executive-dashboard .agenda-card:active {
    transform: translateY(-1px) scale(.985);
    transition-duration: .08s;
}

.executive-dashboard .dashboard-metric:focus-visible {
    outline: 3px solid rgba(255,121,0,.55);
    outline-offset: 3px;
}

/* Panah kecil yang muncul di pojok kartu metrik */
.executive-dashboard .dashboard-metric .metric-title::after {
    content: "↗";
    position: absolute;
    top: 18px;
    right: 18px;
    z-index: 2;
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: rgba(255,255,255,.85);
    color: var(--tema);
    font-size: 14px;
    font-weight: 800;
    opacity: 0;
    transform: translate(-6px, 6px);
    transition: opacity .25s ease, transform .25s ease;
}

.executive-dashboard .dashboard-metric:hover .metric-title::after {
    opacity: 1;
    transform: none;
}


/* ---------- HERO: tambah motif titik oranye ---------- */

.executive-dashboard .dashboard-hero::after {
    display: block;
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 340px;
    height: 170px;
    border: 0;
    border-radius: 0;
    background: radial-gradient(rgba(255,157,69,.55) 1.6px, transparent 1.8px) 0 0 / 16px 16px;
    -webkit-mask-image: radial-gradient(ellipse at 0% 100%, #000 0%, transparent 70%);
            mask-image: radial-gradient(ellipse at 0% 100%, #000 0%, transparent 70%);
    pointer-events: none;
}

.executive-dashboard .dashboard-hero {
    border-bottom: 4px solid #ff7900;
}


/* ---------- KARTU METRIK: selang-seling biru dan oranye ---------- */

.executive-dashboard .dashboard-metric {
    --tema: #0879d1;
    --tema2: #28c4ee;
    --tint: #e6f2fe;
    --pola: rgba(8,121,209,.20);
    border: 1px solid color-mix(in srgb, var(--tema) 22%, #fff);
    background:
        linear-gradient(150deg, #ffffff 0%, var(--tint) 100%);
}

.executive-dashboard .dashboard-metric.green  { --tema: #f07a10; --tema2: #ffb25e; --tint: #fff0e0; --pola: rgba(255,121,0,.22); }
.executive-dashboard .dashboard-metric.purple { --tema: #0b9fd6; --tema2: #5fd6f6; --tint: #e3f7fd; --pola: rgba(22,169,223,.24); }
.executive-dashboard .dashboard-metric.orange { --tema: #e86100; --tema2: #ff9a3c; --tint: #ffe9d8; --pola: rgba(255,121,0,.26); }

.executive-dashboard .dashboard-metric:hover {
    border-color: var(--tema);
    box-shadow: 0 16px 36px color-mix(in srgb, var(--tema) 30%, transparent);
}

/* Garis warna di sisi atas */
.executive-dashboard .dashboard-metric::before {
    display: block;
    content: "";
    position: absolute;
    left: 0; right: 0; top: 0;
    width: auto; height: 5px;
    border-radius: 0;
    background: linear-gradient(90deg, var(--tema), var(--tema2));
}

/* Motif di pojok kanan atas, berbeda untuk tiap kartu */
.executive-dashboard .dashboard-metric::after {
    display: block;
    content: "";
    position: absolute;
    right: 0; top: 0;
    width: 170px; height: 150px;
    border: 0; border-radius: 0;
    pointer-events: none;
    -webkit-mask-image: radial-gradient(circle at 100% 0%, #000 0%, transparent 72%);
            mask-image: radial-gradient(circle at 100% 0%, #000 0%, transparent 72%);
    background: radial-gradient(var(--pola) 1.6px, transparent 1.8px) 0 0 / 14px 14px;
}

.executive-dashboard .dashboard-metric.green::after {
    background: repeating-linear-gradient(135deg, var(--pola) 0 2px, transparent 2px 11px);
}

.executive-dashboard .dashboard-metric.purple::after {
    background: repeating-radial-gradient(circle at 100% 0%, var(--pola) 0 2px, transparent 2px 13px);
}

.executive-dashboard .dashboard-metric.orange::after {
    background:
        linear-gradient(var(--pola) 1px, transparent 1px) 0 0 / 15px 15px,
        linear-gradient(90deg, var(--pola) 1px, transparent 1px) 0 0 / 15px 15px;
}

.executive-dashboard .dashboard-metric > * { position: relative; z-index: 1; }

.executive-dashboard .blue   .metric-icon { color: #fff; background: linear-gradient(135deg, #0879d1, #28c4ee); box-shadow: 0 8px 18px rgba(8,121,209,.35); }
.executive-dashboard .green  .metric-icon { color: #fff; background: linear-gradient(135deg, #f07a10, #ffb25e); box-shadow: 0 8px 18px rgba(255,121,0,.35); }
.executive-dashboard .purple .metric-icon { color: #fff; background: linear-gradient(135deg, #0b9fd6, #5fd6f6); box-shadow: 0 8px 18px rgba(22,169,223,.35); }
.executive-dashboard .orange .metric-icon { color: #fff; background: linear-gradient(135deg, #e86100, #ff9a3c); box-shadow: 0 8px 18px rgba(255,121,0,.38); }

.executive-dashboard .dashboard-metric:hover .metric-icon {
    transform: rotate(-8deg) scale(1.08);
}

.executive-dashboard .metric-icon { transition: transform .3s cubic-bezier(.2,.8,.2,1); }

.executive-dashboard .metric-value { color: var(--tema); }

.executive-dashboard .blue   .metric-bar i,
.executive-dashboard .green  .metric-bar i,
.executive-dashboard .purple .metric-bar i { background: linear-gradient(90deg, var(--tema), var(--tema2)); }

.executive-dashboard .metric-bar { background: rgba(255,255,255,.75); box-shadow: inset 0 0 0 1px rgba(16,42,67,.06); }


/* ---------- KARTU GRAFIK / RATING ---------- */

.executive-dashboard .dashboard-card {
    background:
        radial-gradient(rgba(8,121,209,.09) 1.3px, transparent 1.5px) 100% 0 / 14px 14px no-repeat,
        linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
    border-color: #d9e6f2;
}

.executive-dashboard .dashboard-card {
    background-size: 150px 110px, auto;
}

.executive-dashboard .dashboard-card::before {
    content: "";
    position: absolute;
    left: 0; right: 0; top: 0;
    height: 5px;
    background: linear-gradient(90deg, #0879d1, #28c4ee 55%, #ff9d45 100%);
}

.executive-dashboard .dashboard-card:hover {
    border-color: #9cc6ec;
    box-shadow: var(--glow-biru);
}

.executive-dashboard .dashboard-card:nth-of-type(2n):hover {
    border-color: #ffc590;
    box-shadow: var(--glow-oranye);
}

.executive-dashboard .lha-fill {
    background: linear-gradient(90deg, #0879d1, #28c4ee 60%, #ff9d45);
}

.executive-dashboard .lha-row:hover .lha-number { color: #ff7900; }

.executive-dashboard .rating-item {
    background: linear-gradient(90deg, #f4f9ff, #fff);
}

.executive-dashboard .rating-item:hover {
    border-color: #ffbf86;
    box-shadow: 0 6px 16px rgba(255,121,0,.14);
}


/* ---------- PRIORITAS: oranye bermotif garis miring ---------- */

.executive-dashboard .priority-card {
    background:
        repeating-linear-gradient(135deg, rgba(255,121,0,.07) 0 2px, transparent 2px 14px),
        linear-gradient(100deg, #fff1e1 0%, #fff8f0 55%, #ffffff 100%);
}

.executive-dashboard .priority-card:hover {
    border-color: #ff9d45;
    box-shadow: var(--glow-oranye);
}

.executive-dashboard .priority-icon {
    color: #fff;
    background: linear-gradient(135deg, #ff7900, #ffa24a);
    box-shadow: 0 8px 18px rgba(255,121,0,.35);
}


/* ---------- AGENDA ---------- */

.executive-dashboard .agenda-card {
    background:
        radial-gradient(rgba(255,121,0,.10) 1.3px, transparent 1.5px) 100% 0 / 14px 14px no-repeat,
        linear-gradient(180deg, #ffffff, #f8fbff);
    background-size: 160px 110px, auto;
    border-color: #d9e6f2;
}

.executive-dashboard .agenda-card::before {
    content: "";
    position: absolute;
    left: 0; right: 0; top: 0;
    height: 5px;
    background: linear-gradient(90deg, #ff7900, #ff9d45 45%, #0879d1 100%);
}

.executive-dashboard .agenda-card:hover {
    border-color: #ffc590;
    box-shadow: var(--glow-oranye);
}

.executive-dashboard .agenda-table tbody tr:hover {
    background: linear-gradient(90deg, #fff4e8, #f4f9ff);
}

.executive-dashboard .agenda-table tbody tr:hover .issue-name { color: #e86100; }

.executive-dashboard .agenda-count {
    background: linear-gradient(135deg, #ff7900, #ffa24a);
    border: 0;
    color: #fff;
    box-shadow: 0 6px 14px rgba(255,121,0,.28);
}

.executive-dashboard .agenda-button:hover {
    background: linear-gradient(135deg, #ff7900, #ff9d45);
    border-color: #ff7900;
    box-shadow: 0 8px 16px rgba(255,121,0,.30);
}

@media (prefers-reduced-motion: reduce) {
    .executive-dashboard .dashboard-metric,
    .executive-dashboard .dashboard-card,
    .executive-dashboard .priority-card,
    .executive-dashboard .agenda-card,
    .executive-dashboard .rating-item,
    .executive-dashboard .metric-icon { transition: none; }
    .executive-dashboard .dashboard-metric:hover,
    .executive-dashboard .dashboard-card:hover,
    .executive-dashboard .priority-card:hover,
    .executive-dashboard .agenda-card:hover,
    .executive-dashboard .rating-item:hover,
    .executive-dashboard .dashboard-metric:hover .metric-icon { transform: none; }
}

</style>


<style>

/* =========================================================
   PENATAAN AKHIR · kartu metrik ringkas, corak dikurangi dan diseragamkan
   ========================================================= */

/* ---------- Latar halaman: titik lebih jarang dan lebih tipis ---------- */

.executive-dashboard {
    padding: 24px;
    background:
        radial-gradient(900px 400px at 100% -8%, rgba(255,121,0,.09), transparent 60%),
        radial-gradient(900px 440px at -8% 0%, rgba(8,121,209,.10), transparent 60%),
        radial-gradient(rgba(7,84,166,.055) 1.1px, transparent 1.3px) 0 0 / 28px 28px,
        #f3f7fb;
}


/* ---------- Hero: sedikit lebih rendah, satu motif titik saja ---------- */

.executive-dashboard .dashboard-hero {
    min-height: 200px;
    margin-bottom: 18px;
    padding: 30px 40px;
}

.executive-dashboard .dashboard-hero::before {
    display: none;
}

.executive-dashboard .dashboard-hero::after {
    width: 260px;
    height: 120px;
    opacity: .6;
}

.executive-dashboard .hero-content h1 {
    font-size: 36px;
}

.executive-dashboard .hero-chips {
    margin-top: 16px;
}


/* ---------- Empat kartu metrik: ringkas, ikon di samping ---------- */

.executive-dashboard .dashboard-metrics {
    gap: 14px;
    margin-bottom: 18px;
}

.executive-dashboard .dashboard-metric {
    display: grid;
    grid-template-columns: 42px minmax(0, 1fr);
    grid-template-areas:
        "ikon judul"
        "ikon nilai"
        "ket  ket"
        "bar  bar";
    column-gap: 12px;
    align-items: center;
    min-height: 0;
    padding: 14px 16px 14px;
    border-radius: 14px;
}

.executive-dashboard .dashboard-metric::before {
    height: 4px;
}

.executive-dashboard .dashboard-metric:hover {
    transform: translateY(-5px) scale(1.01);
}

.executive-dashboard .metric-icon {
    grid-area: ikon;
    align-self: center;
    width: 42px;
    height: 42px;
    margin: 0;
    border-radius: 12px;
}

.executive-dashboard .metric-icon svg {
    width: 20px;
    height: 20px;
}

.executive-dashboard .metric-title {
    grid-area: judul;
    margin: 0;
    padding-right: 26px;
    font-size: 11.5px;
    line-height: 1.3;
}

.executive-dashboard .dashboard-metric .metric-title::after {
    top: 12px;
    right: 12px;
    width: 24px;
    height: 24px;
    font-size: 12px;
}

.executive-dashboard .metric-value {
    grid-area: nilai;
    margin: 2px 0 0;
    font-size: 26px;
    letter-spacing: -.8px;
}

.executive-dashboard .metric-description {
    grid-area: ket;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
    margin-top: 10px;
    font-size: 11.5px;
    line-height: 1.45;
}

.executive-dashboard .metric-bar {
    grid-area: bar;
    height: 5px;
    margin-top: 9px;
}

/* Corak kartu: satu jenis (titik) untuk semua, kecil dan samar */
.executive-dashboard .dashboard-metric::after,
.executive-dashboard .dashboard-metric.green::after,
.executive-dashboard .dashboard-metric.purple::after,
.executive-dashboard .dashboard-metric.orange::after {
    width: 110px;
    height: 80px;
    opacity: .55;
    background: radial-gradient(var(--pola) 1.4px, transparent 1.6px) 0 0 / 12px 12px;
}


/* ---------- Kartu lain: corak titik seragam, lebih samar ---------- */

.executive-dashboard .dashboard-grid,
.executive-dashboard .priority-card,
.executive-dashboard .dashboard-metrics {
    margin-bottom: 18px;
}

.executive-dashboard .dashboard-card,
.executive-dashboard .agenda-card {
    padding: 22px;
    background:
        radial-gradient(rgba(8,121,209,.07) 1.2px, transparent 1.4px) 100% 0 / 12px 12px no-repeat,
        linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    background-size: 120px 80px, auto;
}

.executive-dashboard .dashboard-card::before,
.executive-dashboard .agenda-card::before {
    height: 4px;
}

.executive-dashboard .priority-card {
    background:
        repeating-linear-gradient(135deg, rgba(255,121,0,.04) 0 2px, transparent 2px 18px),
        linear-gradient(100deg, #fff1e1 0%, #fff8f0 55%, #ffffff 100%);
}

@media (max-width: 1150px) {
    .executive-dashboard .dashboard-metrics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .executive-dashboard .dashboard-metrics {
        grid-template-columns: 1fr;
    }
}

</style>

<style>

/* Kartu judul Executive Summary: ukuran sama dengan kartu judul halaman lain */

.executive-dashboard .dashboard-hero {
    min-height: 150px;
    margin-bottom: 18px;
    padding: 26px 34px;
    border-radius: 22px;
}

.executive-dashboard .hero-label {
    margin-bottom: 12px;
    padding: 7px 14px;
}

.executive-dashboard .hero-content h1 {
    margin: 0 0 8px;
    font-size: 30px;
    letter-spacing: -.6px;
}

.executive-dashboard .hero-content p {
    max-width: 690px;
    font-size: 14px;
    line-height: 1.7;
}

.executive-dashboard .hero-decoration {
    width: 40%;
}

.executive-dashboard .dashboard-hero::after {
    width: 220px;
    height: 100px;
}

@media (max-width: 650px) {
    .executive-dashboard .dashboard-hero {
        padding: 22px 20px;
    }

    .executive-dashboard .hero-content h1 {
        font-size: 24px;
    }

    .executive-dashboard .hero-content p {
        font-size: 13px;
    }
}

</style>

<style>

/* Kartu Audit Rating: paling ringkas, satu baris per tingkatan */

.executive-dashboard .dashboard-card:has(.audit-rating) {
    align-self: start;
    padding: 16px 18px 14px;
}

.executive-dashboard .dashboard-card:has(.audit-rating) .dashboard-card-header {
    margin-bottom: 10px;
}

.executive-dashboard .dashboard-card:has(.audit-rating) .dashboard-card-title {
    font-size: 15px;
}

.executive-dashboard .dashboard-card:has(.audit-rating) .dashboard-card-title::before {
    height: 18px;
}

.executive-dashboard .dashboard-card:has(.audit-rating) .dashboard-card-subtitle {
    margin-top: 4px;
    font-size: 11px;
}

.executive-dashboard .audit-rating {
    gap: 4px;
}

.executive-dashboard .rating-item {
    grid-template-columns: 8px 1fr auto;
    column-gap: 9px;
    row-gap: 0;
    padding: 5px 10px;
    border-radius: 8px;
}

.executive-dashboard .rating-dot {
    width: 8px;
    height: 8px;
    box-shadow: none;
}

.executive-dashboard .rating-name {
    font-size: 11.5px;
}

.executive-dashboard .rating-status {
    font-size: 10.5px;
}

.executive-dashboard .rating-status b {
    font-size: 12px;
}

/* Batang porsi dan catatan disembunyikan agar kartu tidak makan tempat */
.executive-dashboard .rating-bar,
.executive-dashboard .rating-note {
    display: none;
}

.executive-dashboard .rating-tahun select {
    height: 26px;
    padding: 0 8px;
    font-size: 11px;
}

</style>

<style>

/* Kartu Prioritas dan Agenda Pemantauan: ringkas dan berukuran sama */

.executive-dashboard .priority-card,
.executive-dashboard .agenda-card {
    position: relative;
    overflow: hidden;
    margin: 0 0 14px;
    padding: 16px 20px 14px;
    border-radius: 14px;
    border: 1px solid #ffdcbc;
    border-left: 1px solid #ffdcbc;
    box-shadow: 0 1px 2px rgba(16, 42, 67, .05), 0 6px 16px rgba(16, 42, 67, .05);
}

.executive-dashboard .agenda-card {
    border-color: #ffdcbc;
    margin-bottom: 0;
}

/* Garis aksen oranye di atas, sama untuk keduanya */
.executive-dashboard .priority-card::before,
.executive-dashboard .agenda-card::before {
    content: "";
    display: block;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    width: auto;
    height: 4px;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    background: linear-gradient(90deg, #ff7900, #ffa24a 55%, #ffd2a6);
}

/* Header: tinggi, ikon, dan judul seragam */
.executive-dashboard .priority-header,
.executive-dashboard .agenda-header {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 32px;
    margin: 0 0 8px;
}

.executive-dashboard .agenda-header {
    justify-content: space-between;
}

.executive-dashboard .priority-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    font-size: 15px;
}

.executive-dashboard .priority-title,
.executive-dashboard .agenda-title {
    margin: 0;
    color: #082f5c;
    font-size: 14.5px;
    font-weight: 800;
    line-height: 1.3;
}

.executive-dashboard .agenda-title::before {
    width: 4px;
    height: 17px;
}

.executive-dashboard .priority-text {
    margin: 0;
    padding-left: 42px;
    font-size: 12.5px;
    line-height: 1.6;
}

.executive-dashboard .agenda-count {
    padding: 5px 11px;
    font-size: 10.5px;
}

/* Tabel agenda lebih rapat */
.executive-dashboard .agenda-table thead th {
    padding: 8px 14px;
    font-size: 10.5px;
}

.executive-dashboard .agenda-table tbody td {
    padding: 9px 14px;
    font-size: 12.5px;
    line-height: 1.45;
}

.executive-dashboard .issue-name,
.executive-dashboard .issue-position {
    font-size: 12.5px;
}

.executive-dashboard .agenda-button {
    padding: 6px 13px;
    font-size: 11.5px;
}

@media (max-width: 650px) {
    .executive-dashboard .priority-card,
    .executive-dashboard .agenda-card {
        padding: 14px 14px 12px;
    }

    .executive-dashboard .priority-text {
        padding-left: 0;
    }
}

</style>

<style>

/* Filter tahun Audit Rating: angka tidak terpotong, panah rapi */

.executive-dashboard .rating-head .rating-tahun {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    margin: 0;
}

.executive-dashboard .rating-tahun select {
    -webkit-appearance: none;
       -moz-appearance: none;
            appearance: none;
    box-sizing: border-box;
    min-width: 112px;
    height: 32px;
    padding: 0 30px 0 14px;
    border: 1px solid #cfe0f0;
    border-radius: 999px;
    background:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%230754a6' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")
        no-repeat right 12px center / 10px 6px,
        #f4f8fc;
    color: #16324d;
    font: inherit;
    font-size: 12px;
    font-weight: 700;
    line-height: 30px;
    text-overflow: clip;
    cursor: pointer;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.executive-dashboard .rating-tahun select:hover {
    border-color: #ff9d45;
}

.executive-dashboard .rating-tahun select:focus-visible {
    outline: none;
    border-color: #ff7900;
    box-shadow: 0 0 0 3px rgba(255, 121, 0, .20);
}

</style>

<style>

/* Filter tahun: ikon naik-turun menandakan tahun bisa diganti */

.executive-dashboard .tahun-pilih {
    position: relative;
    display: inline-flex;
    align-items: center;
}

.executive-dashboard .tahun-pilih select {
    padding: 0 34px 0 14px;
    background: #f4f8fc;
    background-image: none;
}

.executive-dashboard .tahun-ikon {
    position: absolute;
    right: 11px;
    top: 50%;
    width: 15px;
    height: 15px;
    margin-top: -7.5px;
    fill: none;
    stroke: #0754a6;
    stroke-width: 2.4;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
    transition: stroke .2s ease;
}

.executive-dashboard .tahun-pilih:hover .tahun-ikon,
.executive-dashboard .tahun-pilih:focus-within .tahun-ikon {
    stroke: #ff7900;
}

</style>

<style>

/* Filter tahun: angka di kiri, ikon di zona sendiri di kanan (dipisah garis tipis) */

.executive-dashboard .tahun-pilih {
    display: inline-flex;
}

.executive-dashboard .tahun-pilih select {
    min-width: 136px;
    height: 32px;
    padding: 0 46px 0 16px;
    text-align: left;
    text-align-last: left;
}

/* Garis pemisah antara angka dan ikon */
.executive-dashboard .tahun-pilih::after {
    content: "";
    position: absolute;
    right: 36px;
    top: 7px;
    bottom: 7px;
    width: 1px;
    background: #d3e1ef;
    pointer-events: none;
}

/* Ikon di tengah zona 36px di sisi kanan */
.executive-dashboard .tahun-ikon {
    right: 10px;
    width: 16px;
    height: 16px;
    margin-top: -8px;
    stroke-width: 2.2;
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


    </section>



    {{-- =====================================================
         METRIC CARDS
    ====================================================== --}}

    <div class="dashboard-metrics">


        {{-- =================================================
             REALISASI PKAT
        ================================================== --}}

        <a class="dashboard-metric blue" href="{{ route('pkat.index') }}" aria-label="Buka PKAT &amp; Audit Rating">

            <div class="metric-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg>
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

            <div class="metric-bar" aria-hidden="true"><i style="width: {{ $pkatPct }}%"></i></div>

        </a>



        {{-- =================================================
             KETEPATAN LAPORAN
             Menggunakan data $kpi yang sama seperti
             Laporan tepat waktu sebelumnya.
        ================================================== --}}

        <a class="dashboard-metric green" href="{{ route('pkat.index') }}" aria-label="Buka SLA pelaporan">

            <div class="metric-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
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

            <div class="metric-bar" aria-hidden="true"><i style="width: {{ round($kpi['pct']) }}%"></i></div>

        </a>



        {{-- =================================================
             TINDAK LANJUT
        ================================================== --}}

        <a class="dashboard-metric purple" href="{{ route('tindak-lanjut.index') }}" aria-label="Buka GAP tindak lanjut">

            <div class="metric-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg>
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

            <div class="metric-bar" aria-hidden="true"><i style="width: {{ $tlPct }}%"></i></div>

        </a>



        {{-- =================================================
             RISIKO TINGGI
        ================================================== --}}

        <a class="dashboard-metric orange" href="{{ route('tindak-lanjut.index', ['status' => 'tertunda']) }}" aria-label="Buka rekomendasi tertunda">

            <div class="metric-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l9 16H3z"/><path d="M12 10v4M12 17.5v.5"/></svg>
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

        </a>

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

            <div class="dashboard-card-header rating-head">

                <div class="rating-head-teks">

                    <h3 class="dashboard-card-title">
                        Audit Rating
                    </h3>

                    <span class="dashboard-card-subtitle">
                        Dari rating audit · {{ $ratingTotal }} unit dinilai
                    </span>

                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="rating-tahun">
                    <input type="hidden" name="temuan_tahun" value="{{ $temuanTahun }}">
                    <span class="tahun-pilih">
                        <select name="rating_tahun" aria-label="Tahun audit rating" onchange="this.form.submit()">
                            @foreach ($opsiTahunRating as $th)
                                <option value="{{ $th }}" @selected($th === $ratingTahun)>Tahun {{ $th }}</option>
                            @endforeach
                        </select>
                        <svg class="tahun-ikon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 9.5l4-4 4 4"/>
                            <path d="M8 14.5l4 4 4-4"/>
                        </svg>
                    </span>
                </form>

            </div>


            <div class="audit-rating">

                @php
                    $kelasRating = ['Strong' => 'rating-strong', 'Satisfactory' => 'rating-satisfactory', 'Need Improvement' => 'rating-improvement', 'Need Significant Improvement' => 'rating-significant', 'Unsatisfactory' => 'rating-unsatisfactory'];
                @endphp

                @foreach ($ratingHitung as $nama => $jumlah)
                    <div class="rating-item">
                        <span class="rating-dot {{ $kelasRating[$nama] ?? '' }}"></span>
                        <span class="rating-name">{{ $nama }}</span>
                        <span class="rating-status">
                            <b>{{ $jumlah }}</b> unit
                            @if ($ratingTotal > 0)· {{ round(100 * $jumlah / $ratingTotal) }}%@endif
                        </span>
                        <span class="rating-bar" aria-hidden="true">
                            <i class="{{ $kelasRating[$nama] ?? '' }}" style="width: {{ $ratingTotal > 0 ? round(100 * $jumlah / $ratingTotal) : 0 }}%"></i>
                        </span>
                    </div>
                @endforeach

                <div class="rating-note">
                    Jumlah unit per tingkatan mengikuti rating audit tahun {{ $ratingTahun }}
                    yang diinput di halaman PKAT &amp; Audit Rating.
                </div>

            </div>

        </section>

        {{-- TEMUAN PIHAK EKSTERNAL --}}
        <section class="dashboard-card temuan-eksternal">
            @php $temuanTotal = $temuanSelesai + $temuanProses; @endphp
            <div class="dashboard-card-header rating-head">
                <div class="rating-head-teks">
                    <h3 class="dashboard-card-title">Temuan Pihak Eksternal</h3>
                    <span class="dashboard-card-subtitle">
                        Tahun {{ $temuanTahun }} · {{ $temuanTotal }} temuan dari Laporan Wajib
                    </span>
                </div>
                <form method="GET" action="{{ route('dashboard') }}" class="rating-tahun">
                    <input type="hidden" name="rating_tahun" value="{{ $ratingTahun }}">
                    <span class="tahun-pilih">
                        <select name="temuan_tahun" aria-label="Tahun temuan" onchange="this.form.submit()">
                            @foreach ($opsiTahunTemuan as $th)
                                <option value="{{ $th }}" @selected($th === $temuanTahun)>Tahun {{ $th }}</option>
                            @endforeach
                        </select>
                        <svg class="tahun-ikon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 9.5l4-4 4 4"/>
                            <path d="M8 14.5l4 4 4-4"/>
                        </svg>
                    </span>
                </form>
            </div>
            <div class="audit-rating temuan-grid">
                @foreach (['Selesai' => [$temuanSelesai, 'rating-strong'], 'Dalam proses' => [$temuanProses, 'rating-improvement']] as $nama => [$jumlah, $kelas])
                    <div class="rating-item">
                        <span class="rating-dot {{ $kelas }}"></span>
                        <span class="rating-name">{{ $nama }}</span>
                        <span class="rating-status">
                            <b>{{ $jumlah }}</b> temuan
                            @if ($temuanTotal > 0)· {{ round(100 * $jumlah / $temuanTotal) }}%@endif
                        </span>
                        <span class="rating-bar" aria-hidden="true">
                            <i class="{{ $kelas }}" style="width: {{ $temuanTotal > 0 ? round(100 * $jumlah / $temuanTotal) : 0 }}%"></i>
                        </span>
                    </div>
                @endforeach
                <div class="rating-note temuan-note">
                    Status temuan mengikuti catatan penilaian pihak eksternal (Penilaian Kantor dan ISO SMM 9001) di Laporan Wajib.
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