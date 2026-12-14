CREATE DATABASE IF NOT EXISTS db_uap_simevent
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE db_uap_simevent;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS peserta_event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_tiket VARCHAR(20) NOT NULL,
    nama_peserta VARCHAR(100) NOT NULL,
    instansi VARCHAR(100) NOT NULL,
    jumlah_tiket INT NOT NULL,
    jenis_peserta VARCHAR(30) NOT NULL,
    fasilitas VARCHAR(150) NOT NULL,
    tanggal_daftar DATE NOT NULL,
    jam_sesi TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
