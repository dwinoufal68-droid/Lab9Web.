<?php
$errors = [];
$nama = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nama = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));

    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!validasiEmail($email)) $errors[] = 'Format email tidak valid.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (nama, email) VALUES (:nama, :email)');
            $stmt->execute(['nama' => $nama, 'email' => $email]);
            setFlash('success', 'Data pengguna berhasil ditambahkan.');
            header('Location: index.php?page=user/list');
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'Email tersebut sudah digunakan.' : 'Data gagal disimpan.';
            error_log($e->getMessage());
        }
    }
}
?>
<section class="page-heading"><p class="eyebrow">FORM DATA</p><h2>Tambah Pengguna</h2><p>Masukkan nama dan email pengguna.</p></section>
<?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="content-card form-card" method="post" action="index.php?page=user/add">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <label for="nama">Nama lengkap</label>
    <input id="nama" name="nama" type="text" maxlength="100" value="<?= e($nama) ?>" required>
    <label for="email">Alamat email</label>
    <input id="email" name="email" type="email" maxlength="150" value="<?= e($email) ?>" required>
    <div class="form-actions"><button class="button" type="submit">Simpan Data</button><a class="button outline" href="index.php?page=user/list">Batal</a></div>
</form>
