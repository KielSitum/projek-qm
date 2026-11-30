@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Library Laporan · Portal Kinerja dan Mutu Audit')

@section('content')
<nav class="tabs" aria-label="Kategori dokumen">
    @foreach ($kategoris as $k)
        <a href="{{ route('library-laporan.index', ['kategori' => $k->id]) }}" @if($aktif && $k->id === $aktif->id) aria-current="page" @endif>{{ $k->judul }}</a>
    @endforeach
</nav>

@if ($aktif)
    <h3>{{ $aktif->judul }}</h3>
    <form class="toolbar" method="GET" action="{{ route('library-laporan.index') }}" style="justify-content:flex-start">
        <input type="hidden" name="kategori" value="{{ $aktif->id }}">
        @if ($aktif->jenisDokumens->isNotEmpty())
            <label>Jenis dokumen
                <select name="jenis" onchange="this.form.submit()">
                    <option value="0">Semua jenis</option>
                    @foreach ($aktif->jenisDokumens as $j)
                        <option value="{{ $j->id }}" @selected($j->id === $jenisId)>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Cari dalam kategori
            <input name="q" value="{{ $q }}" placeholder="Judul, unit, nomor, atau tema">
        </label>
        <button type="submit" class="btn">Cari</button>
    </form>

    @forelse ($dokumens as $d)
        @if ($loop->first)<small>{{ $dokumens->count() }} dokumen simulasi</small>@endif
        <details>
            <summary>{{ $d->nomor }} · {{ $d->unitKerja?->nama }} · {{ $d->judul }}</summary>
            <p><b>{{ $d->jenis?->nama }}</b> · Terbit {{ Fmt::tgl($d->tanggal_terbit) }} {{ $d->tanggal_terbit?->year }}</p>
            @php
                $temuan = $d->laporanAudit?->temuans->first();
                $rekom = $d->laporanAudit?->rekomendasis->first();
            @endphp
            @if ($temuan || $rekom)
                <p>{{ $temuan?->kode }} · {{ $temuan?->tema }} · Rekomendasi {{ $rekom?->kode }}</p>
                <p>{{ $rekom?->tindak_lanjut }}</p>
            @endif
            @if ($d->ringkasan)<p>{{ $d->ringkasan }}</p>@endif
        </details>
    @empty
        <section class="panel">
            <h3>0 dokumen</h3>
            {{ $q ? 'Tidak ada dokumen yang cocok dengan pencarian.' : 'Belum ada contoh dokumen dalam pilihan ini.' }}
        </section>
    @endforelse
@endif
@endsection
