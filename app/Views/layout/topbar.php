<?php $user = config('Mahasiswa'); ?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Buka/tutup menu">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= site_url('dashboard') ?>" class="nav-link">Beranda</a>
        </li>
    </ul>

    <!-- Profil user -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="<?= base_url($user->foto) ?>" class="user-image img-circle elevation-1" alt="Foto user">
                <span class="d-none d-md-inline"><?= esc($user->nama) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary">
                    <img src="<?= base_url($user->foto) ?>" class="img-circle elevation-2" alt="Foto user">
                    <p>
                        <?= esc($user->nama) ?>
                        <small><?= esc($user->nim) ?></small>
                    </p>
                </li>
                <li class="user-footer">
                    <a href="<?= site_url('profil') ?>" class="btn btn-default btn-flat btn-block">Lihat Profil</a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
