<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}
verifyCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    setFlash('error', 'ID pengguna tidak valid.');
} else {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    setFlash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Data pengguna berhasil dihapus.' : 'Data pengguna tidak ditemukan.');
}
header('Location: index.php?page=user/list');
exit;
