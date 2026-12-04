<?php

// Saran nama pada form "Tambah kantor". Sumber: banksumut.co.id/jaringan-kantor-atm.
// Hanya saran isian; tidak masuk tabel unit_kerjas sampai disimpan lewat form.
$kc = [
    'Koordinator Medan', 'Koordinator Pematang Siantar', 'Koordinator Padang Sidimpuan', 'Rantau Prapat', 'Balige',
    'Kabanjahe', 'Kisaran', 'Gunung Sitoli', 'Sidikalang', 'Sibolga', 'Tebing Tinggi', 'Binjai', 'Tarutung',
    'Tanjung Balai', 'Panyabungan', 'Lubuk Pakam', 'Stabat', 'Medan Iskandar Muda', 'Medan Sukaramai', 'Teluk Dalam',
    'Dolok Sanggul', 'Pangururan', 'Sei Rampah', 'Tembung', 'Kampung Lalang', 'Ngumban Surbakti', 'Gunung Tua',
    'Melawai', 'Pematang Raya', 'Sibuhuan', 'Lima Puluh', 'Aek Kanopan', 'Kota Pinang', 'Pandan', 'Sipirok', 'Batam',
    'Pekanbaru',
];
$kcSyariah = ['Medan', 'Padang Sidimpuan', 'Tebing Tinggi', 'Sibolga', 'Pematang Siantar', 'Medan Ring Road'];

$kcp = [
    'Pulo Brayan', 'Petisah', 'Belawan', 'Sutomo', 'Sisingamangaraja', 'RSU Pirngadi', 'Kantor Gubsu', 'Pasar Martubung',
    'Aek Nabara', 'Negeri Lama', 'Sigambal', 'Sangnawaluh', 'Serbelawan', 'Tanah Jawa', 'Pasar Dwikora Parluasan',
    'Sinaksak', 'Sadabuan', 'Pasar Sangkumpal Bonang', 'Pijor Koling', 'Porsea', 'Berastagi', 'Tiga Binanga',
    'Pasar Kabanjahe', 'Merek', 'Lau Baleng', 'Bandar Pasir Mandoge', 'Air Joman', 'Cokroaminoto', 'Ujung Padang',
    'Lotu', 'Lahomi', 'Gido', 'Salak', 'Tigalingga', 'Sumbul', 'Dolok Masihul', 'Kuala', 'Diski', 'Linchun',
    'Pasar Tapiv', 'Siborong-borong', 'Tarutung', 'Tanjung Balai', 'Pulau Rakyat', 'Simpang Empat', 'Kotanopan', 'Natal',
    'Pasar Panyabungan', 'Simpang Gambir', 'Perbaungan', 'Tanjung Morawa', 'Galang', 'Beringin', 'Pangkalan Brandan',
    'Tanjung Pura', 'Pangkalan Susu', 'USU', 'Marelan', 'Setia Budi', 'Kampung Baru', 'Delitua', 'Aksara', 'Asia',
    'Marendal', 'Krakatau', 'Pasar Halat', 'Menteng', 'Nainggolan', 'Sipispis', 'Bengkel', 'Pulau Tello', 'Batang Kuis',
    'Percut', 'Sei Sikambing', 'Pasar Helvetia', 'Sunggal', 'Kelambir Lima', 'Pancur Batu', 'Melati', 'Simalingkar',
    'Tanjung Anom', 'Saribudolok', 'Sudirman Raya', 'Sidamanik', 'Perdagangan', 'Parapat', 'Sosa', 'Indra Pura',
    'Tanjung Tiram', 'Kebun Kopi', 'Kampung Pajak', 'Cikampak', 'Langgapayung', 'Barus', 'Batangtoru', 'Lahewa',
    'Pangaribuan', 'Sinunukan', 'Batang Serangan', 'Pakkat', 'Johor', 'Manduamas', 'S. Parman', 'Dipenda Kota Medan',
    'Mabar', 'Kantor Bapenda Deli Serdang', 'Bangun Purba', 'Pantai Labu', 'Kantor Bupati Madina', 'Djamin Ginting',
    'Cemara', 'Kampung Durian', 'Tomok', 'Onan Baru', 'Kapten Muslim', 'Tiga Panah', 'Sayur Matinggi', 'Namo Rambe',
    'Simpang Kongsi', 'Air Batu', 'Ajamu', 'Pasar Glugur', 'Pagurawan', 'Sei Langgei', 'Tandem', 'Kuala Begumit',
    'Binanga', 'Lahusa', 'Parsoburan', 'Sarulla', 'Lolowau', 'Tanjung Medan', 'Talun Kenas', 'Laguboti', 'Kolang',
    'Pinang Sori', 'Hutaraja Tinggi', 'Sibolangit', 'Pasar Sidikalang', 'Kwala Bekala', 'Mandala',
    'Tigarunggu', 'Parongil', 'Saipar Dolok Hole', 'Kualuh Leidong', 'Bahorok',
    // Tambahan dari data rating PKAT.
    'UPT Wilayah I', 'UPT Wilayah II', 'UPT Wilayah IV', 'UPT Wilayah V', 'UPT Wilayah VI', 'UPT Wilayah VII',
    'Letda Sujono', 'Pasar Diponegoro', 'Mal Pelayanan Publik Kota Medan', 'Mal Pelayanan Publik Tebing Tinggi',
    'Mal Pelayanan Kab Asahan', 'Mal Pelayanan Publik Pematang Siantar', 'Mal Pelayanan Publik Humbahas',
    'MPP Kabupaten Labuhan Batu Utara', 'MPP Kabupaten Simalungun',
];
$kcpSyariah = [
    'Karya', 'HM Joni', 'Kota Baru Marelan', 'H.M. Yamin', 'Marelan Raya', 'Panyabungan', 'Lubuk Pakam', 'Kisaran',
    'Kampung Pon', 'Perdagangan', 'Rantau Prapat', 'Stabat', 'Binjai', 'Hamparan Perak', 'Multatuli', 'Simpang Kayu Besar',
];

return [
    'kantor_cabang' => array_merge(
        array_map(fn ($n) => 'KC '.$n, $kc),
        array_map(fn ($n) => 'KC Syariah '.$n, $kcSyariah),
    ),
    'upt' => array_map(fn ($n) => 'UPT Pemko Medan Wilayah '.$n, ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII']),
    'payment_point' => array_merge(
        ['PP Pemerintah Kabupaten Serdang Bedagai', 'PP Dispenda Kab. Deli Serdang', 'PP Kantor Bupati Tapanuli Selatan'],
        array_map(fn ($n) => 'PP UPT Pemko Wilayah '.$n, ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII']),
    ),
    'kantor_kas' => ['KK Simpang Bah Jambi'],
    'kantor_cabang_pembantu' => array_merge(
        array_map(fn ($n) => 'KCP '.$n, $kcp),
        array_map(fn ($n) => 'KCP Syariah '.$n, $kcpSyariah),
    ),
];
