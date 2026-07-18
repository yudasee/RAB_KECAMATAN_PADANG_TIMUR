<?php

/**
 * Seeder data awal SI Monet RAB (PHP Native)
 * Jalankan: php database/seed.php
 */

require_once __DIR__ . '/../includes/bootstrap.php';

echo "Seeding database...\n";

$pegawaiPassword = password_hash('password123', PASSWORD_BCRYPT);
$pimpinanPassword = password_hash('password123', PASSWORD_BCRYPT);

db()->prepare('INSERT INTO users (name, username, email, password, role, is_active)
    VALUES (?, ?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), password=VALUES(password), role=VALUES(role), is_active=1')
    ->execute(['Pegawai Camat', 'pegawai', 'pegawai@padangtimur.go.id', $pegawaiPassword, 'pegawai']);

db()->prepare('INSERT INTO users (name, username, email, password, role, is_active)
    VALUES (?, ?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), password=VALUES(password), role=VALUES(role), is_active=1')
    ->execute(['Camat Padang Timur', 'pimpinan', 'pimpinan@padangtimur.go.id', $pimpinanPassword, 'pimpinan']);

$pegawaiId = (int) db()->query("SELECT id FROM users WHERE username='pegawai'")->fetchColumn();

$samples = [
    [
        'kode_belanja' => '5.1.02.01.01.0001',
        'program' => 'Program Penunjang Urusan Pemerintahan Daerah',
        'kegiatan' => 'Administrasi Umum Perangkat Daerah',
        'sub_kegiatan' => 'Penyediaan Peralatan dan Perlengkapan Kantor',
        'uraian_belanja' => 'Belanja ATK Kantor Camat',
        'target_volume' => 12,
        'satuan' => 'Paket',
        'harga_satuan' => 2500000,
        'pagu_anggaran' => 30000000,
        'realisasi_volume' => 11,
        'realisasi_anggaran' => 27500000,
    ],
    [
        'kode_belanja' => '5.1.02.01.01.0002',
        'program' => 'Program Penunjang Urusan Pemerintahan Daerah',
        'kegiatan' => 'Administrasi Umum Perangkat Daerah',
        'sub_kegiatan' => 'Penyediaan Bahan Logistik Kantor',
        'uraian_belanja' => 'Belanja Bahan Habis Pakai',
        'target_volume' => 10,
        'satuan' => 'Bulan',
        'harga_satuan' => 1500000,
        'pagu_anggaran' => 15000000,
        'realisasi_volume' => 9.5,
        'realisasi_anggaran' => 14250000,
    ],
    [
        'kode_belanja' => '5.2.02.01.01.0001',
        'program' => 'Program Pemberdayaan Masyarakat',
        'kegiatan' => 'Fasilitasi Pemberdayaan Masyarakat',
        'sub_kegiatan' => 'Pembinaan Lembaga Kemasyarakatan',
        'uraian_belanja' => 'Belanja Jasa Konsultasi',
        'target_volume' => 5,
        'satuan' => 'Kegiatan',
        'harga_satuan' => 8000000,
        'pagu_anggaran' => 40000000,
        'realisasi_volume' => 3,
        'realisasi_anggaran' => 36000000,
    ],
    [
        'kode_belanja' => '5.2.02.01.01.0002',
        'program' => 'Program Pemberdayaan Masyarakat',
        'kegiatan' => 'Fasilitasi Pemberdayaan Masyarakat',
        'sub_kegiatan' => 'Pelatihan Kewirausahaan',
        'uraian_belanja' => 'Belanja Honorarium Narasumber',
        'target_volume' => 8,
        'satuan' => 'Kali',
        'harga_satuan' => 2000000,
        'pagu_anggaran' => 16000000,
        'realisasi_volume' => 8,
        'realisasi_anggaran' => 16000000,
    ],
    [
        'kode_belanja' => '5.3.01.01.01.0001',
        'program' => 'Program Pengelolaan Ketentraman dan Ketertiban Umum',
        'kegiatan' => 'Koordinasi Ketentraman dan Ketertiban',
        'sub_kegiatan' => 'Patroli dan Pengawasan',
        'uraian_belanja' => 'Belanja Perjalanan Dinas',
        'target_volume' => 20,
        'satuan' => 'OH',
        'harga_satuan' => 500000,
        'pagu_anggaran' => 10000000,
        'realisasi_volume' => 18,
        'realisasi_anggaran' => 11000000,
    ],
    [
        'kode_belanja' => '5.1.02.02.01.0001',
        'program' => 'Program Penunjang Urusan Pemerintahan Daerah',
        'kegiatan' => 'Penyediaan Jasa Komunikasi',
        'sub_kegiatan' => 'Langganan Internet dan Telepon',
        'uraian_belanja' => 'Belanja Langganan Internet Kantor',
        'target_volume' => 12,
        'satuan' => 'Bulan',
        'harga_satuan' => 750000,
        'pagu_anggaran' => 9000000,
        'realisasi_volume' => 12,
        'realisasi_anggaran' => 8800000,
    ],
];

foreach ($samples as $sample) {
    db()->prepare('INSERT INTO rab (kode_belanja, program, kegiatan, sub_kegiatan, uraian_belanja, target_volume, satuan, harga_satuan, pagu_anggaran, created_by)
        VALUES (?,?,?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
            program=VALUES(program), kegiatan=VALUES(kegiatan), sub_kegiatan=VALUES(sub_kegiatan),
            uraian_belanja=VALUES(uraian_belanja), target_volume=VALUES(target_volume), satuan=VALUES(satuan),
            harga_satuan=VALUES(harga_satuan), pagu_anggaran=VALUES(pagu_anggaran)')
        ->execute([
            $sample['kode_belanja'], $sample['program'], $sample['kegiatan'], $sample['sub_kegiatan'],
            $sample['uraian_belanja'], $sample['target_volume'], $sample['satuan'], $sample['harga_satuan'],
            $sample['pagu_anggaran'], $pegawaiId,
        ]);

    $rabId = (int) db()->query('SELECT id FROM rab WHERE kode_belanja=' . db()->quote($sample['kode_belanja']))->fetchColumn();

    $exists = db()->prepare('SELECT id FROM realisasi WHERE rab_id = ?');
    $exists->execute([$rabId]);
    $realisasiId = $exists->fetchColumn();

    if ($realisasiId) {
        db()->prepare('UPDATE realisasi SET kode_belanja=?, target_volume=?, realisasi_volume=?, pagu_anggaran=?, realisasi_anggaran=?, tanggal_realisasi=?, keterangan=? WHERE id=?')
            ->execute([
                $sample['kode_belanja'], $sample['target_volume'], $sample['realisasi_volume'],
                $sample['pagu_anggaran'], $sample['realisasi_anggaran'], date('Y-m-d', strtotime('-' . rand(5, 60) . ' days')),
                'Data seeder awal', $realisasiId,
            ]);
        sync_analisis((int) $realisasiId);
    } else {
        db()->prepare('INSERT INTO realisasi (rab_id, kode_belanja, target_volume, realisasi_volume, pagu_anggaran, realisasi_anggaran, tanggal_realisasi, keterangan, created_by)
            VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([
                $rabId, $sample['kode_belanja'], $sample['target_volume'], $sample['realisasi_volume'],
                $sample['pagu_anggaran'], $sample['realisasi_anggaran'], date('Y-m-d', strtotime('-' . rand(5, 60) . ' days')),
                'Data seeder awal', $pegawaiId,
            ]);
        sync_analisis((int) db()->lastInsertId());
    }
}

echo "Seeding selesai.\n";
echo "Login pegawai / pimpinan | password: password123\n";
