<?php

namespace Database\Seeders;

use App\Models\Auditor;
use App\Models\Dokumen;
use App\Models\HariLibur;
use App\Models\KategoriDokumen;
use App\Models\LaporanAudit;
use App\Models\PenilaianAuditor;
use App\Models\Rekomendasi;
use App\Models\Temuan;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

/** Data simulasi Triwulan III 2026 sesuai prototipe Portal Kinerja dan Mutu Audit. */
class AuditSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh dibuat dengan create(), jadi hanya boleh berjalan sekali. Jika sudah pernah di-seed
        // (tanggal libur contoh sudah ada), lewati supaya db:seed tidak gagal dan data contoh tidak muncul lagi.
        if (HariLibur::where('tanggal', '2026-08-17')->exists()) {
            $this->command?->warn('AuditSeeder dilewati: data contoh sudah ada.');

            return;
        }

        foreach ([['2026-08-17', 'Hari Kemerdekaan RI'], ['2026-08-25', 'Libur nasional']] as [$tgl, $ket]) {
            HariLibur::create(['tanggal' => $tgl, 'keterangan' => $ket]);
        }

        $unit = [
            'KC A' => UnitKerja::create(['nama' => 'KC A', 'jenis' => 'Kantor Cabang', 'rating_pkat' => 'Sedang', 'rating_audit' => 'Sedang']),
            'KC B' => UnitKerja::create(['nama' => 'KC B', 'jenis' => 'Kantor Cabang', 'rating_pkat' => 'Sedang', 'rating_audit' => 'Tinggi']),
            'KCP C' => UnitKerja::create(['nama' => 'KCP C', 'jenis' => 'Kantor Cabang Pembantu', 'rating_pkat' => 'Sedang', 'rating_audit' => null]),
        ];

        $a = Auditor::create(['kode' => 'Auditor A', 'nama' => 'Ayu Lestari', 'jabatan' => 'Pemimpin Auditor Wilayah']);
        $b = Auditor::create(['kode' => 'Auditor B', 'nama' => 'Rizky Pratama', 'jabatan' => 'Auditor Wilayah']);

        foreach ([[$a, 18, 20], [$b, 16, 20]] as [$auditor, $poin, $maks]) {
            PenilaianAuditor::create([
                'auditor_id' => $auditor->id,
                'periode_mulai' => '2026-07-01',
                'periode_selesai' => '2026-09-30',
                'poin_qa' => $poin,
                'poin_qa_maks' => $maks,
                'skor_pengaduan' => 100,
                'pengembangan' => 'Reviu berikutnya memprioritaskan kejelasan bukti penyelesaian rekomendasi dan ketepatan penyusunan laporan.',
            ]);
        }

        // [nomor, unit, auditor, aktivitas, audit, pra-exit, approval, dirut, dewan komisaris, direktur, terbit]
        $lha = [
            ['LHA-01', 'KC A', $a, 'Pembukaan rekening', '2026-07-01', '2026-07-10', '2026-07-14', '2026-07-14', '2026-07-15', '2026-07-15', '2026-07-14'],
            ['LHA-02', 'KC B', $b, 'Administrasi kredit', '2026-07-06', '2026-07-17', '2026-08-14', '2026-08-18', '2026-08-19', '2026-08-18', '2026-08-14'],
            ['LHA-03', 'KC A', $a, 'Pembukaan rekening', '2026-08-20', '2026-08-31', '2026-09-16', '2026-09-17', '2026-09-18', '2026-09-18', '2026-09-16'],
            ['LHA-04', 'KC A', $b, 'Pembukaan rekening', '2026-09-07', '2026-09-23', '2026-09-24', '2026-09-28', '2026-09-29', '2026-09-28', '2026-09-27'],
        ];
        $laporan = [];
        foreach ($lha as [$no, $u, $auditor, $aktivitas, $audit, $pra, $appr, $dirut, $dewan, $direktur, $terbit]) {
            $laporan[$no] = LaporanAudit::create([
                'nomor_lha' => $no,
                'tahun_pkat' => 2026,
                'unit_kerja_id' => $unit[$u]->id,
                'auditor_id' => $auditor->id,
                'aktivitas' => $aktivitas,
                'status' => 'Terbit',
                'tanggal_audit' => $audit,
                'tanggal_pra_exit' => $pra,
                'tanggal_approval' => $appr,
                'tanggal_dirut' => $dirut,
                'tanggal_dewan_komisaris' => $dewan,
                'tanggal_direktur' => $direktur,
                'tanggal_terbit' => $terbit,
            ]);
        }
        // Penugasan PKAT yang masih berjalan.
        LaporanAudit::create([
            'tahun_pkat' => 2026,
            'unit_kerja_id' => $unit['KCP C']->id,
            'auditor_id' => $a->id,
            'aktivitas' => 'Pembukaan rekening',
            'status' => 'Dalam proses',
        ]);

        $t1 = Temuan::create(['kode' => 'T-001', 'laporan_audit_id' => $laporan['LHA-01']->id, 'aktivitas' => 'Pembukaan rekening', 'jenis_penyimpangan' => 'Arsip KTP tidak tersedia', 'tema' => 'Pengarsipan identitas', 'tanggal_temuan' => '2026-07-10', 'uraian' => 'Salinan KTP tidak tersedia dalam arsip pembukaan rekening.']);
        $t2 = Temuan::create(['kode' => 'T-002', 'laporan_audit_id' => $laporan['LHA-02']->id, 'aktivitas' => 'Administrasi kredit', 'jenis_penyimpangan' => 'Bukti reviu agunan', 'tema' => 'Reviu agunan', 'tanggal_temuan' => '2026-08-10', 'uraian' => 'Bukti reviu supervisor atas agunan tidak lengkap.']);
        $t3 = Temuan::create(['kode' => 'T-003', 'laporan_audit_id' => $laporan['LHA-03']->id, 'aktivitas' => 'Pembukaan rekening', 'jenis_penyimpangan' => 'Formulir belum ditandatangani', 'tema' => 'Formulir pembukaan', 'tanggal_temuan' => '2026-09-10', 'uraian' => 'Formulir pembukaan rekening belum ditandatangani.']);
        $t4 = Temuan::create(['kode' => 'T-004', 'laporan_audit_id' => $laporan['LHA-04']->id, 'temuan_awal_id' => $t1->id, 'aktivitas' => 'Pembukaan rekening', 'jenis_penyimpangan' => 'Arsip KTP tidak tersedia', 'tema' => 'Pengarsipan identitas', 'tanggal_temuan' => '2026-09-08', 'uraian' => 'Penyimpangan pengarsipan yang sama terjadi pada rekening baru setelah perbaikan.']);

        $t1->buktis()->create(['tanggal' => '2026-07-28', 'keterangan' => 'Perbaikan diterapkan. Supervisor mulai memeriksa arsip sebelum berkas ditutup.']);
        $t4->buktis()->create(['tanggal' => '2026-09-23', 'keterangan' => 'QA memverifikasi unit, pengendalian, dan tanggal kejadian. T-004 ditautkan ke T-001.']);

        $rekom = [
            ['R-01', 'LHA-01', 'KC A', $t1, 'Sedang', '2026-07-31', 'Selesai terverifikasi', 'Arsip awal dilengkapi dan reviu supervisor diterapkan 28 Juli. QA memverifikasi bukti pada 30 Juli.', 'Uji September menemukan kelemahan kembali pada rekening baru (T-004).', '2026-07-30'],
            ['R-02', 'LHA-02', 'KC B', $t2, 'Tinggi', '2026-08-31', 'Terpenuhi sebagian', 'Empat berkas agunan dilengkapi. Bukti pelaksanaan reviu supervisor atas pencairan baru masih ditunggu.', 'Pemimpin KC B menyerahkan log persetujuan. QA menguji tanggal reviu terhadap tanggal pencairan.', null],
            ['R-03', 'LHA-03', 'KC A', $t3, 'Rendah', '2026-09-25', 'Selesai terverifikasi', 'Unit melengkapi formulir dan QA memverifikasi sampel berkas pada 24 September.', 'Uji berikutnya dijadwalkan pada reviu triwulan IV.', '2026-09-24'],
            ['R-04', 'LHA-04', 'KC A', $t4, 'Sedang', '2026-10-20', 'Dalam proses', 'Rekomendasi baru untuk memperkuat pemeriksaan arsip identitas. Tenggat berada pada triwulan IV.', 'Pemimpin KC A menelusuri penyebab kegagalan kontrol dan menyerahkan bukti perbaikan.', null],
        ];
        foreach ($rekom as [$kode, $no, $u, $temuan, $risiko, $tenggat, $status, $tl, $verifikasi, $tglVerif]) {
            Rekomendasi::create([
                'kode' => $kode,
                'laporan_audit_id' => $laporan[$no]->id,
                'unit_kerja_id' => $unit[$u]->id,
                'temuan_id' => $temuan->id,
                'risiko' => $risiko,
                'tenggat' => $tenggat,
                'status' => $status,
                'tindak_lanjut' => $tl,
                'langkah_verifikasi' => $verifikasi,
                'tanggal_verifikasi' => $tglVerif,
            ]);
        }

        // Library laporan.
        $kategori = [
            'A' => ['Temuan Audit', ['Laporan Hasil Audit Berkala', 'Laporan Hasil Audit Rutin', 'Laporan Surveillance Audit', 'Laporan Audit Tematik', 'Laporan Surprise Audit']],
            'B' => ['Temuan Audit Eksternal', []],
            'C' => ['Laporan Wajib Divisi Audit Internal', []],
            'D' => ['Catatan Penilaian Pihak Eksternal', ['ISO 90001', 'KAP']],
            'E' => ['Memorandum Divisi Audit Internal', []],
            'F' => ['Risalah Rapat Divisi Audit Internal', []],
            'G' => ['Rencana Bisnis Bank Divisi Audit Internal', []],
        ];
        $jenisA = [];
        $urutan = 0;
        foreach ($kategori as $kode => [$nama, $jenis]) {
            $k = KategoriDokumen::create(['kode' => $kode, 'nama' => $nama, 'urutan' => ++$urutan]);
            foreach ($jenis as $i => $j) {
                $rec = $k->jenisDokumens()->create(['nama' => $j]);
                if ($kode === 'A') {
                    $jenisA[$i] = $rec;
                }
            }
        }

        $kategoriA = KategoriDokumen::where('kode', 'A')->first();
        foreach (['LHA-01' => 0, 'LHA-02' => 3, 'LHA-03' => 1, 'LHA-04' => 2] as $no => $idxJenis) {
            $l = $laporan[$no];
            Dokumen::create([
                'kategori_dokumen_id' => $kategoriA->id,
                'jenis_dokumen_id' => $jenisA[$idxJenis]->id,
                'laporan_audit_id' => $l->id,
                'unit_kerja_id' => $l->unit_kerja_id,
                'nomor' => $no,
                'judul' => $l->aktivitas,
                'tema' => $l->temuans()->value('tema'),
                'tanggal_terbit' => $l->tanggal_terbit,
            ]);
        }
    }
}
