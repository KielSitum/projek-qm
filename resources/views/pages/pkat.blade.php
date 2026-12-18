@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'PKAT & Audit Rating · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'PKAT & Rating', 'judul' => 'PKAT & Audit Rating', 'deskripsi' => 'Realisasi program kerja audit tahunan, SLA pelaporan, dan rating unit kantor.', 'ikon' => '📊'])
<div class="pkat-page">
<section class="panel pkat-panel">
    <div class="pkat-head">
        <div>
            <h3>Realisasi per jenis unit kantor</h3>
            <p class="pkat-sub">Klik jenis kantor untuk melihat daftarnya.</p>
        </div>
        <div class="pkat-tools">
            <form method="GET" action="{{ route('pkat.index') }}" class="pkat-tahun">
                @foreach (array_filter(['cari' => $cari, 'tahun' => request('tahun')]) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <label class="f-item">
                    <span class="f-label">Tahun</span>
                    <select name="th" onchange="this.form.submit()">
                        @foreach ($opsiTahunPkat as $t)
                            <option value="{{ $t }}" @selected($t === $tahunPkat)>{{ $t }}</option>
                        @endforeach
                    </select>
                </label>
            </form>
            @if (auth()->user()->isPindiv())
                <button type="button" class="aud-add" onclick="document.getElementById('dlg-unit').showModal()">
                    <span aria-hidden="true">+</span> Tambah kantor
                </button>
            @endif
        </div>
    </div>
    @if (auth()->user()->isPindiv())
        <dialog class="modal modal-lg dlg-form" id="dlg-unit">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">🏢</span>
                    <div>
                        <h3>Tambah kantor</h3>
                        <small>Isi jenis, nama, dan RHP setiap kantor yang akan didaftarkan.</small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('pkat.store') }}" id="form-unit" novalidate>
                @csrf
                <section class="frm-sec">
                <div id="kcp-list">
                    @foreach (old('unit', [['nama' => '', 'rhp' => '']]) as $i => $kcp)
                        @php $eN = $errors->first("unit.$i.nama"); $eR = $errors->first("unit.$i.rhp"); @endphp
                        <div class="kcp-row">
                            <label class="field">Jenis
                                <select name="unit[{{ $i }}][jenis]" onchange="aturNama(this)">
                                    @foreach (['Kantor Cabang', 'Kantor Cabang Pembantu', 'UPT', 'Payment Point', 'Kantor Kas'] as $j)
                                        <option @selected(($kcp['jenis'] ?? '') === $j)>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="field kcp-nama">Nama
                                <div class="combo">
                                    <input name="unit[{{ $i }}][nama]" maxlength="100" autocomplete="off" @if ($eN === 'Wajib diisi.') data-salah @endif value="{{ $kcp['nama'] ?? '' }}" placeholder="{{ ['Kantor Cabang' => 'Cari atau ketik nama KC', 'Kantor Cabang Pembantu' => 'Cari atau ketik nama KCP', 'UPT' => 'Cari atau ketik nama UPT', 'Payment Point' => 'Cari atau ketik nama Payment Point', 'Kantor Kas' => 'Cari atau ketik nama Kantor Kas'][$kcp['jenis'] ?? 'Kantor Cabang'] ?? 'Nama kantor' }}">
                                    <ul class="combo-list" role="listbox" hidden></ul>
                                </div>
                                @if ($eN && $eN !== 'Wajib diisi.')<small class="frm-err">{{ $eN }}</small>@endif
                            </label>
                            <label class="field">RHP
                                <input name="unit[{{ $i }}][rhp]" type="number" min="0" @if ($eR === 'Wajib diisi.') data-salah @endif value="{{ $kcp['rhp'] ?? '' }}" placeholder="Contoh: 1">
                                @if ($eR && $eR !== 'Wajib diisi.')<small class="frm-err">{{ $eR }}</small>@endif
                            </label>
                            <button type="button" class="kcp-hapus" aria-label="Hapus baris" title="Hapus baris" onclick="hapusKcp(this)">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="aud-btn" onclick="tambahKcp()">+ Tambah baris</button>
                </section>
                <p class="aud-hint">Dilihat dari RHP kantor cabang (jenis Kantor Cabang): 1 tidak menambah target PKAT, lebih dari 1 menambah.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        @php $saranKantor = ['Unit' => $daftarUnit, 'Kantor Cabang' => $daftarCabang, 'Kantor Cabang Pembantu' => $daftarKcp, 'UPT' => $daftarUpt, 'Payment Point' => $daftarPp, 'Kantor Kas' => $daftarKas]; @endphp
        <script>
            // Placeholder kolom nama mengikuti jenis yang dipilih.
            function aturNama(sel) {
                const row = sel.closest('.kcp-row');
                const inp = row.querySelector('.kcp-nama input');
                const ph = {'Kantor Cabang': 'Cari atau ketik nama KC', 'Kantor Cabang Pembantu': 'Cari atau ketik nama KCP', 'UPT': 'Cari atau ketik nama UPT', 'Payment Point': 'Cari atau ketik nama Payment Point', 'Kantor Kas': 'Cari atau ketik nama Kantor Kas'}[sel.value] ?? 'Nama kantor';
                if (inp.classList.contains('invalid')) inp.dataset.ph = ph; else inp.placeholder = ph;
                row.querySelector('.combo-list').hidden = true;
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
            // Daftar saran bergaya dropdown; nama di luar daftar tetap boleh diketik.
            const SARAN = {!! json_encode($saranKantor) !!};
            // Dipasang ke kontainer yang berisi .combo input; sumber saran dari data-saran atau jenis di baris yang sama.
            function pasangCombo(list) {
                let aktif = -1;
                const comboIn = el => (el.matches && el.matches('.combo input')) ? el : null;
                const daftar = inp => inp.parentElement.querySelector('.combo-list');
                function tutup(ul) { ul.hidden = true; aktif = -1; }
                function buka(inp) {
                    const ul = daftar(inp);
                    const q = inp.value.trim().toLowerCase();
                    const jenis = inp.dataset.saran || inp.closest('.kcp-row').querySelector('select').value;
                    const data = (SARAN[jenis] || []).filter(n => n.toLowerCase().includes(q)).slice(0, 60);
                    ul.replaceChildren(...data.map(n => {
                        const li = document.createElement('li');
                        li.textContent = n;
                        li.setAttribute('role', 'option');
                        return li;
                    }));
                    if (!data.length) {
                        const li = document.createElement('li');
                        li.className = 'kosong';
                        li.textContent = q ? 'Tidak ada saran. Nama ini akan dipakai apa adanya.' : 'Belum ada saran.';
                        ul.append(li);
                    }
                    ul.hidden = false;
                    aktif = -1;
                    posisi(inp, ul);
                }
                // Daftar melayang (fixed) agar tidak memanjangkan dialog; buka ke atas jika ruang di bawah sempit.
                function posisi(inp, ul) {
                    const r = inp.getBoundingClientRect();
                    const bawah = window.innerHeight - r.bottom - 16;
                    const atas = r.top - 16;
                    const ke_atas = bawah < 160 && atas > bawah;
                    const tinggi = Math.max(100, Math.min(240, ke_atas ? atas : bawah));
                    ul.style.left = r.left + 'px';
                    ul.style.width = r.width + 'px';
                    ul.style.maxHeight = tinggi + 'px';
                    if (ke_atas) { ul.style.top = 'auto'; ul.style.bottom = (window.innerHeight - r.top + 6) + 'px'; }
                    else { ul.style.bottom = 'auto'; ul.style.top = (r.bottom + 6) + 'px'; }
                }
                function pilih(li) {
                    if (li.className === 'kosong') return;
                    const inp = li.closest('.combo').querySelector('input');
                    inp.value = li.textContent;
                    tutup(li.parentElement);
                    inp.focus();
                }
                function sorot(ul, i) {
                    const items = [...ul.querySelectorAll('li:not(.kosong)')];
                    if (!items.length) return;
                    aktif = (i + items.length) % items.length;
                    items.forEach((li, k) => li.classList.toggle('aktif', k === aktif));
                    items[aktif].scrollIntoView({ block: 'nearest' });
                }
                const ulang = () => { const a = document.activeElement; if (comboIn(a) && !daftar(a).hidden) posisi(a, daftar(a)); };
                list.closest('dialog').addEventListener('scroll', ulang);
                window.addEventListener('resize', ulang);
                list.addEventListener('focusin', e => { if (comboIn(e.target)) buka(e.target); });
                list.addEventListener('input', e => { if (comboIn(e.target)) buka(e.target); });
                list.addEventListener('focusout', e => { if (comboIn(e.target)) tutup(daftar(e.target)); });
                list.addEventListener('mousedown', e => {
                    const li = e.target.closest('.combo-list li');
                    if (li) { e.preventDefault(); pilih(li); }
                });
                list.addEventListener('keydown', e => {
                    const inp = comboIn(e.target);
                    if (!inp) return;
                    const ul = daftar(inp);
                    if (e.key === 'ArrowDown') { e.preventDefault(); if (ul.hidden) buka(inp); sorot(ul, aktif + 1); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); sorot(ul, aktif - 1); }
                    else if (e.key === 'Enter' && !ul.hidden && aktif >= 0) { e.preventDefault(); pilih(ul.querySelectorAll('li:not(.kosong)')[aktif]); }
                    else if (e.key === 'Escape' && !ul.hidden) { e.stopPropagation(); e.preventDefault(); tutup(ul); }
                });
            }
            pasangCombo(document.getElementById('kcp-list'));
            function cariKantor(inp) {
                const q = inp.value.trim().toLowerCase();
                inp.closest('.kantor-body').querySelectorAll('li').forEach(li => {
                    li.hidden = q !== '' && !li.textContent.toLowerCase().includes(q);
                });
            }
            // Kolom wajib yang kosong: pesan tampil di dalam kolom (placeholder), tanpa menggeser tata letak.
            function tandai(inp) {
                if (!inp.classList.contains('invalid')) inp.dataset.ph = inp.placeholder;
                inp.classList.add('invalid');
                inp.placeholder = 'Wajib diisi';
            }
            function reset(inp) {
                inp.classList.remove('invalid');
                inp.removeAttribute('data-salah');
                if (inp.dataset.ph !== undefined) { inp.placeholder = inp.dataset.ph; delete inp.dataset.ph; }
            }
            document.getElementById('form-unit').addEventListener('submit', e => {
                let pertama = null;
                document.querySelectorAll('#kcp-list .kcp-row').forEach(row => {
                    const kolom = [row.querySelector('.kcp-nama input'), row.querySelector('input[name$="[rhp]"]')];
                    kolom.forEach(inp => {
                        if (inp.value.trim() === '') { tandai(inp); pertama = pertama || inp; }
                    });
                });
                if (pertama) { e.preventDefault(); pertama.focus(); }
            });
            document.getElementById('kcp-list').addEventListener('input', e => {
                if (e.target.classList.contains('invalid')) reset(e.target);
            });
            document.querySelectorAll('#kcp-list [data-salah]').forEach(tandai);
            function tambahKcp() {
                const list = document.getElementById('kcp-list');
                const row = list.lastElementChild.cloneNode(true);
                const i = list.children.length;
                row.querySelectorAll('.frm-err').forEach(e => e.remove());
                row.querySelectorAll('input,select').forEach(inp => {
                    inp.name = inp.name.replace(/\[\d+\]/, '[' + i + ']');
                    if (inp.tagName === 'INPUT') { inp.value = ''; reset(inp); }
                    else inp.selectedIndex = 0;
                });
                list.appendChild(row);
                aturNama(row.querySelector('select'));
            }
            @if (old('unit'))
                document.getElementById('dlg-unit').showModal();
            @endif
        </script>
    @endif
    @if (auth()->user()->isPindiv())
        <dialog class="modal dlg-form" id="dlg-jadwal">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">📅</span>
                    <div><h3>Jadwal PKAT</h3><small id="jadwal-judul"></small></div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('pkat.jadwal.update') }}">
                @csrf @method('PUT')
                <input type="hidden" name="tahun" value="{{ $tahunPkat }}">
                <input type="hidden" name="jenis" id="jadwal-jenis">
                <label class="field">Tanggal rencana pelaksanaan<input type="date" name="tanggal_rencana" id="jadwal-rencana"></label>
                <label class="field">Due date<input type="date" name="due_date" id="jadwal-due">@error('due_date')<small class="frm-err">{{ $message }}</small>@enderror</label>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <script>
            function bukaJadwal(jenis, rencana, due) {
                document.getElementById('jadwal-jenis').value = jenis;
                document.getElementById('jadwal-judul').textContent = jenis + ' · {{ $tahunPkat }}';
                document.getElementById('jadwal-rencana').value = rencana || '';
                document.getElementById('jadwal-due').value = due || '';
                document.getElementById('dlg-jadwal').showModal();
            }
            @error('due_date') bukaJadwal({{ Js::from(old('jenis')) }}, {{ Js::from(old('tanggal_rencana')) }}, {{ Js::from(old('due_date')) }}); @enderror
        </script>
    @endif
    <table class="pkat-table">
        <thead><tr><th>Jenis unit kantor</th><th class="num">Target PKAT</th><th>Tanggal rencana pelaksanaan</th><th>Tanggal pelaksanaan</th><th>Due date</th>@if (auth()->user()->isPindiv())<th class="aksi">Aksi</th>@endif</tr></thead>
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
                                            <b>{{ $k->nama }}</b> @if ($k->kode_kantor)<small>· {{ $k->kode_kantor }}</small>@endif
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
                </td><td class="num">{{ $r['target'] }}</td>
                @if ($r['jenis'] === 'Total')
                    <td></td><td></td><td></td>@if (auth()->user()->isPindiv())<td></td>@endif
                @else
                    <td>{{ $r['rencana']?->translatedFormat('d M Y') ?? '–' }}</td>
                    <td>
                        @if ($r['mulai'])
                            {{ $r['mulai']->translatedFormat('d M Y') }}@if (! $r['mulai']->eq($r['selesai'])) – {{ $r['selesai']->translatedFormat('d M Y') }}@endif
                        @else
                            –
                        @endif
                    </td>
                    <td>{{ $r['due']?->translatedFormat('d M Y') ?? '–' }}</td>
                    @if (auth()->user()->isPindiv())
                        <td class="aksi"><button type="button" class="aud-btn" onclick="bukaJadwal({{ Js::from($r['jenis']) }}, {{ Js::from($r['rencana']?->toDateString()) }}, {{ Js::from($r['due']?->toDateString()) }})">Atur</button></td>
                    @endif
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</section>

<section class="panel exit-panel">
    <div class="pkat-head">
        <div>
            <h3>Exit meeting</h3>
            <p class="pkat-sub">Status pelaksanaan exit meeting per unit kantor.</p>
        </div>
    @if (auth()->user()->isPindiv())
        <button type="button" class="aud-add" onclick="bukaExit()">
            <span aria-hidden="true">+</span> Tambah exit meeting
        </button>
    @endif
    </div>
    @if (auth()->user()->isPindiv())
        <dialog class="modal modal-lg dlg-form" id="dlg-exit">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">🤝</span>
                    <div>
                        <h3 id="exit-judul">Tambah exit meeting</h3>
                        <small>Catat status, tanggal pelaksanaan, dan nomor memo exit meeting.</small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('pkat.exit.store') }}" id="form-exit" novalidate>
                @csrf
                <input type="hidden" name="_method" value="PUT" disabled>
                <input type="hidden" name="exit_id" value="{{ old('exit_id') }}">
                @php
                    $eU = $errors->first('unit_kantor'); $eT = $errors->first('tanggal_pelaksanaan'); $eM = $errors->first('nomor_memo');
                @endphp
                <div class="exit-grid">
                    <label class="field exit-unit">Unit kantor
                        <div class="combo">
                            <input name="unit_kantor" maxlength="100" autocomplete="off" data-saran="Unit" @if ($eU === 'Wajib diisi.') data-salah @endif value="{{ old('unit_kantor') }}" placeholder="Cari atau ketik nama unit kantor">
                            <ul class="combo-list" role="listbox" hidden></ul>
                        </div>
                    </label>
                    <label class="field">Status
                        <select name="status" id="exit-status" onchange="aturExit()">
                            @foreach (['Done', 'Undone'] as $st)
                                <option @selected(old('status', 'Done') === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field">Tanggal pelaksanaan
                        <input name="tanggal_pelaksanaan" type="text" value="{{ old('tanggal_pelaksanaan') }}" placeholder="Pilih tanggal" onfocus="this.type='date'" onblur="if (!this.value) this.type='text'" @if ($eT === 'Wajib diisi.') data-salah @endif>
                        @if ($eT && $eT !== 'Wajib diisi.')<small class="frm-err">{{ $eT }}</small>@endif
                    </label>
                    <label class="field">Nomor memo
                        <input name="nomor_memo" maxlength="100" autocomplete="off" value="{{ old('nomor_memo') }}" placeholder="Contoh: 012/AI/MEMO/2026" @if ($eM === 'Wajib diisi.') data-salah @endif>
                    </label>
                </div>
                <p class="aud-hint">Tanggal pelaksanaan dan nomor memo wajib diisi untuk status Done. Untuk Undone boleh dikosongkan.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <script>
            pasangCombo(document.getElementById('form-exit'));
            const URL_EXIT = {store: @json(route('pkat.exit.store')), update: @json(route('pkat.exit.update', ['exitMeeting' => '__ID__']))};
            // Satu dialog untuk tambah dan ubah. Tanpa argumen = tambah; dengan tombol baris = ubah data baris itu.
            function bukaExit(btn) {
                const f = document.getElementById('form-exit');
                f.querySelectorAll('.invalid').forEach(reset);
                f.querySelectorAll('.frm-err').forEach(e => e.remove());
                const ubah = !!btn;
                f.action = ubah ? URL_EXIT.update.replace('__ID__', btn.dataset.id) : URL_EXIT.store;
                f._method.disabled = !ubah;
                f.exit_id.value = ubah ? btn.dataset.id : '';
                document.getElementById('exit-judul').textContent = ubah ? 'Ubah exit meeting' : 'Tambah exit meeting';
                f.unit_kantor.value = ubah ? btn.dataset.unit : '';
                f.status.value = ubah ? btn.dataset.status : 'Done';
                const tgl = f.tanggal_pelaksanaan;
                tgl.value = ubah ? btn.dataset.tanggal : '';
                tgl.type = tgl.value ? 'date' : 'text';
                f.nomor_memo.value = ubah ? btn.dataset.memo : '';
                document.getElementById('dlg-exit').showModal();
            }
            // Untuk status Undone, tanggal dan memo tidak wajib.
            function aturExit() {
                if (document.getElementById('exit-status').value !== 'Done') {
                    document.querySelectorAll('#form-exit [name=tanggal_pelaksanaan], #form-exit [name=nomor_memo]').forEach(reset);
                }
            }
            document.getElementById('form-exit').addEventListener('submit', e => {
                const f = e.target;
                const done = f.status.value === 'Done';
                const kolom = [f.unit_kantor];
                if (done) kolom.push(f.tanggal_pelaksanaan, f.nomor_memo);
                let pertama = null;
                kolom.forEach(inp => { if (inp.value.trim() === '') { tandai(inp); pertama = pertama || inp; } });
                if (pertama) { e.preventDefault(); pertama.focus(); }
            });
            document.getElementById('form-exit').addEventListener('input', e => {
                if (e.target.classList.contains('invalid')) reset(e.target);
            });
            document.querySelectorAll('#form-exit [data-salah]').forEach(tandai);
            @if (old('status') !== null)
                // Kembali dari validasi server: pulihkan mode (tambah/ubah) dan isiannya.
                (function () {
                    const f = document.getElementById('form-exit');
                    if (f.exit_id.value) {
                        f.action = URL_EXIT.update.replace('__ID__', f.exit_id.value);
                        f._method.disabled = false;
                        document.getElementById('exit-judul').textContent = 'Ubah exit meeting';
                    }
                    if (f.tanggal_pelaksanaan.value) f.tanggal_pelaksanaan.type = 'date';
                    document.getElementById('dlg-exit').showModal();
                })();
            @endif
        </script>
    @endif
    <table class="pkat-table">
        <thead><tr><th>Unit kantor</th><th>Status</th><th>Tanggal pelaksanaan</th><th>Nomor memo</th>@if (auth()->user()->isPindiv())<th class="aksi">Aksi</th>@endif</tr></thead>
        <tbody>
        @forelse ($exitMeetings as $em)
            <tr>
                <td>{{ $em->unit_kantor }}</td>
                <td><span class="rt {{ $em->status === 'Done' ? 'rt-rendah' : 'rt-sedang' }}">{{ $em->status }}</span></td>
                <td>{{ $em->tanggal_pelaksanaan ? Fmt::tgl($em->tanggal_pelaksanaan).' '.$em->tanggal_pelaksanaan->year : '–' }}</td>
                <td>{{ $em->nomor_memo ?: '–' }}</td>
                @if (auth()->user()->isPindiv())
                    <td class="aksi">
                        <button type="button" class="exit-ubah" onclick="bukaExit(this)"
                            data-id="{{ $em->id }}" data-unit="{{ $em->unit_kantor }}" data-status="{{ $em->status }}"
                            data-tanggal="{{ $em->tanggal_pelaksanaan?->format('Y-m-d') }}" data-memo="{{ $em->nomor_memo }}">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                            Ubah
                        </button>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ auth()->user()->isPindiv() ? 5 : 4 }}">Belum ada data exit meeting.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>

<section class="panel">
    <div class="pkat-head">
        <h3>SLA Pelaporan</h3>
        @if (auth()->user()->isPindiv())
            <button type="button" class="aud-add" onclick="bukaSla()"><span aria-hidden="true">+</span> Tambah data SLA</button>
        @endif
    </div>
    <p>Ketepatan pelaporan dinilai saat LHA disampaikan kepada Dewan Komisaris, maksimal {{ config('audit.sla_hari_kerja') }} hari kerja sejak pra-exit meeting.</p>
    <div class="sla-scroll" tabindex="0" aria-label="Tabel SLA pelaporan, geser untuk melihat semua kolom">
        <table>
            <thead>
            <tr>
                <th>Unit kerja</th>
                <th>Tanggal pelaksanaan audit</th>
                <th>Tanggal pra-exit meeting</th>
                <th>Tanggal approval laporan Pemimpin Divisi · SLA {{ config('audit.sla_hari_kerja') }} HK</th>
                <th>Tanggal penyampaian LHA kepada Dirut</th>
                <th>Tanggal penyampaian LHA kepada Dewan Komisaris</th>
                <th>Tanggal penyampaian LHA kepada Direktur yang membidangi</th>
                <th>jatuh tempo laporan pelaporan · {{ config('audit.sla_hari_kerja') }} HK</th>
                <th>Status</th>
                @if (auth()->user()->isPindiv())<th class="aksi">Aksi</th>@endif
            </tr>
            </thead>
            <tbody>
            @forelse ($sladata as $s)
                @php $l = $s['laporan']; @endphp
                <tr>
                    <td>{{ $l->unitKerja->nama }}<br><small>{{ $l->nomor_lha }}</small></td>
                    <td>{{ Fmt::tgl($l->tanggal_audit) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_pra_exit) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_approval) }}<br><small>{{ $s['tahap_approval'] }}</small></td>
                    <td>{{ Fmt::tgl($l->tanggal_dirut) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_dewan_komisaris) }}</td>
                    <td>{{ Fmt::tgl($l->tanggal_direktur) }}</td>
                    <td>{{ Fmt::tgl($s['batas']) }}</td>
                    <td>{{ $s['penilaian'] }}</td>
                    @if (auth()->user()->isPindiv())
                        <td class="aksi">
                            <div class="aksi-ikon">
                                <button type="button" class="ikon-btn" onclick="bukaSla(this)" title="Ubah" aria-label="Ubah {{ $l->unitKerja->nama }}"
                                    data-id="{{ $l->id }}" data-unit="{{ $l->unitKerja->nama }}"
                                    data-pra="{{ $l->tanggal_pra_exit?->format('Y-m-d') }}" data-approval="{{ $l->tanggal_approval?->format('Y-m-d') }}"
                                    data-dirut="{{ $l->tanggal_dirut?->format('Y-m-d') }}" data-dewan="{{ $l->tanggal_dewan_komisaris?->format('Y-m-d') }}"
                                    data-direktur="{{ $l->tanggal_direktur?->format('Y-m-d') }}">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                </button>
                                <button type="button" class="ikon-btn ikon-hapus" onclick="hapusSla(this)" title="Hapus" aria-label="Hapus {{ $l->unitKerja->nama }}" data-id="{{ $l->id }}" data-unit="{{ $l->unitKerja->nama }}">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ auth()->user()->isPindiv() ? 10 : 9 }}">Belum ada data pra-exit meeting.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if (auth()->user()->isPindiv())
        <dialog class="modal modal-lg dlg-form" id="dlg-sla">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">📅</span>
                    <div>
                        <h3 id="sla-judul">Ubah tanggal SLA</h3>
                        <small id="sla-unit"></small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" id="form-sla" novalidate>
                @csrf
                <input type="hidden" name="_method" value="PUT" disabled>
                @if ($errors->hasAny(['unit_kerja', 'nomor_lha', 'tanggal_pra_exit']))
                    <p class="frm-umum">{{ $errors->first() }}</p>
                @endif
                <div class="exit-grid" id="sla-baru">
                    <label class="field exit-unit">Unit kerja
                        <div class="combo">
                            <input name="unit_kerja" maxlength="100" autocomplete="off" data-saran="Kantor Cabang" value="{{ old('unit_kerja') }}" placeholder="Ketik untuk mencari nama KC">
                            <ul class="combo-list" role="listbox" hidden></ul>
                        </div>
                    </label>
                    <label class="field">Nomor LHA<input name="nomor_lha" maxlength="30" value="{{ old('nomor_lha') }}"></label>
                </div>
                <div class="exit-grid">
                    <label class="field">Tanggal pra-exit meeting<input name="tanggal_pra_exit" type="date"></label>
                    <label class="field">Tanggal approval Pemimpin Divisi<input name="tanggal_approval" type="date"></label>
                    <label class="field">Tanggal LHA ke Dirut<input name="tanggal_dirut" type="date"></label>
                    <label class="field">Tanggal LHA ke Dewan Komisaris<input name="tanggal_dewan_komisaris" type="date"></label>
                    <label class="field">Tanggal LHA ke Direktur yang membidangi<input name="tanggal_direktur" type="date"></label>
                </div>
                <p class="aud-hint">Tanggal pelaksanaan audit akan diambil otomatis dari E-Audit. JTO dihitung {{ config('audit.sla_hari_kerja') }} HK mulai H+1 dari pra-exit meeting.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <dialog class="modal dlg-form dlg-konfirmasi" id="dlg-hapus-sla">
            <header>
                <div>
                    <span class="dlg-ico dlg-ico-bahaya" aria-hidden="true">🗑️</span>
                    <div>
                        <h3>Hapus data SLA?</h3>
                        <small id="hapus-sla-unit"></small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" id="form-hapus-sla">
                @csrf
                @method('DELETE')
                <p class="aud-hint">Seluruh laporan audit unit ini akan dihapus, termasuk temuan dan rekomendasinya. Tindakan ini tidak bisa dibatalkan.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-bahaya">Hapus data</button>
                </div>
            </form>
        </dialog>
        <script>
            function hapusSla(btn) {
                document.getElementById('form-hapus-sla').action = @json(route('pkat.sla.destroy', ['laporan' => '__ID__'])).replace('__ID__', btn.dataset.id);
                document.getElementById('hapus-sla-unit').textContent = btn.dataset.unit;
                document.getElementById('dlg-hapus-sla').showModal();
            }
        </script>
        <script>
            pasangCombo(document.getElementById('form-sla'));
            // Tanpa argumen = tambah data SLA baru; dengan tombol baris = ubah tanggal baris itu.
            function bukaSla(btn) {
                const f = document.getElementById('form-sla');
                const ubah = !!btn;
                const d = ubah ? btn.dataset : {};
                f.action = ubah ? @json(route('pkat.sla.update', ['laporan' => '__ID__'])).replace('__ID__', d.id) : @json(route('pkat.sla.store'));
                f._method.disabled = !ubah;
                document.getElementById('sla-baru').hidden = ubah;
                document.getElementById('sla-baru').querySelectorAll('input,select').forEach(el => el.disabled = ubah);
                document.getElementById('sla-judul').textContent = ubah ? 'Ubah tanggal SLA' : 'Tambah data SLA';
                document.getElementById('sla-unit').textContent = ubah ? d.unit : 'Unit kerja dan tanggal-tanggal pelaporan.';
                f.tanggal_pra_exit.value = d.pra || '';
                f.tanggal_approval.value = d.approval || '';
                f.tanggal_dirut.value = d.dirut || '';
                f.tanggal_dewan_komisaris.value = d.dewan || '';
                f.tanggal_direktur.value = d.direktur || '';
                document.getElementById('dlg-sla').showModal();
            }
            @if ($errors->hasAny(['unit_kerja', 'nomor_lha']))
                bukaSla();
            @endif
        </script>
    @endif
    <small>Simulasi · Pra-exit = hari ke-0, hitungan mulai H+1. Sabtu, Minggu, dan hari libur nasional dikecualikan (tabel hari_liburs). KPI periode mencakup laporan dengan tenggat pada {{ config('audit.label_periode') }}.</small>
</section>

<section class="panel" id="rating-unit">
    <div class="pkat-head">
        <h3>Rating unit kantor · {{ $tahunRating }}</h3>
        <form method="GET" action="{{ route('pkat.index') }}#rating-unit" class="rating-cari" role="search">
            <div class="tahun-dd" id="tahun-dd">
                <button type="button" class="tahun-btn" aria-haspopup="listbox" aria-expanded="false" onclick="bukaTahun(this)">Tahun {{ $tahunRating }} <span aria-hidden="true">▾</span></button>
                <ul class="tahun-list" role="listbox" hidden>
                    @foreach ($opsiTahun as $th)
                        <li class="{{ $th === $tahunRating ? 'aktif' : '' }}">
                            <a href="{{ route('pkat.index', array_filter(['tahun' => $th, 'cari' => $cari])) }}#rating-unit" role="option" @if ($th === $tahunRating) aria-selected="true" @endif>Tahun {{ $th }}</a>
                            @if (auth()->user()->isPindiv() && in_array($th, $tahunBisaDihapus, true))
                                <button type="button" class="tahun-hapus" title="Hapus tahun {{ $th }}" aria-label="Hapus tahun {{ $th }}" onclick="hapusTahun({{ $th }})">
                                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            @endif
                        </li>
                    @endforeach
                    @if (auth()->user()->isPindiv())
                        <li class="tahun-tambah"><button type="button" onclick="tambahTahun()">+ Tambah tahun…</button></li>
                    @endif
                </ul>
            </div>
            <script>
                const dd = document.getElementById('tahun-dd');
                function bukaTahun(btn) {
                    const ul = dd.querySelector('.tahun-list');
                    ul.hidden = !ul.hidden;
                    btn.setAttribute('aria-expanded', String(!ul.hidden));
                }
                document.addEventListener('click', e => {
                    if (dd.isConnected && !dd.contains(e.target)) {
                        dd.querySelector('.tahun-list').hidden = true;
                        dd.querySelector('.tahun-btn').setAttribute('aria-expanded', 'false');
                    }
                });
                document.addEventListener('keydown', e => {
                    if (e.key === 'Escape' && dd.isConnected) dd.querySelector('.tahun-list').hidden = true;
                });
                // "Tambah tahun" mengganti dropdown dengan kolom angka; Enter atau tombol Cari membuka tahun itu.
                function tambahTahun() {
                    const inp = document.createElement('input');
                    inp.type = 'number'; inp.name = 'tahun'; inp.min = 2000; inp.max = 2100;
                    inp.placeholder = 'Contoh: {{ $tahunRating + 1 }}'; inp.required = true;
                    inp.setAttribute('aria-label', 'Tahun baru');
                    inp.style.cssText = 'height:38px;width:130px;padding:0 10px;border:1px solid #d6e0ea;border-radius:8px;font:inherit';
                    const tambah = document.createElement('input');
                    tambah.type = 'hidden'; tambah.name = 'tambah'; tambah.value = '1';
                    dd.replaceWith(inp, tambah);
                    inp.focus();
                }
                @if (auth()->user()->isPindiv())
                    function hapusTahun(th) {
                        const f = document.getElementById('form-hapus-tahun');
                        f.action = @json(route('pkat.tahun.destroy', ['tahun' => '__T__'])).replace('__T__', th);
                        f.dari.value = {{ $tahunRating }};
                        document.getElementById('hapus-tahun-label').textContent = 'Tahun ' + th;
                        dd.querySelector('.tahun-list').hidden = true;
                        document.getElementById('dlg-hapus-tahun').showModal();
                    }
                @endif
            </script>
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari unit kantor" aria-label="Cari unit kantor" autocomplete="off">
            <button type="submit" class="aud-btn aud-btn-primary">Cari</button>
            @if ($cari !== '')<a class="aud-btn" href="{{ route('pkat.index', ['tahun' => $tahunRating]) }}#rating-unit">Reset</a>@endif
        </form>
        @if (auth()->user()->isPindiv())
            <dialog class="modal dlg-form dlg-konfirmasi" id="dlg-hapus-tahun">
                <header>
                    <div>
                        <span class="dlg-ico dlg-ico-bahaya" aria-hidden="true">🗑️</span>
                        <div>
                            <h3>Hapus tahun?</h3>
                            <small id="hapus-tahun-label"></small>
                        </div>
                    </div>
                    <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
                </header>
                <form method="POST" id="form-hapus-tahun">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="dari">
                    <p class="aud-hint">Tahun ini akan dihapus dari pilihan filter. Belum ada rating yang tersimpan di tahun ini, jadi tidak ada data rating yang hilang.</p>
                    <div class="form-actions">
                        <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                        <button type="submit" class="aud-btn aud-btn-bahaya">Hapus tahun</button>
                    </div>
                </form>
            </dialog>
        @endif
    </div>
    @if (auth()->user()->isPindiv())
        <dialog class="modal modal-lg dlg-form" id="dlg-rating">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">⭐</span>
                    <div>
                        <h3>Ubah rating unit kantor</h3>
                        <small>Rating PKAT tahun {{ $tahunRating }}. Rating audit akan terhubung ke E-Audit, jadi belum bisa diisi di sini.</small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('pkat.rating.update') }}" id="form-rating" novalidate>
                @csrf
                @method('PUT')
                @if ($errors->hasAny(['unit_kantor', 'rating_pkat']))
                    <p class="frm-umum">{{ $errors->first() }}</p>
                @endif
                <input type="hidden" name="tahun" value="{{ old('tahun', $tahunRating) }}">
                <div class="exit-grid">
                    <div class="field exit-unit">Unit
                        <input type="text" id="rating-unit-nama" value="{{ old('unit_kantor') }}" readonly>
                        <input type="hidden" name="unit_kantor" value="{{ old('unit_kantor') }}">
                    </div>
                    <label class="field">Rating PKAT
                        <select name="rating_pkat" required>
                            <option value="">Pilih rating</option>
                            @foreach ($opsiRating as $r)<option @selected(old('rating_pkat') === $r)>{{ $r }}</option>@endforeach
                        </select>
                    </label>
                </div>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <dialog class="modal dlg-form dlg-konfirmasi" id="dlg-hapus-rating">
            <header>
                <div>
                    <span class="dlg-ico dlg-ico-bahaya" aria-hidden="true">🗑️</span>
                    <div>
                        <h3>Hapus rating?</h3>
                        <small id="hapus-rating-unit"></small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" id="form-hapus-rating">
                @csrf
                @method('DELETE')
                <input type="hidden" name="tahun" value="{{ $tahunRating }}">
                <p class="aud-hint">Rating PKAT unit ini untuk tahun {{ $tahunRating }} akan dikosongkan dan kembali menjadi "Belum dinilai". Unit kantornya tidak dihapus.</p>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-bahaya">Hapus rating</button>
                </div>
            </form>
        </dialog>
        <script>
            function hapusRating(btn) {
                document.getElementById('form-hapus-rating').action = @json(route('pkat.rating.destroy', ['unitKerja' => '__ID__'])).replace('__ID__', btn.dataset.id);
                document.getElementById('hapus-rating-unit').textContent = btn.dataset.unit;
                document.getElementById('dlg-hapus-rating').showModal();
            }
        </script>
        <script>
            function bukaRating(btn) {
                const f = document.getElementById('form-rating');
                f.unit_kantor.value = btn.dataset.unit;
                document.getElementById('rating-unit-nama').value = btn.dataset.unit;
                f.rating_pkat.value = btn.dataset.rating;
                document.getElementById('dlg-rating').showModal();
            }
            @if ($errors->hasAny(['unit_kantor', 'rating_pkat']))
                document.getElementById('dlg-rating').showModal();
            @endif
        </script>
    @endif
    <table>
        <thead><tr><th>Jenis</th><th>Unit</th><th>Rating PKAT</th><th>Rating audit</th>@if (auth()->user()->isPindiv())<th class="aksi">Aksi</th>@endif</tr></thead>
        <tbody>
        @foreach ($ratings as $u)
            <tr>
                <td><span class="pkat-tag">{{ $u->singkatan }}</span></td>
                <td>{{ $u->nama }} @if ($u->kode)<small class="kode-kantor">{{ $u->kode }}</small>@endif</td>
                <td>@if ($u->rating_pkat)<span class="rt rt-{{ \Illuminate\Support\Str::slug($u->rating_pkat) }}">{{ $u->rating_pkat }}</span>@else<span class="rt rt-belum">Belum dinilai</span>@endif</td>
                <td>@if ($u->rating_audit)<span class="rt rt-{{ \Illuminate\Support\Str::slug($u->rating_audit) }}">{{ $u->rating_audit }}</span>@else<span class="rt rt-belum">Menunggu E-Audit</span>@endif</td>
                @if (auth()->user()->isPindiv())
                    <td class="aksi">
                        <div class="aksi-ikon">
                            <button type="button" class="ikon-btn" onclick="bukaRating(this)" title="Ubah" aria-label="Ubah rating {{ $u->nama }}" data-unit="{{ $u->nama }}" data-rating="{{ $u->rating_pkat }}">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                            </button>
                            @if ($u->id && $u->rating_pkat)
                                <button type="button" class="ikon-btn ikon-hapus" onclick="hapusRating(this)" title="Hapus rating" aria-label="Hapus rating {{ $u->nama }}" data-id="{{ $u->id }}" data-unit="{{ $u->nama }}">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            @endif
                        </div>
                    </td>
                @endif
            </tr>
        @endforeach
        @if ($ratings->isEmpty())
            <tr><td colspan="{{ auth()->user()->isPindiv() ? 5 : 4 }}">Unit kantor "{{ $cari }}" tidak ditemukan.</td></tr>
        @endif
        </tbody>
    </table>
    @if ($ratings->total() > 0)
        <nav class="pkat-paging" aria-label="Halaman rating unit kantor">
            <span class="pkat-paging-info">Menampilkan {{ $ratings->firstItem() }}–{{ $ratings->lastItem() }} dari {{ $ratings->total() }} unit</span>
            @if ($ratings->hasPages())
                <div class="pkat-paging-btns">
                    @if ($ratings->onFirstPage())<span class="pg pg-off">‹ Sebelumnya</span>@else<a class="pg" href="{{ $ratings->previousPageUrl() }}">‹ Sebelumnya</a>@endif
                    <span class="pg pg-now">{{ $ratings->currentPage() }} / {{ $ratings->lastPage() }}</span>
                    @if ($ratings->hasMorePages())<a class="pg" href="{{ $ratings->nextPageUrl() }}">Berikutnya ›</a>@else<span class="pg pg-off">Berikutnya ›</span>@endif
                </div>
            @endif
        </nav>
    @endif
</section>
</div>
@endsection
