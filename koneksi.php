<?php
const EVENT_NAME = 'CSS 3.0';
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_uap_simevent');

$daftar_instansi = [
    'Universitas Lampung',
    'Universitas Teknokrat Indonesia',
    'Institut Teknologi Sumatera',
    'Universitas Malahayati',
    'Umum'
];

$daftar_sesi = [
    'Seminar Nasional AI',
    'Workshop Web Modern',
    'Workshop Keamanan Siber',
    'Kompetisi UI/UX'
];

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

function nomor_urut_tabel()
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

function cari_instansi_event()
{
    global $daftar_instansi;
    return $daftar_instansi;
}
