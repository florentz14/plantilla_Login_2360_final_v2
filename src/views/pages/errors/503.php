<?php 
$this->layout('layouts/error', [
    'httpCode' => 503,
    'message' => $message ?? 'El servicio no está disponible temporalmente. Estamos trabajando para resolver el problema.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Servicio no disponible'
]);
?>
