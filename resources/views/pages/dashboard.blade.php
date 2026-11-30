@extends('layouts.app')
@section('title', 'Executive Summary · Portal Kinerja dan Mutu Audit')

@section('content')
<div class="metrics">
    <div class="metric"><span> Realisasi PKAT</span><strong>{{ $pkatPct }}%</strong><small>{{ $pkatTerbit }} dari {{ $pkatTotal }} penugasan terbit</small></div>
    <div class="metric"><span>Laporan tepat waktu</span><strong>{{ round($kpi['pct']) }}%</strong><small>{{ $kpi['dasar'] }}</small></div>
    <div class="metric"><span>Tindak lanjut</span><strong>{{ $tlPct }}%</strong><small>{{ $tlSelesai }} dari {{ $tlTotal }} terverifikasi</small></div>
    <div class="metric">
        <span>Risiko tinggi tertunda</span><strong>{{ $tertunda->count() }}</strong>
        <small>{{ $tertunda->map(fn ($r) => $r->kode.' · '.$r->unitKerja->nama)->implode(', ') ?: '—' }}</small>
    </div>
</div>

<div class="chartwrap">
    <section class="panel">
        <h3>Penerbitan LHA</h3>
        <small>Jumlah laporan final per bulan</small>
        @foreach ($perBulan as $b)
            <div class="chartrow">
                <span>{{ $b['bulan'] }}</span>
                <span class="track"><i style="width:{{ $b['jumlah'] / $maksBulan * 100 }}%"></i></span>
                <b>{{ $b['jumlah'] }}</b>
            </div>
        @endforeach
    </section>
    <section class="panel">
        <h3>Ketepatan pelaporan</h3>
        <small>LHA jatuh tempo · SLA {{ config('audit.sla_hari_kerja') }} hari kerja</small>
        <div class="donutrow">
            <div class="donut" style="background:conic-gradient(#2272b3 0 {{ $kpi['pct'] }}%,#ed812d {{ $kpi['pct'] }}% 100%)"><b>{{ round($kpi['pct']) }}%</b></div>
            <div>
                <span class="key"></span>Tepat waktu · {{ $kpi['on'] }}<br>
                <span class="key late"></span>Terlambat · {{ $kpi['total'] - $kpi['on'] }}
            </div>
        </div>
    </section>
</div>

<section class="panel">
    <h3>{{ $judulPosisi }}</h3>
    <p class="alert">{{ $aksi }}</p>
</section>

<section class="panel">
    <h3>Agenda pemantauan</h3>
    <table>
        <thead><tr><th>Isu</th><th>Posisi bulan ini</th><th>Telusuri</th></tr></thead>
        <tbody>
        @foreach ($agenda as $a)
            <tr>
                <td>{{ $a['isu'] }}</td>
                <td>{{ $a['posisi'] }}</td>
                <td><a class="btn" href="{{ $a['tautan'] }}">{{ $a['label'] }}</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
