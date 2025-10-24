<?php 
$this->layout('layouts/error', [
    'httpCode' => 429,
    'message' => $message ?? 'Has excedido el límite de solicitudes permitidas. Por favor, espera un momento antes de intentar nuevamente.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Demasiadas solicitudes'
]);
?>
