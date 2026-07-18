<?php

declare(strict_types=1);

function build_laporan_filters(): array
{
    return [
        'tanggal_awal' => trim($_GET['tanggal_awal'] ?? ''),
        'tanggal_akhir' => trim($_GET['tanggal_akhir'] ?? ''),
        'program' => trim($_GET['program'] ?? ''),
        'kegiatan' => trim($_GET['kegiatan'] ?? ''),
        'status_varians' => trim($_GET['status_varians'] ?? ''),
        'monitoring' => trim($_GET['monitoring'] ?? ''),
        'evaluasi' => trim($_GET['evaluasi'] ?? ''),
    ];
}

function query_laporan(array $filters, ?int $limit = null, int $offset = 0): array
{
    $sql = 'SELECT
        r.*,
        rel.realisasi_anggaran,
        v.varians,
        v.status AS status_varians,
        m.persentase_realisasi_keuangan,
        m.kategori AS monitoring_kategori,
        e.persentase_realisasi_fisik,
        e.hasil AS evaluasi_hasil,
        rek.rekomendasi
    FROM rab r
    LEFT JOIN realisasi rel ON rel.rab_id = r.id
    LEFT JOIN varians v ON v.rab_id = r.id
    LEFT JOIN monitoring m ON m.rab_id = r.id
    LEFT JOIN evaluasi e ON e.rab_id = r.id
    LEFT JOIN rekomendasi rek ON rek.rab_id = r.id
    WHERE 1=1';

    $params = [];

    if ($filters['tanggal_awal'] !== '') {
        $sql .= ' AND DATE(r.created_at) >= ?';
        $params[] = $filters['tanggal_awal'];
    }
    if ($filters['tanggal_akhir'] !== '') {
        $sql .= ' AND DATE(r.created_at) <= ?';
        $params[] = $filters['tanggal_akhir'];
    }
    if ($filters['program'] !== '') {
        $sql .= ' AND r.program = ?';
        $params[] = $filters['program'];
    }
    if ($filters['kegiatan'] !== '') {
        $sql .= ' AND r.kegiatan = ?';
        $params[] = $filters['kegiatan'];
    }
    if ($filters['status_varians'] !== '') {
        $sql .= ' AND v.status = ?';
        $params[] = $filters['status_varians'];
    }
    if ($filters['monitoring'] !== '') {
        $sql .= ' AND m.kategori = ?';
        $params[] = $filters['monitoring'];
    }
    if ($filters['evaluasi'] !== '') {
        $sql .= ' AND e.hasil = ?';
        $params[] = $filters['evaluasi'];
    }

    $sql .= ' ORDER BY r.id DESC';

    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function count_laporan(array $filters): int
{
    $sql = 'SELECT COUNT(*)
    FROM rab r
    LEFT JOIN varians v ON v.rab_id = r.id
    LEFT JOIN monitoring m ON m.rab_id = r.id
    LEFT JOIN evaluasi e ON e.rab_id = r.id
    WHERE 1=1';
    $params = [];

    if ($filters['tanggal_awal'] !== '') {
        $sql .= ' AND DATE(r.created_at) >= ?';
        $params[] = $filters['tanggal_awal'];
    }
    if ($filters['tanggal_akhir'] !== '') {
        $sql .= ' AND DATE(r.created_at) <= ?';
        $params[] = $filters['tanggal_akhir'];
    }
    if ($filters['program'] !== '') {
        $sql .= ' AND r.program = ?';
        $params[] = $filters['program'];
    }
    if ($filters['kegiatan'] !== '') {
        $sql .= ' AND r.kegiatan = ?';
        $params[] = $filters['kegiatan'];
    }
    if ($filters['status_varians'] !== '') {
        $sql .= ' AND v.status = ?';
        $params[] = $filters['status_varians'];
    }
    if ($filters['monitoring'] !== '') {
        $sql .= ' AND m.kategori = ?';
        $params[] = $filters['monitoring'];
    }
    if ($filters['evaluasi'] !== '') {
        $sql .= ' AND e.hasil = ?';
        $params[] = $filters['evaluasi'];
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}
