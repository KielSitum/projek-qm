<?php

namespace App\Services\EAudit;

use App\Models\Auditor;

/**
 * Sumber tiga parameter otomatis penilaian auditor: pelaksanaan audit,
 * pelaporan tepat waktu, dan tindak lanjut terverifikasi.
 *
 * Saat ini diisi dari tabel lokal (LokalEAudit). Untuk mengambil dari web E-Audit,
 * buat kelas baru yang mengimplementasikan interface ini lalu ganti binding-nya
 * di AppServiceProvider — controller, view, dan perhitungan skor tidak perlu diubah.
 */
interface SumberDataEAudit
{
    /** Label sumber yang ditampilkan pada kolom "Sumber". */
    public function label(): string;

    /**
     * Skor dalam skala 0-100 beserta teks dasar perhitungannya.
     *
     * @param  Auditor|null  $auditor  null = portofolio seluruh auditor
     * @return array{pelaksanaan: array{skor: float, dasar: string}, pelaporan: array{skor: float, dasar: string}, tindak_lanjut: array{skor: float, dasar: string}}
     */
    public function parameter(?Auditor $auditor): array;
}
