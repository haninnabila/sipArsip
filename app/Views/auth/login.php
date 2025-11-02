<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_back" />

    <!-- My CSS -->
    <link rel="stylesheet" href="<?= base_url(); ?>/css/style.css">
</head>

<body class="gradient">
    <div class="container">
        <div class="row align-items-center" style="height: 100vh;">
            <div class=" col-md-4 justify-content-center text-center align-items-center mx-auto">
                <div class="mb-5">
                    <button class="back-button" onclick="location.href='/'">
                        <span class="material-symbols-outlined back-arrow">
                            arrow_back
                        </span>
                    </button>
                </div>
                <img src="<?= base_url(); ?>/img/logo.png" alt="sipArsip Logo" class="mt-4 mb-3 logo2 img-fluid">
                <h3 class="text">Sistem Informasi Pengarsipan SPJ BPDAS Barito</h3>
                <form>
                    <div>
                        <label for="username" class="form-label"></label>
                        <input type="text" class="form-control" placeholder="Username">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label"></label>
                        <input type="password" class="form-control" placeholder="Password">
                    </div>
                    <button type="submit" class="btn btn-light" style="--bs-btn-padding-x: 2.5rem;">Login</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>