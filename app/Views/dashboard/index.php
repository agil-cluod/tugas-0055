<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="alert alert-info">
    <i class="fas fa-info-circle mr-1"></i>
    Selamat datang, <strong><?= esc(config('Mahasiswa')->nama) ?></strong>!
</div>

<div class="row">
    <?php foreach ($statistik as $item): ?>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-<?= esc($item['warna'], 'attr') ?>">
                <div class="inner">
                    <h3><?= esc($item['nilai']) ?></h3>
                    <p><?= esc($item['label']) ?></p>
                </div>
                <div class="icon"><i class="fas <?= esc($item['ikon'], 'attr') ?>"></i></div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock mr-1"></i> Jadwal Kuliah</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped">
            <thead>
                <tr><th>No</th><th>Hari</th><th>Mata Kuliah</th><th>Jam</th></tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['hari']) ?></td>
                        <td><?= esc($row['matkul']) ?></td>
                        <td><?= esc($row['jam']) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
