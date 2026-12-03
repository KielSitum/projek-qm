@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'GAP Tindak Lanjut · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Tindak Lanjut', 'judul' => 'GAP Tindak Lanjut', 'deskripsi' => 'Pemantauan rekomendasi audit yang belum terpenuhi beserta unit dan tingkat risikonya.', 'ikon' => '✅'])
<form method="GET" action="{{ route('tindak-lanjut.index') }}">
    <label>Status
        <select name="status" onchange="this.form.submit()">
            @foreach ($filters as $key => $label)
                <option value="{{ $key }}" @selected($key === $status)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
</form>

@forelse ($rekomendasis as $r)
    <details>
        <summary>{{ $r->kode }} · {{ $r->unitKerja->nama }} · {{ $r->status }}</summary>
        <p><b>Risiko {{ $r->risiko }}</b> · Tenggat {{ Fmt::tgl($r->tenggat) }} {{ $r->tenggat->year }}</p>
        <p>{{ $r->tindak_lanjut }}</p>
        <p>{{ $r->langkah_verifikasi }}</p>
    </details>
@empty
    <section class="panel"><h3>0 rekomendasi</h3>Tidak ada rekomendasi pada filter ini.</section>
@endforelse
@endsection
