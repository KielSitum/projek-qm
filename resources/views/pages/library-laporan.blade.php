@extends('layouts.app')
@use('App\Support\Fmt')
@use('Illuminate\Support\Facades\Storage')
@section('title', $hero['judul'] . ' · Portal Kinerja dan Mutu Audit')

@section('content')
@include('partials.page-hero', $hero)
@if ($aktif)
    <form class="filter-bar{{ $wajib ? ' filter-wajib' : '' }}" method="GET" action="{{ route($rute) }}">
        <label class="f-item">
            <span class="f-label">Kategori dokumen</span>
            <select name="kategori" onchange="if (this.form.elements.jenis) this.form.elements.jenis.value = 0; this.form.submit()">
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected($k->id === $aktif->id)>{{ $k->judul }}</option>
                @endforeach
            </select>
        </label>
        @unless ($wajib)
        <label class="f-item">
            <span class="f-label">Jenis dokumen</span>
            <select name="jenis" onchange="this.form.submit()" @disabled($aktif->jenisDokumens->isEmpty())>
                <option value="0">{{ $aktif->jenisDokumens->isEmpty() ? 'Tidak ada jenis' : 'Semua jenis' }}</option>
                @foreach ($aktif->jenisDokumens as $j)
                    <option value="{{ $j->id }}" @selected($j->id === $jenisId)>{{ $j->nama }}</option>
                @endforeach
            </select>
        </label>
        @endunless
        @if ($wajib)
        <label class="f-item">
            <span class="f-label">Tahun</span>
            <select name="tahun" onchange="this.form.submit()">
                @unless ($isCatatan)<option value="0">Semua tahun</option>@endunless
                @foreach ($tahuns as $t)
                    <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                @endforeach
            </select>
        </label>
        @endif
        <label class="f-item f-search">
            <span class="f-label">Cari dalam kategori</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul, unit, nomor, atau tema" autocomplete="off">
        </label>
        <div class="f-actions">
            <button type="submit" class="f-btn">Cari</button>
            @if ($q !== '' || $jenisId || (! $isCatatan && $tahun))
                <a class="f-reset" href="{{ route($rute, ['kategori' => $aktif->id]) }}">Reset</a>
            @endif
            @if (auth()->user()->isPindiv())
                @if ($isCatatan)
                    <button type="button" class="aud-btn" onclick="document.getElementById('dlg-import').showModal()">Import Excel</button>
                @endif
                <button type="button" class="aud-add" onclick="document.getElementById('dlg-dokumen').showModal()">
                    <span aria-hidden="true">+</span> Add
                </button>
            @endif
        </div>
    </form>

    @if (auth()->user()->isPindiv())
        <dialog class="modal dlg-form" id="dlg-dokumen">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">📄</span>
                    <div>
                        <h3>Tambah dokumen</h3>
                        <small>Unggah dokumen baru ke {{ $hero['judul'] }}.</small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('dokumen.store') }}" enctype="multipart/form-data">
                @csrf
                <label class="field">Kategori dokumen
                    <select name="kategori_dokumen_id" id="dok-kategori" onchange="filterJenisDok()">
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" @selected((int) old('kategori_dokumen_id', $aktif->id) === $k->id)>{{ $k->judul }}</option>
                        @endforeach
                    </select>
                </label>
                @unless ($wajib)
                <label class="field" id="dok-jenis-wrap">Jenis dokumen
                    <select name="jenis_dokumen_id" id="dok-jenis">
                        <option value="">Pilih jenis (opsional)</option>
                        @foreach ($kategoris as $k)
                            @foreach ($k->jenisDokumens as $j)
                                <option value="{{ $j->id }}" data-kategori="{{ $k->id }}" @selected((int) old('jenis_dokumen_id') === $j->id)>{{ $j->nama }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </label>
                @endunless
                <label class="field">Nomor dokumen
                    <input name="nomor" maxlength="60" required value="{{ old('nomor') }}">
                    @error('nomor')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <label class="field">Perihal
                    <input name="perihal" maxlength="200" required value="{{ old('perihal') }}">
                    @error('perihal')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <label class="field">PIC
                    <input name="pic" maxlength="100" required value="{{ old('pic') }}">
                    @error('pic')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <label class="field">Upload file <small>(maks. 50 MB)</small>
                    <input type="file" name="berkas" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png">
                    @error('berkas')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Simpan</button>
                </div>
            </form>
        </dialog>
        <script>
            function filterJenisDok() {
                const sel = document.getElementById('dok-jenis');
                if (!sel) return;
                const kat = document.getElementById('dok-kategori').value;
                let ada = false;
                for (const o of sel.options) {
                    if (!o.dataset.kategori) continue;
                    const cocok = o.dataset.kategori === kat;
                    o.hidden = o.disabled = !cocok;
                    ada = ada || cocok;
                    if (!cocok && o.selected) sel.value = '';
                }
                document.getElementById('dok-jenis-wrap').hidden = !ada;
            }
            filterJenisDok();
            @if ($errors->hasAny(['kategori_dokumen_id', 'nomor', 'perihal', 'pic', 'berkas']))
                document.getElementById('dlg-dokumen').showModal();
            @endif
        </script>
    @endif

    @if ($isCatatan && auth()->user()->isPindiv())
        <dialog class="modal dlg-form" id="dlg-import">
            <header>
                <div>
                    <span class="dlg-ico" aria-hidden="true">📊</span>
                    <div>
                        <h3>Import catatan dari Excel</h3>
                        <small>{{ $aktif->judul }}</small>
                    </div>
                </div>
                <button type="button" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
            </header>
            <form method="POST" action="{{ route('catatan-eksternal.import') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="kategori_dokumen_id" value="{{ $aktif->id }}">
                <label class="field">Tahun
                    <input type="number" name="tahun" required min="2000" max="2100" value="{{ old('tahun', $tahun ?: now()->year) }}">
                    @error('tahun')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <label class="field">Berkas Excel
                    <input type="file" name="berkas_excel" required accept=".xlsx,.xls,.csv,.tsv,.txt">
                    @error('berkas_excel')<small class="frm-err">{{ $message }}</small>@enderror
                </label>
                <div class="form-actions">
                    <button type="button" class="aud-btn" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="aud-btn aud-btn-primary">Import</button>
                </div>
            </form>
        </dialog>
        @if ($errors->hasAny(['berkas_excel', 'kategori_dokumen_id', 'tahun']))
            <script>document.getElementById('dlg-import').showModal();</script>
        @endif
    @endif

    @if ($isCatatan)
        <section class="panel">
            <h3>{{ $aktif->judul }}</h3>
            <small>{{ $catatans->count() }} baris</small>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>No</th><th>Temuan</th><th>Rekomendasi</th><th>Komitmen tindak lanjut</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($catatans as $c)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{!! nl2br(e($c->temuan)) !!}</td>
                                <td>{!! nl2br(e($c->rekomendasi)) !!}</td>
                                <td>{!! nl2br(e($c->komitmen_tindak_lanjut)) !!}</td>
                                <td><span class="status-pill {{ $c->status === 'Selesai' ? 'selesai' : 'proses' }}">{{ $c->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada data. Gunakan Import Excel untuk mengisi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @forelse ($dokumens as $d)
        @if ($loop->first)<small>{{ $dokumens->count() }} dokumen</small>@endif
        <details>
            <summary>{{ collect([$d->nomor, $d->unitKerja?->nama, $d->judul])->filter()->implode(' · ') }}</summary>
            <p>@unless ($wajib)<b>{{ $d->jenis?->nama }}</b> · @endunless Terbit {{ Fmt::tgl($d->tanggal_terbit) }} {{ $d->tanggal_terbit?->year }}</p>
            @if ($d->pic)<p>PIC: {{ $d->pic }}</p>@endif
            @if ($d->berkas_path)<p><a href="{{ route('dokumen.unduh', $d) }}">Unduh berkas</a></p>@endif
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
        @if (! $wajib || $q !== '')
            <section class="panel">
                <h3>0 dokumen</h3>
                {{ $q ? 'Tidak ada dokumen yang cocok dengan pencarian.' : 'Belum ada contoh dokumen dalam pilihan ini.' }}
            </section>
        @endif
    @endforelse
@endif
@endsection
