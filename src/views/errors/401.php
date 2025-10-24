<?php
$httpCode = 401;
$message = $message ?? 'No tienes autorización para acceder a esta página. Por favor, inicia sesión.';
$appName = $appName ?? 'NovaSolutions';
$title = 'No autorizado';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>
