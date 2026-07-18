-- ============================================================
-- Database: SI Monitoring & Evaluasi RAB (PHP Native)
-- Kantor Camat Padang Timur
-- ============================================================

CREATE DATABASE IF NOT EXISTS si_monet_rab_php
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE si_monet_rab_php;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS rekomendasi;
DROP TABLE IF EXISTS evaluasi;
DROP TABLE IF EXISTS monitoring;
DROP TABLE IF EXISTS varians;
DROP TABLE IF EXISTS realisasi;
DROP TABLE IF EXISTS rab;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('pegawai', 'pimpinan') NOT NULL DEFAULT 'pegawai',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rab (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_belanja VARCHAR(100) NOT NULL UNIQUE,
    program VARCHAR(255) NOT NULL,
    kegiatan VARCHAR(255) NOT NULL,
    sub_kegiatan VARCHAR(255) NOT NULL,
    uraian_belanja TEXT NOT NULL,
    target_volume DECIMAL(15,2) NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    pagu_anggaran DECIMAL(18,2) NOT NULL,
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_rab_program_kegiatan (program, kegiatan),
    CONSTRAINT fk_rab_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE realisasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rab_id BIGINT UNSIGNED NOT NULL UNIQUE,
    kode_belanja VARCHAR(100) NOT NULL,
    target_volume DECIMAL(15,2) NOT NULL,
    realisasi_volume DECIMAL(15,2) NOT NULL,
    pagu_anggaran DECIMAL(18,2) NOT NULL,
    realisasi_anggaran DECIMAL(18,2) NOT NULL,
    tanggal_realisasi DATE NULL,
    keterangan TEXT NULL,
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_realisasi_kode (kode_belanja),
    INDEX idx_realisasi_tanggal (tanggal_realisasi),
    CONSTRAINT fk_realisasi_rab FOREIGN KEY (rab_id) REFERENCES rab(id) ON DELETE CASCADE,
    CONSTRAINT fk_realisasi_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE varians (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rab_id BIGINT UNSIGNED NOT NULL UNIQUE,
    realisasi_id BIGINT UNSIGNED NOT NULL UNIQUE,
    kode_belanja VARCHAR(100) NOT NULL,
    pagu_anggaran DECIMAL(18,2) NOT NULL,
    realisasi_anggaran DECIMAL(18,2) NOT NULL,
    varians DECIMAL(18,2) NOT NULL,
    status ENUM('Favorable', 'Unfavorable') NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_varians_status (status),
    CONSTRAINT fk_varians_rab FOREIGN KEY (rab_id) REFERENCES rab(id) ON DELETE CASCADE,
    CONSTRAINT fk_varians_realisasi FOREIGN KEY (realisasi_id) REFERENCES realisasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE monitoring (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rab_id BIGINT UNSIGNED NOT NULL UNIQUE,
    realisasi_id BIGINT UNSIGNED NOT NULL UNIQUE,
    kode_belanja VARCHAR(100) NOT NULL,
    pagu_anggaran DECIMAL(18,2) NOT NULL,
    realisasi_anggaran DECIMAL(18,2) NOT NULL,
    persentase_realisasi_keuangan DECIMAL(8,2) NOT NULL,
    kategori ENUM('Baik', 'Cukup', 'Kurang') NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_monitoring_kategori (kategori),
    CONSTRAINT fk_monitoring_rab FOREIGN KEY (rab_id) REFERENCES rab(id) ON DELETE CASCADE,
    CONSTRAINT fk_monitoring_realisasi FOREIGN KEY (realisasi_id) REFERENCES realisasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE evaluasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rab_id BIGINT UNSIGNED NOT NULL UNIQUE,
    realisasi_id BIGINT UNSIGNED NOT NULL UNIQUE,
    kode_belanja VARCHAR(100) NOT NULL,
    target_volume DECIMAL(15,2) NOT NULL,
    realisasi_volume DECIMAL(15,2) NOT NULL,
    persentase_realisasi_fisik DECIMAL(8,2) NOT NULL,
    persentase_realisasi_keuangan DECIMAL(8,2) NOT NULL,
    hasil ENUM('Efektif', 'Efisien', 'Kurang Efektif') NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_evaluasi_hasil (hasil),
    CONSTRAINT fk_evaluasi_rab FOREIGN KEY (rab_id) REFERENCES rab(id) ON DELETE CASCADE,
    CONSTRAINT fk_evaluasi_realisasi FOREIGN KEY (realisasi_id) REFERENCES realisasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rekomendasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rab_id BIGINT UNSIGNED NOT NULL UNIQUE,
    realisasi_id BIGINT UNSIGNED NOT NULL UNIQUE,
    kode_belanja VARCHAR(100) NOT NULL,
    status_varians VARCHAR(50) NOT NULL,
    monitoring VARCHAR(50) NOT NULL,
    evaluasi VARCHAR(50) NOT NULL,
    rekomendasi VARCHAR(100) NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_rekomendasi_hasil (rekomendasi),
    CONSTRAINT fk_rekomendasi_rab FOREIGN KEY (rab_id) REFERENCES rab(id) ON DELETE CASCADE,
    CONSTRAINT fk_rekomendasi_realisasi FOREIGN KEY (realisasi_id) REFERENCES realisasi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
