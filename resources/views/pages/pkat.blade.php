@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'PKAT & Audit Rating · Portal Kinerja dan Mutu Audit')

@section('content')
<div class="pkat-page">
<section class="panel pkat-panel">
    <div class="pkat-head">
        <div>
            <h3>Realisasi per jenis unit kantor</h3>
            <p class="pkat-sub">Klik jenis kantor untuk melihat daftarnya.</p>
        </div>
    @if (auth()->user()->isPindiv())
        <button type="button" class="aud-add" onclick="document.getElementById('dlg-unit').showModal()">
            <span aria-hidden="true">+</span> Tambah kantor
        </button>
    @endif
    </div>
    @if (auth()->user()->isPindiv())
        <dialog class="modal modal-lg" id="dlg-unit">
            <header>
                <h3>Tambah kantor</h3>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('pkat.store') }}">
                @csrf
                <section class="frm-sec">
                <h4>Kantor cabang</h4>
                <div class="frm-grid">
                    <label class="field">Kantor cabang
                    <input name="cabang" maxlength="100" required list="daftar-kc" value="{{ old('cabang') }}" placeholder="Contoh: KC Medan">
                    <datalist id="daftar-kc">
                        @foreach ($daftarCabang as $c)
                            <option value="{{ $c }}">
                        @endforeach
                    </datalist>
                </label>
                <label class="field">RHP kantor cabang
                    <input name="rhp_cabang" type="number" min="0" required value="{{ old('rhp_cabang') }}" placeholder="Contoh: 2">
                </label>
                </div>
                </section>
                <section class="frm-sec">
                <div id="kcp-list">
                    @foreach (old('pembantu', [['nama' => '', 'rhp' => '']]) as $i => $kcp)
                        <div class="kcp-row @if (($kcp['jenis'] ?? '') === 'Exit Meeting') tanpa-nama @endif">
                            <label class="field">Jenis
                                <select name="pembantu[{{ $i }}][jenis]" onchange="aturNama(this)">
                                    @foreach (['Kantor Cabang Pembantu', 'Exit Meeting'] as $j)
                                        <option @selected(($kcp['jenis'] ?? '') === $j)>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="field kcp-nama" @if (($kcp['jenis'] ?? '') === 'Exit Meeting') hidden @endif>Nama
                                <input name="pembantu[{{ $i }}][nama]" maxlength="100" value="{{ $kcp['nama'] ?? '' }}" placeholder="Contoh: KCP Medan Kota">
                            </label>
                            <label class="field">RHP
                                <input name="pembantu[{{ $i }}][rhp]" type="number" min="0" value="{{ $kcp['rhp'] ?? '' }}" placeholder="Contoh: 1">
                            </label>
                            <button type="button" class="kcp-hapus" aria-label="Hapus baris" title="Hapus baris" onclick="hapusKcp(this)">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="aud-btn" onclick="tambahKcp()">+ Tambah baris di bawah kantor cabang</button>
                </section>
                <p class="aud-hint">Dilihat dari RHP kantor cabang: 1 tidak menambah target PKAT, lebih dari 1 menambah.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <script>
            // Exit meeting tidak punya nama sendiri (dibuat otomatis di server).
            function aturNama(sel) {
                const row = sel.closest('.kcp-row');
                const nama = row.querySelector('.kcp-nama');
                const exit = sel.value === 'Exit Meeting';
                nama.hidden = exit;
                if (exit) nama.querySelector('input').value = '';
                row.classList.toggle('tanpa-nama', exit);
            }
            function hapusKcp(btn) {
                const list = document.getElementById('kcp-list');
                const row = btn.closest('.kcp-row');
                row.remove();
                // Nomori ulang agar indeks tetap berurutan.
                [...list.children].forEach((r, i) => r.querySelectorAll('input,select').forEach(el => {
                    el.name = el.name.replace(/\[\d+\]/, '[' + i + ']');
                }));
            }
            function cariKantor(inp) {
                const q = inp.value.trim().toLowerCase();
                inp.closest('.kantor-body').querySelectorAll('li').forEach(li => {
                    li.hidden = q !== '' && !li.textContent.toLowerCase().includes(q);
                });
            }
            function tambahKcp() {
                const list = document.getElementById('kcp-list');
                const row = list.lastElementChild.cloneNode(true);
                const i = list.children.length;
                row.querySelectorAll('input,select').forEach(inp => {
                    inp.name = inp.name.replace(/\[\d+\]/, '[' + i + ']');
                    if (inp.tagName === 'INPUT') inp.value = '';
                    else inp.selectedIndex = 0;
                });
                list.appendChild(row);
                aturNama(row.querySelector('select'));
            }
            @if ($errors->any())
                document.getElementById('dlg-unit').showModal();
            @endif
        </script>
    @endif
    <table class="pkat-table">
        <thead><tr><th>Jenis unit kantor</th><th class="num">Target PKAT</th><th class="num">Laporan terbit</th><th class="num">Dalam proses</th></tr></thead>
        <tbody>
        @foreach ($realisasi->push($total) as $r)
            <tr @class(['pkat-total' => $r['jenis'] === 'Total'])>
                <td>
                    @if (! empty($r['kantor']) && $r['kantor']->isNotEmpty())
                        <button type="button" class="kantor-link" onclick="document.getElementById('dlg-kantor-{{ $loop->index }}').showModal()">
                            {{ $r['jenis'] }} <small>({{ $r['kantor']->count() }})</small>
                        </button>
                        <dialog class="modal modal-lg" id="dlg-kantor-{{ $loop->index }}">
                            <header>
                                <h3>Daftar {{ $r['jenis'] }}</h3>
                                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
                            </header>
                            <div class="kantor-body">
                                <input type="search" class="kantor-cari" placeholder="Cari nama kantor" aria-label="Cari nama kantor" oninput="cariKantor(this)">
                                <ul class="kantor-ul">
                                    @foreach ($r['kantor'] as $k)
                                        <li @class(['tidak-dihitung' => $k->rhp_penentu === 1])>
                                            <b>{{ $k->nama }}</b>
                                            <span>
                                                @if ($k->induk)di bawah {{ $k->induk->nama }} · @endif
                                                RHP {{ $k->jumlah_rhp ?? '–' }}@if ($k->rhp_penentu === 1) · tidak dihitung @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </dialog>
                    @else
                        {{ $r['jenis'] }}
                    @endif
                </td><td class="num">{{ $r['target'] }}</td><td class="num">{{ $r['terbit'] }}</td><td class="num">{{ $r['proses'] }}</td>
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
</div>
@endsection
