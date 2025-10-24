<?php
$httpCode = 404;
$message = $message ?? 'La página que buscas no existe o ha sido movida.';
$appName = $appName ?? 'NovaSolutions';
$title = 'Página no encontrada';
?>

<?php $this->layout('layouts/error', [
    'httpCode' => $httpCode,
    'message' => $message,
    'appName' => $appName,
    'title' => $title
]); ?>