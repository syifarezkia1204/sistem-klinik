
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3 class="mb-3">Tambah Data Pasien</h3>

<?php if (session()->getFlashdata('errors')) : ?>
    <div class="alert alert-danger">
        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="<?= base_url('pasien/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nomor Identitas</label>
                <input type="text" name="no_identitas"
                       class="form-control"
                       value="<?= old('no_identitas') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text" name="nama_pasien"
                       class="form-control"
                       value="<?= old('nama_pasien') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control"
                          rows="3" required><?= old('alamat') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="no_telepon"
                       class="form-control"
                       value="<?= old('no_telepon') ?>"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="<?= base_url('pasien') ?>" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

<?= $this->endSection() ?>
