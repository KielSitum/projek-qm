<?php

return [
    // Periode pelaporan yang ditampilkan di portal.
    'label_periode' => env('AUDIT_LABEL_PERIODE', 'Triwulan III 2026'),
    'periode_mulai' => env('AUDIT_PERIODE_MULAI', '2026-07-01'),
    'periode_selesai' => env('AUDIT_PERIODE_SELESAI', '2026-09-30'), // tanggal posisi (cut-off)
    'tahun_pkat' => (int) env('AUDIT_TAHUN_PKAT', 2026),

    // SLA pelaporan: maksimal hari kerja sejak pra-exit meeting hingga LHA disampaikan ke Dewan Komisaris.
    'sla_hari_kerja' => 21,

    // Bobot penilaian kompetensi auditor (total 100).
    'bobot' => [
        'pelaksanaan' => 20,
        'pelaporan' => 35,
        'tindak_lanjut' => 35,
        'pengaduan' => 10,
    ],

    // Pilihan jabatan pada form tambah auditor (jabatan yang sudah ada di data ikut ditampilkan).
    'jabatan' => ['Pemimpin Auditor Wilayah', 'Auditor Wilayah'],

    'jenis_audit' => ['Audit Berkala', 'Audit Rutin', 'Surveillance Audit', 'Audit Tematik', 'Surprise Audit', 'Exit Meeting'],

    'jenis_unit' => ['Kantor Cabang', 'Kantor Cabang Pembantu', 'UPT', 'Payment Point', 'Kantor Kas', 'Divisi', 'Unit Kerja Khusus'],

    // Rating unit kantor, dari terbaik ke terburuk.
    'rating_unit' => ['Strong', 'Satisfactory', 'Need Improvement', 'Need Significant Improvement', 'Unsatisfactory'],

    'status_rekomendasi' => ['Dalam proses', 'Terpenuhi sebagian', 'Selesai terverifikasi'],

    // Pilihan "Tampilan" pada portal. :kode dan :unit diisi dari rekomendasi risiko tinggi yang tertunda.
    'tampilan' => [
        'pemimpin' => [
            'label' => 'Pemimpin Divisi',
            'posisi' => 'Prioritas Pemimpin Divisi',
            'aksi' => 'Tinjau rekomendasi :kode bersama reviewer QA. Tetapkan jadwal verifikasi bukti dari :unit.',
        ],
        'bod' => [
            'label' => 'Direksi (BOD)',
            'posisi' => 'Keputusan Direksi',
            'aksi' => 'Minta Pemimpin :unit menetapkan target penerapan reviu supervisor untuk :kode.',
        ],
        'boc' => [
            'label' => 'Dewan Komisaris (BOC)',
            'posisi' => 'Fokus pengawasan Dewan Komisaris',
            'aksi' => 'Pantau komitmen Direksi atas :kode dan hasil uji efektivitas perbaikan di :unit.',
        ],
    ],
];
