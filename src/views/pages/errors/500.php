<?php 
$this->layout('layouts/error', [
    'httpCode' => 500,
    'message' => $message ?? 'Ha ocurrido un error interno del servidor. Nuestro equipo técnico ha sido notificado.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Error del servidor'
]);
?>
