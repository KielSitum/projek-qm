<?php

namespace Database\Seeders;

use App\Models\Auditor;
use App\Models\LaporanAudit;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Daftar auditor = auditor2.txt (NPP, nama, jabatan, penempatan) yang dicocokkan (VLOOKUP) ke auditor.txt
 * (username, email, nama depan, nama belakang, id_kantor) lewat nama dan 4 digit awal NPP (= angka username).
 * Kolom: kode (username), nama, email, jabatan, serta cabang/id_kantor dari tabel unit_kerjas (dicari lewat penempatan,
 * cadangan: id_kantor di auditor.txt).
 * Hanya auditor di auditor2.txt yang disimpan; auditor lain dihapus dan laporannya dilepas dari auditor.
 * Jalankan UnitKerjaSeeder lebih dulu agar kolom cabang terisi. Aman dijalankan berulang.
 */
class AuditorSeeder extends Seeder
{
    /** Penempatan di auditor2.txt yang namanya berbeda di kantor.txt => kode kantor. */
    private const PENEMPATAN = ['Divisi Audit Internal' => '001u'];

    public function run(): void
    {
        $baru = self::baca();
        $unit = UnitKerja::whereNotNull('kode_kantor')->get();
        $perKode = $unit->keyBy('kode_kantor');
        $perNama = $unit->keyBy(fn ($u) => mb_strtolower($u->nama));
        $sekarang = now();

        $baru = $baru->map(function ($a) use ($perKode, $perNama) {
            $u = $perKode[self::PENEMPATAN[$a['penempatan']] ?? ''] ?? $perNama[mb_strtolower((string) $a['penempatan'])]
                ?? UnitKerjaSeeder::cari((string) $a['penempatan']) ?? $perKode[$a['id_kantor']] ?? null;
            unset($a['penempatan']);

            return array_merge($a, ['id_kantor' => $u?->kode_kantor, 'cabang' => $u?->nama]);
        });

        DB::transaction(function () use ($baru, $sekarang) {
            foreach ($baru->chunk(500) as $potong) {
                Auditor::upsert(
                    $potong->map(fn ($a) => $a + [
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ])->all(),
                    ['kode'],
                    ['nama', 'email', 'jabatan', 'cabang', 'id_kantor', 'updated_at'],
                );
            }

            // Hapus auditor yang tidak ada di file (penilaian dan pelatihan ikut terhapus lewat cascade).
            foreach (Auditor::whereNotIn('kode', $baru->pluck('kode'))->get() as $lama) {
                LaporanAudit::where('auditor_id', $lama->id)->update(['auditor_id' => null]);
                $lama->delete();
            }
        });

        $this->command?->info('Auditor: '.Auditor::count().' tersimpan.');
    }

    private static function norm(string $nama): string
    {
        return strtolower(preg_replace('/[^a-z]/i', '', $nama));
    }

    /** @return Collection<int, array<string, ?string>> auditor2.txt yang sudah dicocokkan ke auditor.txt */
    public static function baca(): Collection
    {
        // auditor.txt: indeks per nama dan per angka username, mis. u3564 => 3564 (baris pertama menang).
        $perNama = [];
        $perAngka = [];
        foreach (array_slice(file(__DIR__.'/data/auditor.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), 1) as $baris) {
            [$user, $email, $depan, $belakang, $kantor] = array_pad(explode("	", $baris), 5, '');
            $user = trim($user);
            $nama = trim(preg_replace('/\s+/', ' ', $depan.' '.(trim($belakang) === 'NULL' ? '' : $belakang)));
            $kantor = trim($kantor);
            $email = trim($email);
            $x = [
                'kode' => $user,
                'email' => in_array($email, ['', 'NULL', '-'], true) ? null : mb_substr($email, 0, 150),
                'id_kantor' => in_array($kantor, ['', 'NULL'], true) ? null : $kantor,
            ];
            $perNama[self::norm($nama)][$user] ??= $x;
            $perAngka[substr($user, 1)] ??= $x;
        }

        $hasil = collect();
        foreach (array_slice(file(__DIR__.'/data/auditor2.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), 1) as $baris) {
            // Beberapa baris punya tanda kutip nyasar setelah NPP.
            $baris = str_replace("	\"	", "	", $baris);
            [, $npp, $nama, , $jabatan, , $tempat] = array_map(
                fn ($v) => trim($v, "\" 
") ?: null,
                array_pad(explode("	", $baris), 8, ''),
            );
            if (! $npp || ! $nama) {
                continue;
            }

            // Cocokkan nama dengan angka username yang sama dengan NPP; bila nama berbeda ejaan, pakai angka NPP saja.
            $angka = substr($npp, 0, 4);
            $cocok = collect($perNama[self::norm($nama)] ?? [])->first(fn ($x) => substr($x['kode'], 1) === $angka)
                ?? $perAngka[$angka] ?? null;
            if (! $cocok) {
                continue;
            }

            $hasil->push([
                'kode' => $cocok['kode'],
                'nama' => mb_substr($nama, 0, 100),
                'email' => $cocok['email'],
                'jabatan' => mb_substr($jabatan ?? 'Auditor', 0, 100),
                'penempatan' => $tempat,
                'id_kantor' => $cocok['id_kantor'],
            ]);
        }

        return $hasil;
    }
}
