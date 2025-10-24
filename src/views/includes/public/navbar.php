<?php 
    $currentRoute = $_SERVER['REQUEST_URI'] ?? '/';
    $isLoginPage = str_contains($currentRoute, 'login');
    $isRegisterPage = str_contains($currentRoute, 'register');
?>
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>">
            <img src="<?= asset('img/logo.svg') ?>" alt="Nova Solutions" class="logo-img" style="height: 35px;">
            <span class="ms-2">Nova<span class="text-primary">Solution</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= url('/') ?>">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= url('/#services') ?>">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= url('/#about') ?>">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= url('/#testimonials') ?>">Testimonios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= url('/#contact') ?>">Contacto</a>
                </li>         
                <?php if ($isLoginPage || $isRegisterPage): ?>
                    <li class="nav-item ms-2">
                        <a href="<?= $isLoginPage ? url('/register') : url('/login') ?>" 
                            class="btn <?= $isLoginPage ? 'btn-outline-primary' : 'btn-login' ?>">
                            <?= $isLoginPage ? 'Registrarse' : 'Iniciar Sesión' ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a href="<?= url('/login') ?>" class="btn btn-login">
                            Iniciar Sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>