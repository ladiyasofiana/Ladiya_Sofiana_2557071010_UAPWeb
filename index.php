<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$cari = trim($_GET['cari'] ?? '');
$instansi = trim($_GET['instansi'] ?? '');
$jenis = trim($_GET['jenis'] ?? '');
$where = [];
$params = [];
$types = '';

if ($cari !== '') {
    $where[] = '(kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)';
    $kunci = '%' . $cari . '%';
    $params[] = $kunci; $params[] = $kunci; $params[] = $kunci; $types .= 'sss';
}
if ($instansi !== '') {
    $where[] = 'instansi = ?';
    $params[] = $instansi; $types .= 's';
}
if ($jenis !== '') {
    $where[] = 'jenis_peserta = ?';
    $params[] = $jenis; $types .= 's';
}
$sql = 'SELECT * FROM peserta_event';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY id DESC';
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$hasil = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar">
        <a class="brand" href="dashboard.php"><img src="css.png" alt="Logo SIM-EVENT" width="48" height="48"> SIM-EVENT</a>
        <div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="index.php" class="active-link">Peserta</a><a href="tambah.php">Tambah Peserta</a><a href="logout.php" class="logout">Logout</a></div>
    </nav>
</header>
<main class="container">
    <section class="page-heading"><article><p class="eyebrow">Manajemen Data</p><h1>Daftar Peserta</h1></article><aside><a class="btn btn-primary" href="tambah.php">+ Tambah Peserta</a></aside></section>
    <section class="card filter-card">
        <form action="index.php" method="GET" class="search-form">
            <fieldset>
                <legend>Pencarian &amp; Filter Peserta</legend>
                <label>Kata kunci<input type="search" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Kode atau nama peserta"></label>
                <label>Instansi
                    <select name="instansi">
                        <option value="">Semua Instansi</option>
                        <?php foreach (cari_instansi_event() as $pilihan): ?>
                            <option value="<?php echo htmlspecialchars($pilihan); ?>" <?php echo $instansi === $pilihan ? 'selected' : ''; ?>><?php echo htmlspecialchars($pilihan); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Jenis Peserta
                    <select name="jenis"><option value="">Semua Jenis</option><option value="Mahasiswa" <?php echo $jenis === 'Mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option><option value="Umum" <?php echo $jenis === 'Umum' ? 'selected' : ''; ?>>Umum</option></select>
                </label>
                <button type="submit" class="btn btn-primary">Cari</button>
                <a class="btn btn-secondary" href="index.php">Reset</a>
            </fieldset>
        </form>
    </section>
    <section class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Kode Tiket</th><th>Nama Peserta</th><th>Instansi</th><th>Tiket</th><th>Jenis</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if ($hasil->num_rows === 0): ?>
                    <tr><td colspan="10" class="empty-state">Belum ada peserta yang sesuai.</td></tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?php echo nomor_urut_tabel(); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['kode_tiket']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_peserta']); ?></td>
                        <td><?php echo htmlspecialchars($row['instansi']); ?></td>
                        <td><?php echo $row['jumlah_tiket']; ?></td>
                        <td><?php echo htmlspecialchars($row['jenis_peserta']); ?></td>
                        <td><?php echo htmlspecialchars($row['fasilitas']); ?></td>
                        <td><?php echo htmlspecialchars($row['tanggal_daftar']); ?></td>
                        <td><?php echo htmlspecialchars($row['jam_sesi']); ?></td>
                        <td class="action-cell"><a class="btn-small edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> <a class="btn-small delete" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus peserta ini?')">Hapus</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<footer class="site-footer"><p>&copy; 2026 <?php echo htmlspecialchars(EVENT_NAME); ?></p></footer>
</body>
</html>
