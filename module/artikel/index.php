<?php
$artikelList = $db->getAllArtikel();
?>
<section>
    <h2>Daftar Artikel</h2>
    <p><a class="btn" href="<?= url('artikel/tambah') ?>">+ Tambah Artikel</a></p>
    <table>
        <tr>
            <th width="45">No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th width="140">Aksi</th>
        </tr>
        <?php if (!$artikelList): ?>
            <tr><td colspan="6">Belum ada data artikel.</td></tr>
        <?php endif; ?>
        <?php foreach ($artikelList as $i => $a): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <strong><?= e($a['judul']) ?></strong><br>
                    <small><?= e(ringkasTeks($a['isi'], 75)) ?></small>
                </td>
                <td><?= e($a['nama_kategori'] ?? 'Tanpa Kategori') ?></td>
                <td><?= e($a['status']) ?></td>
                <td><?= e($a['tag'] ?: '-') ?></td>
                <td>
                    <a href="<?= url('artikel/ubah', ['id' => $a['id']]) ?>">Edit</a> |
                    <form method="post" action="<?= url('artikel/hapus') ?>" class="inline"
                          onsubmit="return confirm('Hapus artikel ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
