<?php
$kategoriList = $db->getAll('kategori', 'id DESC');
?>
<section>
    <h2>Data Kategori Artikel</h2>
    <p><a class="btn" href="<?= url('kategori/tambah') ?>">+ Tambah Kategori</a></p>
    <table>
        <tr>
            <th width="50">No</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th width="150">Aksi</th>
        </tr>
        <?php if (!$kategoriList): ?>
            <tr><td colspan="4">Belum ada data kategori.</td></tr>
        <?php endif; ?>
        <?php foreach ($kategoriList as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($k['nama_kategori']) ?></td>
                <td><?= e($k['keterangan'] ?? '-') ?></td>
                <td>
                    <a href="<?= url('kategori/ubah', ['id' => $k['id']]) ?>">Edit</a> |
                    <form method="post" action="<?= url('kategori/hapus') ?>" class="inline"
                          onsubmit="return confirm('Hapus kategori ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
