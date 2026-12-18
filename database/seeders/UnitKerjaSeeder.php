<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\LaporanAudit;
use App\Models\Rekomendasi;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Master kantor Bank Sumut (database/seeders/data/kantor.txt).
 *
 * Kantor lama yang namanya cocok dengan data baru diperbarui di tempat, sehingga rating, laporan, rekomendasi,
 * dan dokumennya tetap tersambung. Kantor lama yang tidak ada di data baru dihapus beserta data terkaitnya.
 * Aman dijalankan berulang.
 */
class UnitKerjaSeeder extends Seeder
{
    /** Nama lama => nama kantor di data baru (kosong: semua cocok lewat kode/nama). */
    private const ALIAS = [];

    private static ?array $indeks = null;

    public function run(): void
    {
        $baru = self::baca();
        $lama = UnitKerja::all();
        $terpakai = [];
        $dihapus = [];

        DB::transaction(function () use ($baru, $lama, &$terpakai, &$dihapus) {
            // Cocokkan kantor lama ke data baru: kode lebih dulu, lalu nama.
            $perKode = $baru->keyBy('kode_kantor');
            $perKunci = $baru->keyBy(fn ($r) => self::kunci($r['nama']));
            $perInti = self::indeksInti($baru, fn ($r) => $r['nama']);
            $perNama = $baru->keyBy(fn ($r) => mb_strtolower($r['nama']));

            // Nama sementara agar tidak bentrok dengan kolom nama yang unik selama pertukaran.
            $asal = $lama->pluck('nama', 'id');
            foreach ($lama as $u) {
                $u->update(['nama' => '~'.$u->id]);
            }

            foreach ($lama as $u) {
                $nama = $asal[$u->id];
                $cocok = ($u->kode_kantor ? $perKode->get($u->kode_kantor) : null)
                    ?? $perNama->get(mb_strtolower(self::rapikan($nama)))
                    ?? (isset(self::ALIAS[$nama]) ? $perNama->get(mb_strtolower(self::ALIAS[$nama])) : null)
                    ?? self::temukan($nama, $perKunci, $perInti);

                if (! $cocok) {
                    $dihapus[] = $nama;
                    $this->hapus($u);

                    continue;
                }
                if (isset($terpakai[$cocok['kode_kantor']])) {
                    // Dua kantor lama menjadi satu kantor baru: data terkait digabung ke yang pertama.
                    $this->gabung($u, $terpakai[$cocok['kode_kantor']]);

                    continue;
                }
                $terpakai[$cocok['kode_kantor']] = $u;
            }

            // Kantor yang cocok diperbarui di tempat; sisanya dibuat baru.
            foreach ($baru as $r) {
                if (isset($terpakai[$r['kode_kantor']])) {
                    $terpakai[$r['kode_kantor']]->update($r);
                } else {
                    $terpakai[$r['kode_kantor']] = UnitKerja::create($r);
                }
            }

            // Kantor cabang induk (untuk KCP dan sejenisnya); divisi tidak punya induk cabang.
            foreach ($baru as $r) {
                $induk = $terpakai[$r['induk_cabang']] ?? null;
                $terpakai[$r['kode_kantor']]->update([
                    'induk_id' => $r['jenis'] !== 'Divisi' && $induk && $induk->id !== $terpakai[$r['kode_kantor']]->id ? $induk->id : null,
                ]);
            }
        });

        self::$indeks = null;
        $this->command?->info('Kantor: '.count($terpakai).' tersimpan, '.count($dihapus).' kantor lama dihapus.');
        if ($dihapus) {
            $this->command?->line('Dihapus (tidak ada di data baru): '.implode(', ', $dihapus));
        }
    }

    /** Cari kantor baru dari nama lama (dipakai seeder lain yang masih memakai nama lama). */
    public static function cari(string $namaLama): ?UnitKerja
    {
        $semua = UnitKerja::all();
        self::$indeks ??= [
            $semua->mapWithKeys(fn ($u) => [self::kunci($u->nama) => $u]),
            self::indeksInti($semua, fn ($u) => $u->nama),
        ];
        $alias = self::ALIAS[$namaLama] ?? null;

        return ($alias ? self::temukan($alias, ...self::$indeks) : null) ?? self::temukan($namaLama, ...self::$indeks);
    }

    /** Baris data: kode, nama, jenis aplikasi, dan atribut kantor. */
    public static function baca(): Collection
    {
        return collect(file(__DIR__.'/data/kantor.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
            ->map(function ($baris) {
                [$kode, $nama, $jenis, $kelas, $cabang, $cabkor, $alamat] = array_pad(explode('|', $baris), 7, '');
                $nama = self::rapikan($nama);

                return [
                    'kode_kantor' => trim($kode),
                    'nama' => $nama,
                    'jenis' => self::jenisAplikasi((int) $jenis, $nama),
                    'id_jenis_kantor' => (int) $jenis,
                    'id_kelas_kantor' => (int) $kelas,
                    'induk_cabang' => trim($cabang) ?: null,
                    'induk_cabkor' => trim($cabkor) ?: null,
                    'alamat_kantor' => trim($alamat) ?: null,
                ];
            });
    }

    /** id_jenis_kantor: 1 pusat/divisi, 2 cabang koordinator, 3 cabang, 4 capem, 6 kantor kas/MPP, 7 pemeriksaan khusus. */
    private static function jenisAplikasi(int $idJenis, string $nama): string
    {
        return match (true) {
            $idJenis === 4 && stripos($nama, 'UPT') !== false => 'UPT',
            $idJenis === 4 => 'Kantor Cabang Pembantu',
            $idJenis === 2, $idJenis === 3 => 'Kantor Cabang',
            $idJenis === 6 => 'Kantor Kas',
            $idJenis === 7 => 'Unit Kerja Khusus',
            default => 'Divisi',
        };
    }

    public static function rapikan(string $nama): string
    {
        return trim(preg_replace('/\s+/', ' ', $nama));
    }

    /** Beda penulisan nama lama dan baru yang tidak bisa ditebak dari pola umum (kunci inti => kunci inti baru). */
    private const EJAAN = [
        'pasartapiv' => 'pasartavip', 'seisikambing' => 'seikambing', 'pulautello' => 'telo',
        'malpelayananpublikhumbahas' => 'malpelayananpublikkabupatenhumbanghasundutan',
        'mandalabypass' => 'mandala', 'kantorbupatimadina' => 'bupatimadina', 'dipendakotamedan' => 'dispendamedan',
        'seilanggei' => 'seilangge', 'pasarglugur' => 'glugur',
    ];

    /** Kunci lengkap: jenis (cabang/capem/kas/lain), syariah atau bukan, dan nama inti; tahan beda penulisan. */
    public static function kunci(string $nama): string
    {
        return self::pecah($nama)[0].'|'.self::inti($nama);
    }

    /** Kunci tanpa jenis: dipakai bila nama lama berbeda jenis dengan data baru (mis. KCP menjadi Kantor Kas). */
    public static function inti(string $nama): string
    {
        return self::pecah($nama)[1];
    }

    /** @return array{0: string, 1: string} [jenis, "syariah|nama inti"] */
    private static function pecah(string $nama): array
    {
        $n = mb_strtolower(self::rapikan($nama));
        $n = strtr($n, ['koordinator' => 'kordinator', 'sidempuan' => 'sidimpuan', 'simp.' => 'simpang', 'h.m.' => 'hm', 'djamin' => 'jamin']);
        $n = preg_replace('/\b(upt pemko medan wilayah|upt pemko wilayah|upt wilayah)\b/', 'upt wilayah', $n);

        $tipe = 'x';
        foreach (['p' => '/^(kantor cabang pembantu|cabang pembantu|kcp|capem|upt)\b\s*/', 'k' => '/^(kantor kas|kk)\b\s*/', 'c' => '/^(kantor cabang|cabang|kc)\b\s*/'] as $t => $pola) {
            if (preg_match($pola, $n, $m)) {
                $tipe = $t;
                // "UPT ..." tanpa awalan tetap bagian dari nama (upt wilayah i).
                $n = $m[1] === 'upt' ? $n : preg_replace($pola, '', $n);
                break;
            }
        }
        $n = preg_replace('/^kantor\s+/', '', $n);
        $syariah = str_contains($n, 'syariah') ? 's' : 'n';
        $inti = preg_replace('/[\s.\-]+/', '', str_replace('syariah', '', $n));

        return [$tipe, $syariah.'|'.(self::EJAAN[$inti] ?? $inti)];
    }

    /**
     * Cari baris data yang cocok dengan nama lama: kunci lengkap dulu, lalu nama inti saja bila tidak ambigu.
     *
     * @param  Collection  $perKunci  kunci lengkap => item
     * @param  Collection  $perInti  nama inti => item (hanya yang unik)
     */
    private static function temukan(string $nama, Collection $perKunci, Collection $perInti): mixed
    {
        return $perKunci->get(self::kunci($nama)) ?? $perInti->get(self::inti($nama));
    }

    /** Indeks nama inti yang hanya dimiliki satu item. */
    private static function indeksInti(Collection $items, callable $nama): Collection
    {
        return $items->groupBy(fn ($i) => self::inti($nama($i)))->filter(fn ($g) => $g->count() === 1)->map->first();
    }

    private function hapus(UnitKerja $u): void
    {
        // Rekomendasi dan laporan menahan penghapusan unit; temuan ikut terhapus bersama laporan.
        Rekomendasi::where('unit_kerja_id', $u->id)->delete();
        LaporanAudit::where('unit_kerja_id', $u->id)->delete();
        Dokumen::where('unit_kerja_id', $u->id)->delete();
        $u->delete();
    }

    private function gabung(UnitKerja $dari, UnitKerja $ke): void
    {
        Rekomendasi::where('unit_kerja_id', $dari->id)->update(['unit_kerja_id' => $ke->id]);
        LaporanAudit::where('unit_kerja_id', $dari->id)->update(['unit_kerja_id' => $ke->id]);
        Dokumen::where('unit_kerja_id', $dari->id)->update(['unit_kerja_id' => $ke->id]);
        $dari->delete();
    }
}
