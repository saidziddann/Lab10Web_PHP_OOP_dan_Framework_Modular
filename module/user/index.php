<?php
$users = $db->getAllUsers();
?>
<section>
    <h2>Data Pengguna</h2>
    <p><a class="btn" href="<?= url('user/tambah') ?>">+ Tambah Pengguna</a></p>
    <table>
        <tr>
            <th width="50">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th width="150">Aksi</th>
        </tr>
        <?php if (!$users): ?>
            <tr><td colspan="4">Belum ada data pengguna.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td>
                    <a href="<?= url('user/ubah', ['id' => $u['id']]) ?>">Edit</a> |
                    <form method="post" action="<?= url('user/hapus') ?>" class="inline"
                          onsubmit="return confirm('Hapus pengguna ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
