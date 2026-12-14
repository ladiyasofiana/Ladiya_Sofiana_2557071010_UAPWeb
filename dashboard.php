<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$total = $conn->query('SELECT COUNT(*) AS jumlah FROM peserta_event')->fetch_assoc()['jumlah'];
$mahasiswa = $conn->query("SELECT COUNT(*) AS jumlah FROM peserta_event WHERE jenis_peserta = 'Mahasiswa'")->fetch_assoc()['jumlah'];
$umum = $conn->query("SELECT COUNT(*) AS jumlah FROM peserta_event WHERE jenis_peserta = 'Umum'")->fetch_assoc()['jumlah'];
$tiket = $conn->query('SELECT COALESCE(SUM(jumlah_tiket), 0) AS jumlah FROM peserta_event')->fetch_assoc()['jumlah'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar">
        <a class="brand" href="dashboard.php"><img src="css.png" alt="Logo SIM-EVENT" width="48" height="48"> SIM-EVENT</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Peserta</a>
            <a href="tambah.php">Tambah Peserta</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </nav>
</header>
<main class="container">
    <section id="ringkasan" class="page-heading">
        <article>
            <p class="eyebrow">Panel Panitia</p>
            <h1>Dashboard Acara</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_panitia']); ?></p>
        </article>
    </section>

    <section class="stats-grid">
        <article class="card stat-card"><span class="badge status">Aktif</span><h2><?php echo $total; ?></h2><p>Total Peserta</p></article>
        <article class="card stat-card"><span class="badge">Mahasiswa</span><h2><?php echo $mahasiswa; ?></h2><p>Peserta Mahasiswa</p></article>
        <article class="card stat-card"><span class="badge">Umum</span><h2><?php echo $umum; ?></h2><p>Peserta Umum</p></article>
        <article class="card stat-card"><span class="badge">Tiket</span><h2><?php echo $tiket; ?></h2><p>Total Tiket Terdaftar</p></article>
    </section>

    <section class="content-grid">
        <article class="card">
            <h2>Rundown Acara</h2>
            <div class="table-wrap">
                <table class="rundown-table">
                    <thead>
                        <tr><th rowspan="2">Hari</th><th colspan="2">Sesi Pagi</th><th rowspan="2">Lokasi</th></tr>
                        <tr><th>Sesi Pagi</th><th>Sesi Siang</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Hari ke-1</td><td>Seminar Nasional AI</td><td>Workshop Web Modern</td><td>Aula Gedung G</td></tr>
                        <tr><td>Hari ke-2</td><td>Workshop Keamanan Siber</td><td>Kompetisi UI/UX</td><td>Lab Komputer 1 &amp; 2</td></tr>
                        <tr><td colspan="4">Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai</td></tr>
                    </tbody>
                </table>
            </div>
        </article>

        <aside class="card" id="aturan-acara">
            <h2>Ketentuan Acara</h2>
            <div class="info-box">
                <img src="css.png" alt="Banner SIM-EVENT" width="70" height="70">
                <p>Harap datang 30 menit lebih awal dan membawa identitas peserta.</p>
                <div class="clear-float"></div>
            </div>
            <h3>Alur Registrasi Ulang</h3>
            <ol>
                <li>Verifikasi identitas</li>
                <li>Cek data pendaftaran</li>
                <li>Ambil fasilitas acara</li>
            </ol>
            <h3>Sesi Workshop</h3>
            <ul>
                <li>Web Modern</li>
                <li>Keamanan Siber</li>
                <li>UI/UX</li>
            </ul>
            <p><a href="#ringkasan">Kembali ke ringkasan</a> · <a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></p>
        </aside>
    </section>
</main>
<footer class="site-footer"><p>&copy; 2026 Himpunan Mahasiswa Ilmu Komputer</p></footer>
</body>
</html>
