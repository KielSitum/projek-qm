@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Analisis Temuan · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Analisis Temuan', 'judul' => 'Analisis Temuan', 'deskripsi' => 'Tren kelemahan per aktivitas dan temuan berulang yang terverifikasi.', 'ikon' => '🔎'])
<div class="tabs">
    <a href="{{ route('analisis-temuan.index') }}" @if($mode === 'tren') aria-current="page" @endif>Tren kelemahan per aktivitas</a>
    <a href="{{ route('analisis-temuan.index', ['mode' => 'berulang']) }}" @if($mode === 'berulang') aria-current="page" @endif>Temuan berulang terverifikasi</a>
</div>

@if ($mode === 'berulang')
    @forelse ($berulang as $b)
        <section class="panel">
            <h3>1 pengulangan terverifikasi · {{ $b['unit'] }}</h3>
            <table>
                <thead><tr><th>Tanggal</th><th>Bukti QA</th></tr></thead>
                <tbody>
                @foreach ($b['baris'] as $row)
                    <tr><td>{{ Fmt::tgl($row['tanggal']) }}</td><td>{{ $row['isi'] }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </section>
    @empty
        <section class="panel"><h3>0 pengulangan terverifikasi</h3>Belum ada temuan berulang yang terverifikasi.</section>
    @endforelse
@else
    <section class="panel">
        <h3>Jumlah temuan baru per aktivitas</h3>
        <table>
            <thead>
            <tr><th>Aktivitas / jenis penyimpangan</th>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr>
            </thead>
            <tbody>
            @foreach ($baris as $b)
                <tr><td>{{ $b['label'] }}</td>@foreach ($b['bulan'] as $n)<td>{{ $n }}</td>@endforeach</tr>
            @endforeach
            <tr><th>Total</th>@foreach ($total as $n)<th>{{ $n }}</th>@endforeach</tr>
            </tbody>
        </table>
    </section>
@endif
@endsection
