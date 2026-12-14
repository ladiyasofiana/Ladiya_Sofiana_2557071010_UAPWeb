<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
$id = (int) ($_GET['id'] ?? 0);
$pesan = '';
if ($id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $conn->prepare('SELECT * FROM peserta_event WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_tiket'] ?? '');
    $nama = trim($_POST['nama_peserta'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jumlah = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis = $_POST['jenis_peserta'] ?? '';
    $fasilitas = isset($_POST['fasilitas']) ? implode(', ', $_POST['fasilitas']) : '';
    $tanggal = $_POST['tanggal_daftar'] ?? '';
    $jam = $_POST['jam_sesi'] ?? '';
    if ($kode === '' || $nama === '' || $instansi === '' || $jumlah < 1 || $jenis === '' || $tanggal === '' || $jam === '') {
        $pesan = 'Semua data wajib diisi.';
    } else {
        $update = $conn->prepare('UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?, jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?');
        $update->bind_param('sssissssi', $kode, $nama, $instansi, $jumlah, $jenis, $fasilitas, $tanggal, $jam, $id);
        if ($update->execute()) {
            header('Location: index.php');
            exit;
        }
        $pesan = 'Gagal memperbarui peserta.';
    }
}
$fasilitas_terpilih = array_map('trim', explode(',', $row['fasilitas']));
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Peserta</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="site-header"><nav class="navbar"><a class="brand" href="dashboard.php"><img src="css.png" alt="Logo" width="48" height="48"> SIM-EVENT</a><div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="index.php" class="active-link">Peserta</a><a href="logout.php" class="logout">Logout</a></div></nav></header>
<main class="container">
    <section class="page-heading"><article><p class="eyebrow">Update Data</p><h1>Edit Peserta</h1></article></section>
    <?php if ($pesan): ?><p class="alert"><?php echo htmlspecialchars($pesan); ?></p><?php endif; ?>
    <section class="card form-card">
        <form class="data-form" action="edit.php?id=<?php echo $id; ?>" method="POST">
            <fieldset><legend>Perbarui Data Pendaftaran</legend><input type="hidden" name="nama_panitia" value="<?php echo htmlspecialchars($_SESSION['nama_panitia']); ?>">
                <div class="form-grid">
                    <label>Kode Tiket<input type="text" name="kode_tiket" list="kode-tiket" value="<?php echo htmlspecialchars($row['kode_tiket']); ?>" required><datalist id="kode-tiket"><option value="EVT-VIP-01"><option value="EVT-REG-02"><option value="EVT-WEB-03"></datalist></label>
                    <label>Nama Peserta<input type="text" name="nama_peserta" value="<?php echo htmlspecialchars($row['nama_peserta']); ?>" required></label>
                    <label>Instansi / Asal Kampus<select name="instansi" required><option value="">Pilih instansi</option><?php foreach ($daftar_instansi as $instansi): ?><option value="<?php echo htmlspecialchars($instansi); ?>" <?php echo $row['instansi'] === $instansi ? 'selected' : ''; ?>><?php echo htmlspecialchars($instansi); ?></option><?php endforeach; ?></select></label>
                    <label>Jumlah Tiket<input type="number" name="jumlah_tiket" min="1" value="<?php echo (int) $row['jumlah_tiket']; ?>" required></label>
                    <fieldset class="choice-box"><legend>Jenis Peserta</legend><label><input type="radio" name="jenis_peserta" value="Mahasiswa" <?php echo $row['jenis_peserta'] === 'Mahasiswa' ? 'checked' : ''; ?> required> Mahasiswa</label><label><input type="radio" name="jenis_peserta" value="Umum" <?php echo $row['jenis_peserta'] === 'Umum' ? 'checked' : ''; ?>> Umum</label></fieldset>
                    <fieldset class="choice-box"><legend>Fasilitas Tambahan</legend><label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak" <?php echo in_array('Sertifikat Cetak', $fasilitas_terpilih) ? 'checked' : ''; ?>> Sertifikat Cetak</label><label><input type="checkbox" name="fasilitas[]" value="Modul Workshop" <?php echo in_array('Modul Workshop', $fasilitas_terpilih) ? 'checked' : ''; ?>> Modul Workshop</label><label><input type="checkbox" name="fasilitas[]" value="Makan Siang" <?php echo in_array('Makan Siang', $fasilitas_terpilih) ? 'checked' : ''; ?>> Makan Siang</label></fieldset>
                    <label>Tanggal Daftar<input type="date" name="tanggal_daftar" value="<?php echo htmlspecialchars($row['tanggal_daftar']); ?>" required></label>
                    <label>Jam Sesi<input type="time" name="jam_sesi" value="<?php echo htmlspecialchars($row['jam_sesi']); ?>" required></label>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Simpan Perubahan</button><a class="btn btn-secondary" href="index.php">Kembali</a></div>
            </fieldset>
        </form>
    </section>
</main>
</body></html>
