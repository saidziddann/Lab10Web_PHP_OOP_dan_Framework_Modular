<aside class="sidebar">
    <nav>
        <div class="nav-title">Menu Utama</div>
        <a class="<?= navClass('home', $currentRoute) ?>" href="<?= url('home') ?>">Home</a>
        <a class="<?= navClass('profil', $currentRoute) ?>" href="<?= url('profil') ?>">Profil</a>
        <a class="<?= navClass('produk', $currentRoute) ?>" href="<?= url('produk') ?>">Produk</a>
        <a class="<?= navClass('kontak', $currentRoute) ?>" href="<?= url('kontak') ?>">Kontak</a>

        <div class="nav-title">Modul CRUD (OOP)</div>
        <a class="<?= navClass('user', $currentRoute) ?>" href="<?= url('user/index') ?>">Data Pengguna</a>
        <a class="<?= navClass('artikel', $currentRoute) ?>" href="<?= url('artikel/index') ?>">Data Artikel</a>
        <a class="<?= navClass('kategori', $currentRoute) ?>" href="<?= url('kategori/index') ?>">Data Kategori</a>
    </nav>
</aside>
