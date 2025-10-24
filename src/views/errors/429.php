<?php
$httpCode = 429;
$message = $message ?? 'Has realizado demasiadas solicitudes. Por favor, espera un momento antes de intentar nuevamente.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Demasiadas solicitudes';
$exception = $exception ?? null;
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title,
    'exception' => $exception
]); ?>
