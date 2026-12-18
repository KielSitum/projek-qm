<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\HariLibur;
use App\Models\KategoriDokumen;
use App\Models\LaporanAudit;
use App\Models\PenilaianAuditor;
use Illuminate\Database\Seeder;

/**
 * Data acuan (hari libur, kategori dokumen). Data contoh lama (Auditor A/B, LHA-01..04, T-001..004, R-01..04)
 * tidak dibuat lagi dan dihapus bila masih ada; auditor dan kantor memakai auditor.txt dan kantor.txt.
 */
class AuditSeeder extends Seeder
{
    public function run(): void
    {
        $this->hapusDataContoh();

        foreach ([['2026-08-17', 'Hari Kemerdekaan RI'], ['2026-08-25', 'Libur nasional']] as [$tgl, $ket]) {
            HariLibur::updateOrCreate(['tanggal' => $tgl], ['keterangan' => $ket]);
        }

        // Library laporan.
        $kategori = [
            'A' => ['Laporan Hasil Audit', ['Laporan Hasil Audit Berkala', 'Laporan Hasil Audit Rutin', 'Laporan Surveillance Audit', 'Laporan Audit Tematik', 'Laporan Surprise Audit']],
            'B' => ['Temuan Audit Eksternal', []],
            'C' => ['Laporan Wajib Divisi Audit Internal', []],
            'D' => ['Catatan Penilaian Pihak Eksternal Penilaian Kantor', []],
            'D2' => ['Catatan Penilaian Pihak Eksternal ISO SMM:9001 Manajemen Mutu', []],
            'E' => ['Memorandum Divisi Audit Internal', []],
            'F' => ['Risalah Rapat Divisi Audit Internal', []],
            'G' => ['Rencana Bisnis Bank Divisi Audit Internal', []],
        ];
        $urutan = 0;
        foreach ($kategori as $kode => [$nama, $jenis]) {
            $k = KategoriDokumen::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'urutan' => ++$urutan]);
            $k->update(['nama' => $nama, 'urutan' => $urutan]);
            foreach ($jenis as $j) {
                $k->jenisDokumens()->firstOrCreate(['nama' => $j]);
            }
        }
    }

    /** Hapus data simulasi lama (laporan, temuan, rekomendasi, dokumen, penilaian) dari database yang sudah terisi. */
    private function hapusDataContoh(): void
    {
        $id = LaporanAudit::whereIn('nomor_lha', ['LHA-01', 'LHA-02', 'LHA-03', 'LHA-04'])->pluck('id');
        Dokumen::whereIn('laporan_audit_id', $id)->delete();
        // Temuan dan rekomendasi ikut terhapus (cascade) bersama laporannya.
        LaporanAudit::whereIn('id', $id)->delete();
        LaporanAudit::whereNull('nomor_lha')->where('aktivitas', 'Pembukaan rekening')->where('status', 'Dalam proses')->delete();

        PenilaianAuditor::whereDate('periode_mulai', '2026-07-01')->whereDate('periode_selesai', '2026-09-30')
            ->where('pengembangan', 'like', 'Reviu berikutnya memprioritaskan kejelasan bukti%')->delete();
    }
}
