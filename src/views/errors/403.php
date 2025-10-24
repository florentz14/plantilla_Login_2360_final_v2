<?php
$httpCode = 403;
$message = $message ?? 'No tienes permisos para acceder a esta página. Contacta al administrador si crees que esto es un error.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Acceso prohibido';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>
