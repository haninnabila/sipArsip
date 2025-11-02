<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <!-- My CSS -->
    <link rel="stylesheet" href="<?= base_url(); ?>/css/style.css">
</head>

<body class="gradient">
    <div class="container">
        <div class="row align-items-end" style="height: 100vh; padding-bottom: 10px;">
            <div class="col d-flex flex-column justify-content-center text-center align-items-center">
                <img src="<?= base_url(); ?>/img/logo.png" alt="sipArsip Logo" class="logo img-fluid">
                <h1 class="mt-2 head">sipArsip.</h1>
                <p class="mb-4 fw-light">Sistem Informasi Pengarsipan SPJ BPDAS Barito</p>
                <div>
                    <button class="btn btn-outline-light mb-4" onclick="location.href='/auth/login'" style="--bs-btn-padding-x: 2.1rem;">Login</button>
                </div>
                <small class=" m-3 fw-lighter">Hak Cipta Dilindungi © <?= date('Y'); ?></small>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>