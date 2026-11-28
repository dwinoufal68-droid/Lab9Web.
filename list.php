<?php
$stmt = $pdo->query('SELECT id, nama, email, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">MANAJEMEN DATA</p>
    <h2>Data Pengguna</h2>
    <p>Daftar pengguna yang tersimpan di database.</p>
</section>
<div class="toolbar"><span class="muted"><?= count($users) ?> data pengguna</span><a class="button" href="index.php?page=user/add">+ Tambah Pengguna</a></div>
<div class="table-wrap">
<table>
    <thead><tr><th>No.</th><th>Nama</th><th>Email</th><th>Tanggal Dibuat</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$users): ?>
        <tr><td colspan="5" class="empty">Belum ada data. Klik Tambah Pengguna untuk mulai mengisi.</td></tr>
    <?php else: ?>
        <?php foreach ($users as $index => $user): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><strong><?= e($user['nama']) ?></strong></td>
            <td><?= e($user['email']) ?></td>
            <td><?= e($user['created_at']) ?></td>
            <td class="actions">
                <a class="small-button secondary" href="index.php?page=user/edit&id=<?= (int)$user['id'] ?>">Edit</a>
                <form method="post" action="index.php?page=user/delete" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                    <button class="small-button danger" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</div>
