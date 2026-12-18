@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'GAP Tindak Lanjut · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Tindak Lanjut', 'judul' => 'GAP Tindak Lanjut', 'deskripsi' => 'Pemantauan Temuan Yang Berklasifikasi High', 'ikon' => '✅'])

<form method="GET" action="{{ route('tindak-lanjut.index') }}" class="filter-bar gap-filter">
    <label class="f-item">
        <span class="f-label">Risiko</span>
        <select name="risiko" onchange="this.form.submit()">
            <option value="">Semua risiko</option>
            @foreach ($risikoLabel as $nilai => $label)
                <option value="{{ $nilai }}" @selected($nilai === $risiko)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="f-item">
        <span class="f-label">Tahun pemeriksaan</span>
        <select name="tahun" onchange="this.form.submit()">
            <option value="">Semua tahun</option>
            @foreach ($tahunPilihan as $t)
                <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
            @endforeach
        </select>
    </label>
    @if ($risiko || $tahun)
        <div class="f-actions"><a class="f-reset" href="{{ route('tindak-lanjut.index') }}">Atur ulang</a></div>
    @endif
</form>

<section class="panel">
    <h3>Temuan high risk lewat tenggat</h3>
    <table class="aud-table">
        <thead>
            <tr><th>Unit kerja</th><th>Temuan</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse ($tertunda as $r)
            <tr>
                <td>{{ $r->unitKerja->nama }}</td>
                <td>{{ $r->temuan?->jenis_penyimpangan ?? $r->temuan?->uraian ?? '-' }}</td>
                <td>{{ $r->status }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Tidak ada temuan high risk yang lewat tenggat.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
