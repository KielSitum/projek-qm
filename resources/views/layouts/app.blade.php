<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Kinerja dan Mutu Audit')</title>
    <style>body{margin:0}</style>
    <link rel="stylesheet" href="{{ asset('css/portal-audit.css') }}">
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
    $metaDefault = 'Divisi Audit Internal · '.config('audit.label_periode').' · Posisi '.\Illuminate\Support\Carbon::parse(config('audit.periode_selesai'))->locale('id')->translatedFormat('j F');
    $user = auth()->user();
    if (! $user->isPindiv()) {
        $menu = array_values(array_filter($menu, fn ($m) => $m[0] !== 'perjalanan-dinas.index'));
    }
    $tampilanAktif = session('tampilan', 'pemimpin');
    $judulHalaman = collect($menu)->first(fn ($m) => request()->routeIs($m[0]) || request()->routeIs(explode('.', $m[0])[0].'.*'))[1] ?? 'Portal Kinerja dan Mutu Audit';
@endphp
<div id="qa-sumut-app">
<div class="window">
    <header class="brand">
        <span class="mark">Bank <b>Sumut</b></span>
        <strong>Portal Kinerja dan Mutu Audit</strong>
        <span class="demo">{{ $user->name }} · {{ $user->isPindiv() ? 'Pemimpin Divisi' : 'Auditor' }}
            <form method="POST" action="{{ route('logout') }}" style="display:inline;margin-left:8px">@csrf<button type="submit" class="btn">Keluar</button></form></span>
    </header>
    <div class="layout">
        <aside aria-label="Menu audit">
            @foreach ($menu as [$rute, $label])
                @php $aktif = request()->routeIs($rute) || request()->routeIs(explode('.', $rute)[0].'.*'); @endphp
                <a href="{{ route($rute) }}" @if($aktif) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </aside>
        <main>
            <div class="audit-hero">
                <img class="audit-building" alt="Ilustrasi isometrik gedung bank" src="{{ asset('images/gedung-audit.webp') }}">
                <div class="hero-copy">
                    <p class="meta">@yield('meta', $metaDefault)</p>
                    <h2>{{ $judulHalaman }}</h2>
                </div>
            </div>

            @if ($user->isPindiv())
            <form class="toolbar" method="POST" action="{{ route('tampilan.update') }}">
                @csrf
                <label>Tampilan
                    <select name="tampilan" onchange="this.form.submit()">
                        @foreach (config('audit.tampilan') as $key => $t)
                            <option value="{{ $key }}" @selected($key === $tampilanAktif)>{{ $t['label'] }}</option>
                        @endforeach
                    </select>
                </label>
                <noscript><button type="submit" class="btn">Terapkan</button></noscript>
            </form>
            @endif

            @if (session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="errors" role="alert">
                    <ul style="margin:0;padding-left:18px">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</div>
</body>
</html>
