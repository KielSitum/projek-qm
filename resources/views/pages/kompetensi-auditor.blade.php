@extends('layouts.app')
@use('App\Support\Fmt')
@section('title', 'Kompetensi Auditor · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', ['label' => 'Penilaian Auditor', 'judul' => 'Kompetensi Auditor', 'deskripsi' => 'Penilaian kompetensi auditor berdasarkan pelaksanaan, pelaporan, tindak lanjut, dan pengaduan.', 'ikon' => '🎓'])
<div class="aud-page">

<div class="aud-stats">
    <div class="aud-stat s-blue">
        <span class="aud-stat-ico" aria-hidden="true">👥</span>
        <div><small>{{ $individual ? 'Total auditor' : 'Portofolio' }}</small><b>{{ $individual ? $totalAuditor : $entries->count() }}</b></div>
    </div>
    <div class="aud-stat s-orange">
        <span class="aud-stat-ico" aria-hidden="true">⭐</span>
        <div><small>Rerata skor individu</small><b>{{ Fmt::angka($rerata) }}</b></div>
    </div>
    <div class="aud-stat s-cyan">
        <span class="aud-stat-ico" aria-hidden="true">🧩</span>
        <div><small>Parameter penilaian</small><b>{{ count(config('audit.bobot')) }}</b></div>
    </div>
</div>

@if ($individual && $bisaFilter)
    {{-- Bilah atas: pencarian, filter jabatan, dan tombol tambah dalam satu baris --}}
    <div class="aud-bar">
        <form method="GET" action="{{ route('kompetensi-auditor.index') }}" class="aud-filter">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama auditor" autocomplete="off" aria-label="Cari nama auditor">
            <select name="jabatan" onchange="this.form.submit()" aria-label="Filter jabatan">
                <option value="">Semua jabatan</option>
                @foreach ($jabatans as $j)
                    <option @selected($j === $jabatan)>{{ $j }}</option>
                @endforeach
            </select>
            @if ($q !== '' || $jabatan !== '')
                <a class="aud-reset" href="{{ route('kompetensi-auditor.index') }}">Reset</a>
            @endif
        </form>
        <button type="button" class="aud-add" onclick="document.getElementById('dlg-auditor').showModal()">
            <span aria-hidden="true">+</span> Tambah auditor
        </button>
    </div>

    <dialog class="modal" id="dlg-auditor">
        <header>
            <h3>Tambah auditor</h3>
            <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
        </header>
        <form method="POST" action="{{ route('auditor.store') }}">
            @csrf
            <label class="field">NPP / Kode
                <input name="kode" inputmode="numeric" pattern="[0-9]*" maxlength="20" required value="{{ old('kode') }}" placeholder="Angka saja, mis. 3564" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                @error('kode')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="field">Nama
                <input name="nama" maxlength="100" required value="{{ old('nama') }}" placeholder="Nama lengkap auditor">
            </label>
            <label class="field">Email
                <input type="email" name="email" maxlength="150" required value="{{ old('email') }}" placeholder="nama@banksumut.co.id">
                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="field">Jabatan
                <select name="jabatan" id="pilih-jabatan" required onchange="document.getElementById('jabatan-lain').hidden = this.value !== '__lain'; document.getElementById('input-jabatan-lain').required = this.value === '__lain'">
                    <option value="">Pilih jabatan</option>
                    @foreach ($daftarJabatan as $j)
                        <option value="{{ $j }}" @selected(old('jabatan') === $j)>{{ $j }}</option>
                    @endforeach
                    <option value="__lain" @selected(old('jabatan') === '__lain')>Lainnya…</option>
                </select>
            </label>
            <label class="field" id="jabatan-lain" @if (old('jabatan') !== '__lain') hidden @endif>Nama jabatan lain
                <input name="jabatan_lain" id="input-jabatan-lain" maxlength="100" value="{{ old('jabatan_lain') }}" placeholder="Tulis jabatan">
            </label>
            <label class="field">Unit kerja
                <select name="unit_kerja" required>
                    <option value="">Pilih unit kerja</option>
                    @foreach ($daftarUnit as $kodeUnit => $namaUnit)
                        <option value="{{ $kodeUnit }}" @selected(old('unit_kerja') === (string) $kodeUnit)>{{ $namaUnit }}</option>
                    @endforeach
                </select>
                @error('unit_kerja')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <div class="form-actions">
                <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
            </div>
        </form>
    </dialog>
    @if ($errors->hasAny(['kode', 'nama', 'email', 'jabatan', 'jabatan_lain', 'unit_kerja']))
        <script>document.getElementById('dlg-auditor').showModal()</script>
    @endif
@endif

@if ($individual)
    <p class="aud-count">{{ $halaman->total() }} auditor{{ $q !== '' || $jabatan !== '' ? ' ditemukan' : '' }}</p>
@endif

@if ($entries->isEmpty())
    <div class="aud-empty">Auditor tidak ditemukan. Coba nama lain atau pilih semua jabatan.</div>
@else
    <section class="panel">
        <h3>Penilaian QA</h3>
        <table>
            @if ($individual)
                <thead><tr><th>Nama auditor</th><th>Jabatan</th><th>Unit Kerja</th><th>Skor individu</th></tr></thead>
                <tbody>
                @foreach ($entries as $e)
                    <tr><td>{{ $e['auditor']->nama }}</td><td>{{ $e['auditor']->jabatan }}</td><td>{{ $e['auditor']->cabang ?: '–' }}</td><td>{{ Fmt::angka($e['skor']) }}</td></tr>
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

    <div class="aud-list">
    @foreach ($entries as $e)
        <details class="aud-card" @if (session('buka') === ($e['auditor']->id ?? null)) open @endif>
            <summary>
                <span class="aud-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of($e['nama'])->explode(' ')->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
                <span class="aud-name">
                    <b>{{ $e['nama'] }}</b>
                    <small>Rincian parameter</small>
                </span>
            </summary>

            <div class="aud-body">
                <table class="aud-table">
                    <thead><tr><th>Parameter</th><th class="num">Bobot</th><th class="num">Skor</th><th>Dasar</th><th>Rumus</th></tr></thead>
                    <tbody>
                    @foreach ($e['parameter'] as $p)
                        <tr>
                            <td>{{ $p['nama'] }}</td>
                            <td class="num">{{ $p['bobot'] }}%</td>
                            <td class="num">{{ Fmt::angka($p['skor'], $p['skor'] == floor($p['skor']) ? 0 : 2) }}<span class="aud-bar-skor" aria-hidden="true"><i style="width: {{ max(0, min(100, (float) $p['skor'])) }}%"></i></span></td>
                            <td>{{ $p['dasar'] }}</td>
                            <td>{{ $p['rumus'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="aud-grid">
                    <section class="aud-box">
                        <h4>Pengaduan auditee</h4>
                        <p>{{ $e['skor_pengaduan'] !== null ? Fmt::angka($e['skor_pengaduan']) : 'Belum diinput.' }}</p>
                        @if ($individual && $bisaFilter)
                            <button type="button" class="aud-btn aud-edit" onclick="aud.buka(this)">{{ $e['skor_pengaduan'] !== null ? 'Ubah skor' : 'Isi skor' }}</button>
                            <form method="POST" action="{{ route('penilaian.update', $e['auditor']) }}" hidden>
                                @csrf @method('PUT')
                                <label class="field">Skor (0–100)
                                    <input name="skor_pengaduan" type="number" min="0" max="100" step="0.01" inputmode="decimal"
                                           value="{{ $e['skor_pengaduan'] }}" placeholder="Contoh: 100">
                                </label>
                                <p class="aud-hint">Kosongkan jika belum ada data.</p>
                                <div class="aud-actions">
                                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                                    <button type="button" class="aud-btn" onclick="aud.tutup(this)">Batal</button>
                                </div>
                            </form>
                        @endif
                    </section>

                    <section class="aud-box">
                        <h4>Pengembangan auditor</h4>
                        @foreach ($e['pengembangan'] as $p)
                            <p class="aud-text">@if (! $individual)<b>{{ $p['nama'] }}:</b> @endif{{ $p['teks'] ?: 'Belum diinput.' }}</p>
                        @endforeach
                        @if ($individual && $bisaFilter)
                            <button type="button" class="aud-btn aud-edit" onclick="aud.buka(this)">{{ $e['pengembangan']->first()['teks'] ?? null ? 'Ubah pengembangan' : 'Isi pengembangan' }}</button>
                            <form method="POST" action="{{ route('penilaian.update', $e['auditor']) }}" hidden>
                                @csrf @method('PUT')
                                <label class="field">Kalimat pengembangan
                                    <textarea name="pengembangan" rows="3" maxlength="2000" required placeholder="Tulis kalimat pengembangan"></textarea>
                                </label>
                                <div class="aud-actions">
                                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                                    <button type="button" class="aud-btn" onclick="aud.tutup(this)">Batal</button>
                                </div>
                            </form>
                        @endif
                    </section>
                </div>
            </div>
        </details>
    @endforeach
    </div>
    @if ($halaman)
        @include('partials.paging', ['halaman' => $halaman, 'satuan' => 'auditor'])
    @endif
@endif
</div>
@if ($individual && $bisaFilter)
<script>
    // Form input hanya tampil setelah tombol Ubah/Isi diklik.
    window.aud = {
        buka(btn) { const box = btn.closest('.aud-box'); box.querySelector('form').hidden = false; btn.hidden = true; box.querySelector('input,textarea').focus(); },
        tutup(btn) { const box = btn.closest('.aud-box'); box.querySelector('form').hidden = true; box.querySelector('.aud-edit').hidden = false; },
    };
</script>
@endif
@endsection
