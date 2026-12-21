<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Informasi Klinik') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            Sistem Informasi Klinik
        </a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="list-group">
                <a href="<?= base_url('pasien') ?>" class="list-group-item list-group-item-action">
                    Data Pasien
                </a>

                <a href="<?= base_url('poli') ?>" class="list-group-item list-group-item-action">
                    Data Poli
                </a>

                <a href="<?= base_url('jadwal-pelayanan') ?>" class="list-group-item list-group-item-action">
                    Jadwal Pelayanan
                </a>

                <a href="<?= base_url('pendaftaran') ?>" class="list-group-item list-group-item-action">
                    Data Pendaftaran
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<footer class="text-center py-3 text-muted">
    <small>&copy; <?= date('Y') ?> Sistem Informasi Pendaftaran Klinik</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
