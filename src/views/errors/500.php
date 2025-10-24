<?php
$httpCode = 500;
$message = $message ?? 'Ha ocurrido un error inesperado. Por favor, intenta nuevamente más tarde.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Error del servidor';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>