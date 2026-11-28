<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    echo '<section class="content-card"><h2>Data tidak ditemukan</h2><a href="index.php?page=user/list">Kembali</a></section>';
    return;
}
$stmt = $pdo->prepare('SELECT id, nama, email FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();
if (!$user) {
    http_response_code(404);
    echo '<section class="content-card"><h2>Data tidak ditemukan</h2><a href="index.php?page=user/list">Kembali</a></section>';
    return;
}
$errors = [];
$nama = $user['nama'];
$email = $user['email'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nama = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!validasiEmail($email)) $errors[] = 'Format email tidak valid.';
    if (!$errors) {
        try {
            $update = $pdo->prepare('UPDATE users SET nama = :nama, email = :email WHERE id = :id');
            $update->execute(['nama' => $nama, 'email' => $email, 'id' => $id]);
            setFlash('success', 'Data pengguna berhasil diperbarui.');
            header('Location: index.php?page=user/list');
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'Email tersebut sudah digunakan.' : 'Data gagal diperbarui.';
            error_log($e->getMessage());
        }
    }
}
?>
<section class="page-heading"><p class="eyebrow">FORM DATA</p><h2>Edit Pengguna</h2><p>Perbarui informasi pengguna.</p></section>
<?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="content-card form-card" method="post" action="index.php?page=user/edit&id=<?= (int)$id ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <label for="nama">Nama lengkap</label><input id="nama" name="nama" type="text" maxlength="100" value="<?= e($nama) ?>" required>
    <label for="email">Alamat email</label><input id="email" name="email" type="email" maxlength="150" value="<?= e($email) ?>" required>
    <div class="form-actions"><button class="button" type="submit">Simpan Perubahan</button><a class="button outline" href="index.php?page=user/list">Batal</a></div>
</form>
