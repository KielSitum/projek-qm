@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Realisasi Perjalanan Dinas · Portal Kinerja dan Mutu Audit')
@section('meta', 'Divisi Audit Internal · Rekap memorandum yang diinput')

@section('content')
@include('partials.page-hero', ['label' => 'Anggaran', 'judul' => 'Realisasi Anggaran Perjalanan Dinas', 'deskripsi' => 'Rekap memorandum dan realisasi anggaran perjalanan dinas Divisi Audit Internal.', 'ikon' => '💼'])
<dialog class="modal dlg-form" id="dlg-memo">
    <header>
        <div>
            <span class="dlg-ico" aria-hidden="true">💼</span>
            <div>
                <h3>{{ $edit ? 'Ubah memorandum' : 'Input memorandum' }}</h3>
                <small>{{ $edit ? 'Mengubah memorandum '.$edit->judul_audit : 'Catat rencana anggaran perjalanan dinas.' }}</small>
            </div>
        </div>
        <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
    </header>
    <form method="POST" action="{{ $edit ? route('perjalanan-dinas.update', $edit) : route('perjalanan-dinas.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif
        <label class="field">Jenis audit
            <select name="jenis_audit" required>
                <option value="">Pilih jenis audit</option>
                @foreach ($jenisAudit as $j)
                    <option @selected(old('jenis_audit', $edit?->jenis_audit) === $j)>{{ $j }}</option>
                @endforeach
            </select>
            @error('jenis_audit')<small class="frm-err">{{ $message }}</small>@enderror
        </label>
        <label class="field">Judul Pelaksanaan Audit
            <input name="judul_audit" maxlength="100" placeholder="Contoh: Audit Kinerja 2024" required value="{{ old('judul_audit', $edit?->judul_audit) }}">
            @error('judul_audit')<small class="frm-err">{{ $message }}</small>@enderror
        </label>
        <label class="field">Tahun
            <input name="tahun" type="number" min="2000" max="2100" step="1" inputmode="numeric" required value="{{ old('tahun', $edit?->tahun ?? $tahun) }}">
            @error('tahun')<small class="frm-err">{{ $message }}</small>@enderror
        </label>
        <label class="field">Rencana Anggaran (Rp)
            <input name="nominal" type="number" min="1" max="9999999999999" step="1" inputmode="numeric" placeholder="Contoh: 2500000" required value="{{ old('nominal', $edit?->nominal) }}">
            @error('nominal')<small class="frm-err">{{ $message }}</small>@enderror
        </label>
        <label class="field">Realisasi Anggaran (Rp)
            <input name="realisasi" type="number" min="0" max="9999999999999" step="1" inputmode="numeric" placeholder="Kosongkan bila belum ada realisasi" value="{{ old('realisasi', $edit?->realisasi) }}">
            @error('realisasi')<small class="frm-err">{{ $message }}</small>@enderror
        </label>
        <div class="form-actions">
            @if ($edit)
                <a class="aud-btn" href="{{ route('perjalanan-dinas.index', ['tahun' => $tahun]) }}">Batal</a>
            @else
                <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
            @endif
            <button type="submit" class="aud-btn aud-btn-primary">{{ $edit ? 'Simpan perubahan' : 'Simpan rencana' }}</button>
        </div>
    </form>
</dialog>
@if ($edit || $errors->any())
    <script>document.getElementById('dlg-memo').showModal();</script>
@endif

@php
    $warna = ['#174975', '#2474a5', '#f26f0f', '#4fa36b', '#8e6bbf', '#d6a21c'];
    $geser = 0;
@endphp
<section class="panel trip-panel">
    <div class="trip-head">
        <h3>Rencana dan realisasi per jenis audit · {{ $tahun }}</h3>
        <div class="trip-tools">
            <form method="GET" action="{{ route('perjalanan-dinas.index') }}">
                <label class="f-item">
                    <select name="tahun" aria-label="Filter tahun" onchange="this.form.submit()">
                        @foreach ($tahuns as $t)
                            <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                        @endforeach
                    </select>
                </label>
            </form>
            <button type="button" class="aud-add" onclick="document.getElementById('dlg-memo').showModal()">
                <span aria-hidden="true">+</span> Input memorandum
            </button>
        </div>
    </div>
    @if ($rekap->isEmpty())
        <p class="trip-kosong">Belum ada data untuk tahun {{ $tahun }}. Klik <b>+ Input memorandum</b> untuk menambah.</p>
    @else
        @php
            $diagram = [
                ['judul' => 'Rencana Anggaran', 'kunci' => 'rencana', 'jumlah' => $totalRencana],
                ['judul' => 'Realisasi Anggaran', 'kunci' => 'total', 'jumlah' => $total],
            ];
        @endphp
        <div class="trip-donuts">
            @foreach ($diagram as $d)
                @php $geser = 0; @endphp
                <figure class="trip-fig">
                    <div class="trip-donut" role="img" aria-label="Diagram donat {{ \Illuminate\Support\Str::lower($d['judul']) }} per jenis audit">
                        <svg viewBox="0 0 42 42" aria-hidden="true">
                            <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#e6edf3" stroke-width="7"></circle>
                            @foreach ($rekap->values() as $i => $r)
                                @php $pct = $d['jumlah'] > 0 ? $r[$d['kunci']] / $d['jumlah'] * 100 : 0; @endphp
                                @if ($pct > 0)
                                    <circle class="trip-seg" style="pointer-events:stroke" cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $warna[$i % count($warna)] }}" stroke-width="7"
                                            stroke-dasharray="{{ round($pct, 3) }} {{ round(100 - $pct, 3) }}" stroke-dashoffset="{{ round(25 - $geser, 3) }}"
                                            data-jenis="{{ $r['jenis'] }}" data-total="{{ Fmt::rupiah($r[$d['kunci']]) }}" data-persen="{{ number_format($pct, 1, ',', '.') }}%"></circle>
                                    @php $geser += $pct; @endphp
                                @endif
                            @endforeach
                        </svg>
                        <b>{{ Fmt::rupiah($d['jumlah']) }}<small>Total</small></b>
                    </div>
                    <figcaption>{{ $d['judul'] }}</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="trip-donut-wrap">
            <ul class="trip-legend">
                @foreach ($rekap->values() as $i => $r)
                    <li>
                        <i style="background:{{ $warna[$i % count($warna)] }}"></i>
                        <div>
                            <span>{{ $r['jenis'] }}</span>
                            <small>Rencana {{ Fmt::rupiah($r['rencana']) }} · Realisasi {{ Fmt::rupiah($r['total']) }}</small>
                        </div>
                        <button type="button" class="trip-entri-btn" onclick="document.getElementById('dlg-entri-{{ $i }}').showModal()">{{ $r['jumlah'] }} memorandum</button>
                    </li>
                @endforeach
            </ul>
        </div>
        @foreach ($rekap->values() as $i => $r)
            <dialog class="modal dlg-form" id="dlg-entri-{{ $i }}">
                <header>
                    <div>
                        <span class="dlg-ico" aria-hidden="true">💼</span>
                        <div>
                            <h3>{{ $r['jenis'] }}</h3>
                            <small>{{ $r['jumlah'] }} memorandum · {{ Fmt::rupiah($r['total']) }} · {{ $tahun }}</small>
                        </div>
                    </div>
                    <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
                </header>
                <ul class="trip-entri-list">
                    @foreach ($entries->where('jenis_audit', $r['jenis']) as $e)
                        <li>
                            <span>{{ $e->judul_audit }} · {{ $e->tahun }}<small>Rencana {{ Fmt::rupiah($e->nominal) }}</small></span>
                            <div class="trip-real">
                                <b>{{ $e->realisasi !== null ? Fmt::rupiah($e->realisasi) : 'Belum ada realisasi' }}</b>
                                <a class="trip-ubah" href="{{ route('perjalanan-dinas.index', ['edit' => $e->id, 'tahun' => $tahun]) }}">{{ $e->realisasi !== null ? 'Ubah' : 'Isi realisasi' }}</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </dialog>
        @endforeach
    @endif
</section>

<div class="trip-tip" id="trip-tip" hidden></div>
<script>
    (() => {
        const tip = document.getElementById('trip-tip');
        document.querySelectorAll('.trip-seg').forEach(seg => {
            const taruh = e => {
                tip.style.left = Math.min(e.clientX + 14, innerWidth - tip.offsetWidth - 8) + 'px';
                tip.style.top = Math.min(e.clientY + 14, innerHeight - tip.offsetHeight - 8) + 'px';
            };
            seg.addEventListener('mouseenter', e => {
                tip.replaceChildren();
                const j = document.createElement('strong'); j.textContent = seg.dataset.jenis;
                const t = document.createElement('span'); t.textContent = seg.dataset.total + ' · ' + seg.dataset.persen;
                tip.append(j, t);
                tip.hidden = false;
                taruh(e);
            });
            seg.addEventListener('mousemove', taruh);
            seg.addEventListener('mouseleave', () => { tip.hidden = true; });
        });
    })();
</script>
@endsection
