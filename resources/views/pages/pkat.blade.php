@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'PKAT & Audit Rating · Portal Kinerja dan Mutu Audit')

@section('content')
<section class="panel">
    <h3>Realisasi per jenis unit kantor</h3>
    <table>
        <thead><tr><th>Jenis unit kantor</th><th>Target PKAT</th><th>Laporan terbit</th><th>Dalam proses</th></tr></thead>
        <tbody>
        @foreach ($realisasi->push($total) as $r)
            <tr>
                <td>{{ $r['jenis'] }}</td><td>{{ $r['target'] }}</td><td>{{ $r['terbit'] }}</td><td>{{ $r['proses'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>

<section class="panel">
    <h3>SLA Pelaporan</h3>
    <p>Ketepatan pelaporan dinilai saat LHA disampaikan kepada Dewan Komisaris, maksimal {{ config('audit.sla_hari_kerja') }} hari kerja sejak pra-exit meeting.</p>
    <div class="sla-scroll" tabindex="0" aria-label="Tabel SLA pelaporan, geser untuk melihat semua kolom">
        <table>
            <thead>
            <tr>
                <th>Unit kerja</th>
                <th>Tanggal pelaksanaan audit</th>
                <th>Tanggal pra-exit meeting</th>
                <th>Batas {{ config('audit.sla_hari_kerja') }} HK</th>
                <th>Tanggal approval laporan Pemimpin Divisi · SLA {{ config('audit.sla_hari_kerja') }} HK</th>
                <th>Tanggal penyampaian LHA kepada Dirut</th>
                <th>Tanggal penyampaian LHA kepada Dewan Komisaris</th>
                <th>Tanggal penyampaian LHA kepada Direktur yang membidangi</th>
                <th>Penilaian akhir · Dewan Komisaris</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($sladata as $s)
                @php $l = $s['laporan']; @endphp
                <tr>
                    <td>{{ $l->unitKerja->nama }}<br><small>{{ $l->nomor_lha }}</small></td>
                    <td>{{ Fmt::tgl($l->tanggal_audit) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_pra_exit) }}</td>
                    <td>{{ Fmt::tgl($s['batas']) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_approval) }}<br><small>{{ $s['tahap_approval'] }}</small></td>
                    <td>{{ Fmt::tgl($l->tanggal_dirut) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_dewan_komisaris) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_direktur) }}</td>
                    <td>{{ $s['penilaian'] }}@if ($s['triwulan_depan'])<br><small>Tenggat triwulan berikutnya</small>@endif</td>
                </tr>
            @empty
                <tr><td colspan="9">Belum ada data pra-exit meeting.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <small>Simulasi · Pra-exit = hari ke-0. Sabtu, Minggu, dan hari libur nasional dikecualikan (tabel hari_liburs). KPI periode mencakup laporan dengan tenggat pada {{ config('audit.label_periode') }}.</small>
</section>

<section class="panel">
    <h3>Rating unit kantor · hasil terakhir</h3>
    <table>
        <thead><tr><th>Jenis</th><th>Unit</th><th>Rating PKAT</th><th>Rating audit</th></tr></thead>
        <tbody>
        @foreach ($ratings as $u)
            <tr><td>{{ $u->singkatan }}</td><td>{{ $u->nama }}</td><td>{{ $u->rating_pkat }}</td><td>{{ $u->rating_audit ?? 'Belum diperiksa tuntas' }}</td></tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
