<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM peserta_event WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php');
exit;
