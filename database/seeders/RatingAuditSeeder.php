<?php

namespace Database\Seeders;

use App\Models\RatingAudit;
use Illuminate\Database\Seeder;

/**
 * Rating audit tahun 2026 per kantor. Kantor tanpa rating tidak dimasukkan (tampil "Menunggu E-Audit").
 * Aman dijalankan berulang (updateOrCreate).
 */
class RatingAuditSeeder extends Seeder
{
    private const TAHUN = 2026;

    /** nama unit => rating audit */
    private const RATING = [
        'KC Koordinator Medan' => 'Need Improvement',
        'KCP RSU Pirngadi' => 'Need Improvement',
        'KCP Kantor Gubsu' => 'Need Improvement',
        'KCP Pulo Brayan' => 'Need Improvement',
        'KCP Petisah' => 'Need Improvement',
        'KCP Pasar Martubung' => 'Need Improvement',
        'KCP UPT Wilayah IV' => 'Strong',
        'KCP UPT Wilayah VI' => 'Strong',
        'KC Medan Sukaramai' => 'Need Improvement',
        'KCP Kampung Baru' => 'Need Improvement',
        'KCP Aksara' => 'Need Improvement',
        'KCP Marendal' => 'Need Improvement',
        'KCP Kampung Durian' => 'Need Improvement',
        'KC Tembung' => 'Satisfactory',
        'KCP Beringin' => 'Satisfactory',
        'KCP Kantor Bapenda Deli Serdang' => 'Strong',
        'KC Kabanjahe' => 'Need Improvement',
        'KCP Berastagi' => 'Need Improvement',
        'KCP Pasar Kabanjahe' => 'Satisfactory',
        'KCP Sibolangit' => 'Satisfactory',
        'KC Melawai' => 'Need Improvement',
        'KCP Syariah Hamparan Perak' => 'Need Improvement',
        'KCP Syariah Stabat' => 'Need Significant Improvement',
        'KCP Syariah Simpang Kayu Besar' => 'Need Significant Improvement',
        'KCP Pancur Batu' => 'Satisfactory',
        'KCP Simalingkar' => 'Satisfactory',
        'KCP Johor' => 'Satisfactory',
        'KCP Syariah Kota Baru Marelan' => 'Satisfactory',
        'KCP Syariah H.M. Yamin' => 'Strong',
        'KC Kampung Lalang' => 'Satisfactory',
        'KCP Sei Sikambing' => 'Satisfactory',
        'KCP Kuala' => 'Satisfactory',
        'KCP Diski' => 'Need Improvement',
        'KCP Linchun' => 'Need Improvement',
        'KCP Pasar Tapiv' => 'Need Improvement',
        'KCP Pangkalan Brandan' => 'Need Improvement',
        'KCP Tanjung Pura' => 'Need Improvement',
        'KCP Batang Serangan' => 'Need Improvement',
        'KCP Bahorok' => 'Need Improvement',
        'KC Medan Iskandar Muda' => 'Unsatisfactory',
        'KCP Kwala Bekala' => 'Strong',
        'KCP Djamin Ginting' => 'Strong',
        'KCP Mal Pelayanan Publik Kota Medan' => 'Strong',
        'KC Batam' => 'Satisfactory',
        'KCP Dolok Masihul' => 'Need Improvement',
        'KCP Mal Pelayanan Publik Tebing Tinggi' => 'Strong',
        'KC Sibolga' => 'Need Improvement',
        'KCP Barus' => 'Need Improvement',
        'KCP Manduamas' => 'Satisfactory',
        'KCP Kolang' => 'Satisfactory',
        'KC Gunung Sitoli' => 'Need Improvement',
        'KCP Lahomi' => 'Satisfactory',
        'KCP Lahewa' => 'Satisfactory',
        'KC Teluk Dalam' => 'Need Significant Improvement',
        'KCP Pulau Tello' => 'Strong',
        'KC Kisaran' => 'Need Improvement',
        'KCP Bandar Pasir Mandoge' => 'Need Improvement',
        'KCP Pasar Diponegoro' => 'Satisfactory',
        'KCP Ujung Padang' => 'Need Improvement',
        'KC Lima Puluh' => 'Need Improvement',
        'KCP Indra Pura' => 'Need Improvement',
        'KCP Tanjung Tiram' => 'Need Improvement',
        'KCP Pulau Rakyat' => 'Need Improvement',
        'KCP Simpang Empat' => 'Need Improvement',
        'KC Aek Kanopan' => 'Need Improvement',
        'KCP Kampung Pajak' => 'Need Improvement',
        'KCP MPP Kabupaten Labuhan Batu Utara' => 'Satisfactory',
        'KC Rantau Prapat' => 'Need Improvement',
        'KCP Aek Nabara' => 'Need Improvement',
        'KCP Negeri Lama' => 'Need Improvement',
        'KCP Langgapayung' => 'Need Improvement',
        'KCP Tanjung Medan' => 'Need Improvement',
        'KC Koordinator Pematang Siantar' => 'Need Significant Improvement',
        'KCP Sangnawaluh' => 'Need Improvement',
        'KCP Serbelawan' => 'Need Improvement',
        'KCP Sinaksak' => 'Need Improvement',
        'KCP Mal Pelayanan Publik Pematang Siantar' => 'Need Improvement',
        'KCP Syariah Perdagangan' => 'Need Improvement',
        'KCP Syariah Rantau Prapat' => 'Need Significant Improvement',
        'KC Pematang Raya' => 'Need Significant Improvement',
        'KCP Perdagangan' => 'Need Improvement',
        'KCP Saribudolok' => 'Need Improvement',
        'KCP Sudirman Raya' => 'Need Improvement',
        'KC Syariah Tebing Tinggi' => 'Need Significant Improvement',
        'KCP Syariah Kisaran' => 'Need Improvement',
        'KC Pekanbaru' => 'Satisfactory',
        'KC Koordinator Padang Sidimpuan' => 'Satisfactory',
        'KCP Sadabuan' => 'Satisfactory',
        'KCP Pasar Sangkumpal Bonang' => 'Satisfactory',
        'KCP Pijor Koling' => 'Strong',
        'KCP Syariah Panyabungan' => 'Need Improvement',
        'KC Panyabungan' => 'Need Improvement',
        'KCP Natal' => 'Need Significant Improvement',
        'KCP Sinunukan' => 'Need Improvement',
        'KC Sipirok' => 'Satisfactory',
        'KCP Batangtoru' => 'Satisfactory',
        'KC Gunung Tua' => 'Satisfactory',
        'KC Sibuhuan' => 'Need Improvement',
        'KCP Sosa' => 'Need Improvement',
        'KCP Hutaraja Tinggi' => 'Need Improvement',
        'KC Balige' => 'Need Significant Improvement',
        'KCP Laguboti' => 'Need Improvement',
        'KC Tarutung' => 'Satisfactory',
        'KCP Tarutung' => 'Satisfactory',
        'KC Dolok Sanggul' => 'Satisfactory',
        'KCP Mal Pelayanan Publik Humbahas' => 'Strong',
        'KC Pangururan' => 'Satisfactory',
        'KC Sidikalang' => 'Need Improvement',
        'KCP Sumbul' => 'Need Improvement',
        'KCP Pasar Sidikalang' => 'Need Improvement',
    ];

    public function run(): void
    {
        foreach (self::RATING as $nama => $rating) {
            if (! $unit = UnitKerjaSeeder::cari($nama)) {
                continue;
            }
            RatingAudit::updateOrCreate(['unit_kerja_id' => $unit->id, 'tahun' => self::TAHUN], ['rating' => $rating]);
        }
    }
}
