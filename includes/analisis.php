<?php

declare(strict_types=1);

function sync_analisis(int $realisasiId): void
{
    $stmt = db()->prepare('SELECT * FROM realisasi WHERE id = ?');
    $stmt->execute([$realisasiId]);
    $realisasi = $stmt->fetch();

    if (!$realisasi) {
        return;
    }

    $pagu = (float) $realisasi['pagu_anggaran'];
    $realisasiAnggaran = (float) $realisasi['realisasi_anggaran'];
    $target = (float) $realisasi['target_volume'];
    $realisasiVolume = (float) $realisasi['realisasi_volume'];

    // Varians
    $nilaiVarians = $pagu - $realisasiAnggaran;
    $statusVarians = $nilaiVarians >= 0 ? 'Favorable' : 'Unfavorable';

    $sqlVarians = 'INSERT INTO varians
        (rab_id, realisasi_id, kode_belanja, pagu_anggaran, realisasi_anggaran, varians, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            realisasi_id = VALUES(realisasi_id),
            kode_belanja = VALUES(kode_belanja),
            pagu_anggaran = VALUES(pagu_anggaran),
            realisasi_anggaran = VALUES(realisasi_anggaran),
            varians = VALUES(varians),
            status = VALUES(status)';
    db()->prepare($sqlVarians)->execute([
        $realisasi['rab_id'],
        $realisasi['id'],
        $realisasi['kode_belanja'],
        $pagu,
        $realisasiAnggaran,
        $nilaiVarians,
        $statusVarians,
    ]);

    // Monitoring
    $persenKeuangan = $pagu > 0 ? ($realisasiAnggaran / $pagu) * 100 : 0;
    if ($persenKeuangan > 95) {
        $kategori = 'Baik';
    } elseif ($persenKeuangan >= 85) {
        $kategori = 'Cukup';
    } else {
        $kategori = 'Kurang';
    }
    $persenKeuangan = round($persenKeuangan, 2);

    $sqlMonitoring = 'INSERT INTO monitoring
        (rab_id, realisasi_id, kode_belanja, pagu_anggaran, realisasi_anggaran, persentase_realisasi_keuangan, kategori)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            realisasi_id = VALUES(realisasi_id),
            kode_belanja = VALUES(kode_belanja),
            pagu_anggaran = VALUES(pagu_anggaran),
            realisasi_anggaran = VALUES(realisasi_anggaran),
            persentase_realisasi_keuangan = VALUES(persentase_realisasi_keuangan),
            kategori = VALUES(kategori)';
    db()->prepare($sqlMonitoring)->execute([
        $realisasi['rab_id'],
        $realisasi['id'],
        $realisasi['kode_belanja'],
        $pagu,
        $realisasiAnggaran,
        $persenKeuangan,
        $kategori,
    ]);

    // Evaluasi
    $persenFisik = $target > 0 ? ($realisasiVolume / $target) * 100 : 0;
    $persenFisik = round($persenFisik, 2);

    if ($persenFisik == $persenKeuangan) {
        $hasil = 'Efektif';
    } elseif ($persenFisik > $persenKeuangan) {
        $hasil = 'Efisien';
    } else {
        $hasil = 'Kurang Efektif';
    }

    $sqlEvaluasi = 'INSERT INTO evaluasi
        (rab_id, realisasi_id, kode_belanja, target_volume, realisasi_volume, persentase_realisasi_fisik, persentase_realisasi_keuangan, hasil)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            realisasi_id = VALUES(realisasi_id),
            kode_belanja = VALUES(kode_belanja),
            target_volume = VALUES(target_volume),
            realisasi_volume = VALUES(realisasi_volume),
            persentase_realisasi_fisik = VALUES(persentase_realisasi_fisik),
            persentase_realisasi_keuangan = VALUES(persentase_realisasi_keuangan),
            hasil = VALUES(hasil)';
    db()->prepare($sqlEvaluasi)->execute([
        $realisasi['rab_id'],
        $realisasi['id'],
        $realisasi['kode_belanja'],
        $target,
        $realisasiVolume,
        $persenFisik,
        $persenKeuangan,
        $hasil,
    ]);

    // Rekomendasi
    $rekomendasi = resolve_rekomendasi($statusVarians, $kategori, $hasil);
    $keterangan = sprintf(
        'Berdasarkan Status Varians (%s), Monitoring (%s), dan Evaluasi (%s).',
        $statusVarians,
        $kategori,
        $hasil
    );

    $sqlRekomendasi = 'INSERT INTO rekomendasi
        (rab_id, realisasi_id, kode_belanja, status_varians, monitoring, evaluasi, rekomendasi, keterangan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            realisasi_id = VALUES(realisasi_id),
            kode_belanja = VALUES(kode_belanja),
            status_varians = VALUES(status_varians),
            monitoring = VALUES(monitoring),
            evaluasi = VALUES(evaluasi),
            rekomendasi = VALUES(rekomendasi),
            keterangan = VALUES(keterangan)';
    db()->prepare($sqlRekomendasi)->execute([
        $realisasi['rab_id'],
        $realisasi['id'],
        $realisasi['kode_belanja'],
        $statusVarians,
        $kategori,
        $hasil,
        $rekomendasi,
        $keterangan,
    ]);
}

function resolve_rekomendasi(string $status, string $kategori, string $hasil): string
{
    $map = [
        'Favorable|Baik|Efektif' => 'Dipertahankan',
        'Favorable|Baik|Efisien' => 'Dipertahankan',
        'Favorable|Cukup|Efektif' => 'Monitoring Berkala',
        'Favorable|Cukup|Efisien' => 'Dioptimalkan',
        'Favorable|Baik|Kurang Efektif' => 'Evaluasi Lanjutan',
        'Favorable|Cukup|Kurang Efektif' => 'Evaluasi Lanjutan',
        'Unfavorable|Kurang|Kurang Efektif' => 'Tindakan Korektif',
    ];

    $key = "{$status}|{$kategori}|{$hasil}";
    if (isset($map[$key])) {
        return $map[$key];
    }

    if ($status === 'Unfavorable') {
        return 'Tindakan Korektif';
    }
    if ($hasil === 'Kurang Efektif') {
        return 'Evaluasi Lanjutan';
    }
    if ($kategori === 'Kurang') {
        return 'Monitoring Berkala';
    }
    if ($kategori === 'Cukup' && $hasil === 'Efisien') {
        return 'Dioptimalkan';
    }
    if ($kategori === 'Cukup') {
        return 'Monitoring Berkala';
    }

    return 'Dipertahankan';
}

function delete_analisis_by_realisasi(int $realisasiId): void
{
    db()->prepare('DELETE FROM rekomendasi WHERE realisasi_id = ?')->execute([$realisasiId]);
    db()->prepare('DELETE FROM evaluasi WHERE realisasi_id = ?')->execute([$realisasiId]);
    db()->prepare('DELETE FROM monitoring WHERE realisasi_id = ?')->execute([$realisasiId]);
    db()->prepare('DELETE FROM varians WHERE realisasi_id = ?')->execute([$realisasiId]);
}
