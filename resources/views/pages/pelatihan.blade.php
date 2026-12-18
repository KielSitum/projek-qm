@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Pelatihan dan Sertifikasi · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Pengembangan', 'judul' => 'Pelatihan dan Sertifikasi', 'deskripsi' => 'Riwayat pelatihan dan sertifikasi setiap auditor.', 'ikon' => '🏅'])
<section class="panel">
    <h3>Riwayat per auditor</h3>
    <table>
        <thead><tr><th>Nama Auditor</th><th>Riwayat Pelatihan</th><th>Riwayat Sertifikasi</th></tr></thead>
        <tbody>
        @foreach ($auditors as $a)
            @php
                $pelatihan = $a->pelatihans->where('jenis', 'Pelatihan');
                $sertifikasi = $a->pelatihans->where('jenis', 'Sertifikasi');
                $baris = fn ($item) => $item->map(fn ($p) => e($p->nama)
                    .($p->tanggal ? ' ('.Fmt::tgl($p->tanggal).' '.$p->tanggal->year.')' : '')
                    .($p->berlaku_sampai ? ' · berlaku s.d. '.Fmt::tgl($p->berlaku_sampai).' '.$p->berlaku_sampai->year : ''));
            @endphp
            <tr>
                <td>{{ $a->nama }}</td>
                <td>{!! $pelatihan->isEmpty() ? 'Belum tercatat' : $baris($pelatihan)->implode('<br>') !!}</td>
                <td>{!! $sertifikasi->isEmpty() ? 'Belum tercatat' : $baris($sertifikasi)->implode('<br>') !!}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @include('partials.paging', ['halaman' => $halaman, 'satuan' => 'auditor'])
</section>

<section class="panel">
    <h3>Tambah riwayat</h3>
    <form class="travel-form" method="POST" action="{{ route('pelatihan.store') }}">
        @csrf
        @if (auth()->user()->isPindiv())
        <label>Auditor
            <select name="auditor_id" required>
                <option value="">Pilih auditor</option>
                @foreach ($pilihan as $a)
                    <option value="{{ $a->id }}" @selected(old('auditor_id') == $a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
        </label>
        @endif
        <label>Jenis
            <select name="jenis" required>
                @foreach ($jenisList as $j)<option @selected(old('jenis') === $j)>{{ $j }}</option>@endforeach
            </select>
        </label>
        <label>Nama pelatihan / sertifikasi<input name="nama" maxlength="200" required value="{{ old('nama') }}"></label>
        <label>Penyelenggara<input name="penyelenggara" maxlength="150" value="{{ old('penyelenggara') }}"></label>
        <label>Tanggal<input name="tanggal" type="date" value="{{ old('tanggal') }}"></label>
        <label>Berlaku sampai<input name="berlaku_sampai" type="date" value="{{ old('berlaku_sampai') }}"></label>
        <button class="save-trip" type="submit">Simpan</button>
    </form>
</section>

@if ($riwayat->flatMap->pelatihans->isNotEmpty())
    <section class="panel">
        <h3>Kelola riwayat</h3>
        <table>
            <thead><tr><th>Auditor</th><th>Jenis</th><th>Nama</th><th>Penyelenggara</th><th></th></tr></thead>
            <tbody>
            @foreach ($riwayat as $a)
                @foreach ($a->pelatihans as $p)
                    <tr>
                        <td>{{ $a->nama }}</td><td>{{ $p->jenis }}</td><td>{{ $p->nama }}</td><td>{{ $p->penyelenggara }}</td>
                        <td>
                            <form method="POST" action="{{ route('pelatihan.destroy', $p) }}" onsubmit="return confirm('Hapus riwayat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </section>
@endif
@endsection
