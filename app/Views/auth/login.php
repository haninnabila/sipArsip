<?php
    $config = config('Auth');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?></title>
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
                <div class="mb-4">
                    <button class="back-button" onclick="location.href='/'">
                        <span class="material-symbols-outlined back-arrow">
                            arrow_back
                        </span>
                    </button>
                </div>
                <img src="<?= base_url(); ?>/img/logo.png" alt="sipArsip Logo" class="mt-4 mb-3 logo2 img-fluid">
                <h3 class="text">Sistem Informasi Pengarsipan SPJ BPDAS Barito</h3>

                <form action="<?= url_to('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <?php if ($config->validFields === ['email']): ?>
                        <div class="form-group">
                            <label for="email" class="form-label"></label>
                            <input type="email" name="login" class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>" name="email" placeholder="<?= lang('Auth.email') ?>" value="<?= old('email'); ?>" required>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label for="username" class="form-label"></label>
                            <input type="text" class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>" name="username" placeholder="<?= lang('Auth.emailOrUsername') ?>" value="<?= old('email'); ?>" required>
                            <small id="emailHelp" name="login" class="form-text info"><?= lang('Auth.weNeverShare'); ?></small>
                        </div>
                    <?php endif; ?>

                    <div class="form-group mb-4">
                        <label for="password" class="form-label"></label>
                        <input type="password" name="password" class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" placeholder="<?= lang('Auth.password') ?>" autocomplete="off" required>
                    </div>
                    <?php if ($config->allowRemembering): ?>
                        <div class="form-check d-flex justify-content-start ms-1">
                            <input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')) : ?> checked <?php endif ?>>
                            <label class="form-check-label text-light ms-2" for="rememberCheck"><?= lang('Auth.rememberMe') ?></label>
                        </div>
                    <?php endif; ?>
                    <br>
                    <button type="submit" name="login" class="btn btn-light" style="--bs-btn-padding-x: 2.5rem;"><?= lang('Auth.loginAction') ?></button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>