<?php $user = config('Mahasiswa'); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= site_url('/') ?>" class="brand-link">
        <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">CI4 Project</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url($user->foto) ?>" class="img-circle elevation-2" alt="Foto user">
            </div>
            <div class="info">
                <a href="<?= site_url('profil') ?>" class="d-block"><?= esc($user->nama) ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                <li class="nav-header">MENU UTAMA</li>
                <li class="nav-item">
                    <a href="<?= site_url('dashboard') ?>"
                       class="nav-link <?= url_is('/') || url_is('dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('profil') ?>"
                       class="nav-link <?= url_is('profil') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
