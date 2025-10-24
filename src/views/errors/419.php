<?php
$httpCode = 419;
$message = $message ?? 'Tu sesión ha expirado. Por favor, recarga la página e intenta nuevamente.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Página expirada';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>
