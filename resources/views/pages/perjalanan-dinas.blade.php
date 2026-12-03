@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Realisasi Perjalanan Dinas · Portal Kinerja dan Mutu Audit')
@section('meta', 'Divisi Audit Internal · Rekap memorandum yang diinput')

@section('content')
@include('partials.page-hero', ['label' => 'Anggaran', 'judul' => 'Realisasi Anggaran Perjalanan Dinas', 'deskripsi' => 'Rekap memorandum dan realisasi anggaran perjalanan dinas Divisi Audit Internal.', 'ikon' => '💼'])
<section class="panel">
    <h3>Input memorandum</h3>
    <form class="travel-form" method="POST"
          action="{{ $edit ? route('perjalanan-dinas.update', $edit) : route('perjalanan-dinas.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif
        <label>Jenis audit
            <select name="jenis_audit" required>
                <option value="">Pilih jenis audit</option>
                @foreach ($jenisAudit as $j)
                    <option @selected(old('jenis_audit', $edit?->jenis_audit) === $j)>{{ $j }}</option>
                @endforeach
            </select>
        </label>
        <label>Nomor memorandum
            <input name="nomor_memo" maxlength="100" placeholder="Contoh: MEMO-001" required value="{{ old('nomor_memo', $edit?->nomor_memo) }}">
        </label>
        <label>Nominal sesuai memorandum (Rp)
            <input name="nominal" type="number" min="1" max="9999999999999" step="1" inputmode="numeric" placeholder="Contoh: 2500000" required value="{{ old('nominal', $edit?->nominal) }}">
        </label>
        <button class="save-trip" type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan realisasi' }}</button>
    </form>
    @if ($edit)
        <small role="status">Mengubah entri {{ $edit->nomor_memo }} · <a href="{{ route('perjalanan-dinas.index') }}">Batal</a></small>
    @endif
</section>

<section class="panel">
    <h3>Total realisasi sesuai memorandum</h3>
    <p class="trip-total">{{ Fmt::rupiah($total) }}</p>
    <small>{{ $entries->count() }} entri perjalanan dinas</small>
</section>

@if ($entries->isNotEmpty())
    <section class="panel">
        <h3>Rekap per jenis audit</h3>
        <table>
            <thead><tr><th>Jenis audit</th><th>Jumlah entri</th><th>Realisasi</th></tr></thead>
            <tbody>
            @foreach ($rekap as $r)
                <tr><td>{{ $r['jenis'] }}</td><td>{{ $r['jumlah'] }}</td><td>{{ Fmt::rupiah($r['total']) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </section>
    <section class="panel">
        <h3>Rincian memorandum</h3>
        <table>
            <thead><tr><th>Nomor memorandum</th><th>Jenis audit</th><th>Nominal</th><th></th></tr></thead>
            <tbody>
            @foreach ($entries as $e)
                <tr>
                    <td>{{ $e->nomor_memo }}</td><td>{{ $e->jenis_audit }}</td><td>{{ Fmt::rupiah($e->nominal) }}</td>
                    <td class="actions">
                        <a class="btn" href="{{ route('perjalanan-dinas.index', ['edit' => $e->id]) }}">Ubah</a>
                        <form method="POST" action="{{ route('perjalanan-dinas.destroy', $e) }}" onsubmit="return confirm('Hapus entri ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
@else
    <section class="panel"><h3>Rincian memorandum</h3>Belum ada realisasi yang dicatat.</section>
@endif
@endsection
