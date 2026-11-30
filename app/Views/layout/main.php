<!DOCTYPE html>
<html lang="id">
<?= $this->include('layout/header') ?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?= $this->include('layout/topbar') ?>
    <?= $this->include('layout/sidebar') ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1><?= esc($title) ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                            <li class="breadcrumb-item active"><?= esc($title) ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Konten tiap halaman dimasukkan di sini -->
                <?= $this->renderSection('content') ?>
            </div>
        </section>
    </div>

    <?= $this->include('layout/footer') ?>

</div>
<!-- Script tambahan khusus halaman (opsional) -->
<?= $this->renderSection('scripts') ?>
</body>
</html>
