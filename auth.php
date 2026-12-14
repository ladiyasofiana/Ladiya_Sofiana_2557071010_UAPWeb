<?php
session_start();
require_once 'koneksi.php';

$pesan = '';
$mode = isset($_POST['mode']) ? $_POST['mode'] : 'login';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($mode === 'register') {
        if ($nama === '' || $email === '' || $password === '') {
            $pesan = 'Semua bidang registrasi wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } else {
            $cek = $conn->prepare('SELECT id FROM users WHERE nama = ? OR email = ?');
            $cek->bind_param('ss', $nama, $email);
            $cek->execute();
            $cek->store_result();
            if ($cek->num_rows > 0) {
                $pesan = 'Nama atau email sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $nama, $email, $hash);
                if ($stmt->execute()) {
                    $pesan = 'Registrasi berhasil. Silakan login.';
                    $mode = 'login';
                } else {
                    $pesan = 'Registrasi gagal. Silakan coba lagi.';
                }
            }
            $cek->close();
        }
    } else {
        if ($email === '' || $password === '') {
            $pesan = 'Email dan password wajib diisi.';
        } else {
            $stmt = $conn->prepare('SELECT id, nama, email, password FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $hasil = $stmt->get_result();
            $user = $hasil->fetch_assoc();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_panitia'] = $user['nama'];
                $_SESSION['email_panitia'] = $user['email'];
                header('Location: dashboard.php');
                exit;
            }
            $pesan = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Registrasi - <?php echo htmlspecialchars(EVENT_NAME); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
<main class="auth-container">
    <section class="auth-card">
        <article>
            <img class="auth-logo" src="css.png" alt="Logo SIM-EVENT" width="96" height="96">
            <h1><?php echo htmlspecialchars(EVENT_NAME); ?></h1>
            <p>SIM-EVENT - Sistem Manajemen Pendaftaran Peserta</p>
        </article>

        <div class="auth-switch" aria-label="Pilihan autentikasi">
            <button type="button" class="<?php echo $mode === 'login' ? 'active' : ''; ?>" onclick="tampilForm('login')">Login</button>
            <button type="button" class="<?php echo $mode === 'register' ? 'active' : ''; ?>" onclick="tampilForm('register')">Registrasi</button>
        </div>
        <?php if ($pesan !== ''): ?>
            <p class="alert"><?php echo htmlspecialchars($pesan); ?></p>
        <?php endif; ?>

        <form id="loginForm" class="data-form <?php echo $mode === 'login' ? '' : 'hidden'; ?>" action="auth.php" method="POST">
            <input type="hidden" name="mode" value="login">
            <fieldset>
                <legend>Login Panitia</legend>
                <label>Email<input type="email" name="email" required autocomplete="email"></label>
                <label>Password<input type="password" name="password" minlength="6" required autocomplete="current-password"></label>
                <button type="submit" class="btn btn-primary">Masuk</button>
            </fieldset>
        </form>

        <form id="registerForm" class="data-form <?php echo $mode === 'register' ? '' : 'hidden'; ?>" action="auth.php" method="POST">
            <input type="hidden" name="mode" value="register">
            <fieldset>
                <legend>Registrasi Panitia</legend>
                <label>Nama Lengkap<input type="text" name="nama" required></label>
                <label>Email<input type="email" name="email" required autocomplete="email"></label>
                <label>Password<input type="password" name="password" minlength="6" required autocomplete="new-password"></label>
                <button type="submit" class="btn btn-primary">Daftar</button>
            </fieldset>
        </form>
    </section>
</main>
<script src="auth.js"></script>
</body>
</html>
