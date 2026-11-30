<footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y') ?> <?= esc(config('Mahasiswa')->nama) ?>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?> &middot; AdminLTE 3.2.0
    </div>
</footer>

<!-- jQuery, Bootstrap 4, lalu AdminLTE (urutan tidak boleh dibalik) -->
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
