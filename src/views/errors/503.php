<?php
$httpCode = 503;
$message = $message ?? 'El servicio no está disponible temporalmente. Estamos trabajando para solucionarlo.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Servicio no disponible';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>
