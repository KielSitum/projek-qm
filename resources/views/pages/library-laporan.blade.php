@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Library Laporan · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Library', 'judul' => 'Library Laporan', 'deskripsi' => 'Kumpulan dokumen dan laporan audit berdasarkan kategori dan jenis dokumen.', 'ikon' => '📚'])
@if ($aktif)
    <form class="filter-bar" method="GET" action="{{ route('library-laporan.index') }}">
        <label class="f-item">
            <span class="f-label">Kategori dokumen</span>
            <select name="kategori" onchange="this.form.elements.jenis.value = 0; this.form.submit()">
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected($k->id === $aktif->id)>{{ $k->judul }}</option>
                @endforeach
            </select>
        </label>
        <label class="f-item">
            <span class="f-label">Jenis dokumen</span>
            <select name="jenis" onchange="this.form.submit()" @disabled($aktif->jenisDokumens->isEmpty())>
                <option value="0">{{ $aktif->jenisDokumens->isEmpty() ? 'Tidak ada jenis' : 'Semua jenis' }}</option>
                @foreach ($aktif->jenisDokumens as $j)
                    <option value="{{ $j->id }}" @selected($j->id === $jenisId)>{{ $j->nama }}</option>
                @endforeach
            </select>
        </label>
        <label class="f-item f-search">
            <span class="f-label">Cari dalam kategori</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Judul, unit, nomor, atau tema" autocomplete="off">
        </label>
        <div class="f-actions">
            <button type="submit" class="f-btn">Cari</button>
            @if ($q !== '' || $jenisId)
                <a class="f-reset" href="{{ route('library-laporan.index', ['kategori' => $aktif->id]) }}">Reset</a>
            @endif
        </div>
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
