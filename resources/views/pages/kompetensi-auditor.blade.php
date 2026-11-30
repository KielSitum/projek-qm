@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Kompetensi Auditor · Portal Kinerja dan Mutu Audit')

@section('content')
@if ($individual && $bisaFilter)
    <form class="panel" method="GET" action="{{ route('kompetensi-auditor.index') }}">
        <div class="auditor-filters">
            <label>Nama auditor
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama auditor" autocomplete="off">
            </label>
            <label>Jabatan
                <select name="jabatan" onchange="this.form.submit()">
                    <option value="">Semua jabatan</option>
                    @foreach ($jabatans as $j)
                        <option @selected($j === $jabatan)>{{ $j }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn" style="min-height:42px">Cari</button>
            <a class="btn" id="qa-clear" href="{{ route('kompetensi-auditor.index') }}" style="min-height:42px;padding-top:10px">Reset filter</a>
        </div>
    </form>
@endif
@if ($individual)
    <small>{{ $entries->count() }} dari {{ $totalAuditor }} auditor · Data simulasi</small>
@endif

@if ($entries->isEmpty())
    <section class="panel"><h3>Auditor tidak ditemukan</h3>Coba nama lain atau pilih semua jabatan.</section>
@else
    <section class="panel">
        <h3>Penilaian QA</h3>
        <table>
            @if ($individual)
                <thead><tr><th>Nama auditor</th><th>Jabatan</th><th>Skor individu</th></tr></thead>
                <tbody>
                @foreach ($entries as $e)
                    <tr><td>{{ $e['auditor']->nama }}</td><td>{{ $e['auditor']->jabatan }}</td><td>{{ Fmt::angka($e['skor']) }}</td></tr>
                @endforeach
                </tbody>
            @else
                <thead><tr><th>Portofolio</th><th>Rerata individu</th></tr></thead>
                <tbody>
                @foreach ($entries as $e)
                    <tr><td>{{ $e['nama'] }}</td><td>{{ Fmt::angka($rerata) }}</td></tr>
                @endforeach
                </tbody>
            @endif
        </table>
    </section>

    @foreach ($entries as $e)
        <details>
            <summary>{{ $e['nama'] }} · Rincian parameter</summary>
            <table>
                <thead><tr><th>Parameter</th><th>Bobot</th><th>Skor</th><th>Dasar</th></tr></thead>
                <tbody>
                @foreach ($e['parameter'] as $p)
                    <tr><td>{{ $p['nama'] }}</td><td>{{ $p['bobot'] }}%</td><td>{{ Fmt::angka($p['skor'], $p['skor'] == floor($p['skor']) ? 0 : 2) }}</td><td>{{ $p['dasar'] }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </details>
    @endforeach

    <section class="panel">
        <h3>Pengembangan auditor</h3>
        <p>Reviu berikutnya memprioritaskan kejelasan bukti penyelesaian rekomendasi dan ketepatan penyusunan laporan.</p>
    </section>
@endif
@endsection
