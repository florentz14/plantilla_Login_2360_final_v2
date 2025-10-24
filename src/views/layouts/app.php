<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($title ?? 'NovaSolutions - Soluciones Tecnológicas') ?></title>
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= $this->asset('css/app.css') ?>">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= $this->asset('css/styles.css') ?>">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?= csrf_token() ?>">

    <!-- Styles de la plantilla -->
    <?= $this->section('styles') ?>
</head>
<body class="antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">
    <!-- Navbar -->
    <?php $this->insert('components::public/navbar') ?>
    
    <!-- Contenido principal -->
    <main class="flex-grow pt-16">
        <?= $this->section('content') ?>
    </main>
    
    <!-- Footer -->
    <?php $this->insert('components::public/footer') ?>
    
    <!-- Scripts de AOS - Comentado para usar versión compilada -->
    <!-- <script src="https://unpkg.com/aos@next/dist/aos.js"></script> -->

    <!-- Alpine.js compilado -->
    <script type="module" src="<?= $this->asset('js/alpine.js') ?>"></script>
    
    <!-- AOS Animation compilado - Debe cargarse antes que app.js -->
    <script type="module" src="<?= $this->asset('js/aos.js') ?>"></script>
    
    <!-- Scripts personalizados -->
    <script src="/assets/js/app.js"></script>
    <!-- Scripts de la plantilla -->
    <?= $this->section('scripts') ?>
</body>
</html>