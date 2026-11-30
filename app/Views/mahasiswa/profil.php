<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url($mahasiswa->foto) ?>" alt="Foto mahasiswa">
                </div>
                <h3 class="profile-username text-center"><?= esc($mahasiswa->nama) ?></h3>
                <p class="text-muted text-center"><?= esc($mahasiswa->prodi) ?></p>
                <ul class="list-group list-group-unbordered">
                    <li class="list-group-item">
                        <b>NIM</b> <span class="float-right"><?= esc($mahasiswa->nim) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Kelas</b> <span class="float-right"><?= esc($mahasiswa->kelas) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Semester</b> <span class="float-right"><?= esc($mahasiswa->semester) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Biodata</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table">
                    <tr><th width="30%">Nama Lengkap</th><td><?= esc($mahasiswa->nama) ?></td></tr>
                    <tr><th>NIM</th><td><?= esc($mahasiswa->nim) ?></td></tr>
                    <tr><th>Kelas</th><td><?= esc($mahasiswa->kelas) ?></td></tr>
                    <tr><th>Program Studi</th><td><?= esc($mahasiswa->prodi) ?></td></tr>
                    <tr><th>Fakultas</th><td><?= esc($mahasiswa->fakultas) ?></td></tr>
                    <tr><th>Universitas</th><td><?= esc($mahasiswa->universitas) ?></td></tr>
                    <tr><th>Email</th><td><?= esc($mahasiswa->email) ?></td></tr>
                    <tr><th>Telepon</th><td><?= esc($mahasiswa->telepon) ?></td></tr>
                    <tr><th>Alamat</th><td><?= esc($mahasiswa->alamat) ?></td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Keahlian</h3>
            </div>
            <div class="card-body">
                <?php foreach ($mahasiswa->keahlian as $skill): ?>
                    <span class="badge badge-primary p-2 mr-1 mb-1"><?= esc($skill) ?></span>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
