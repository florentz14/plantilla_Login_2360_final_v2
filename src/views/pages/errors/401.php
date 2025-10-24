<?php 
$this->layout('layouts/error', [
    'httpCode' => 401,
    'message' => $message ?? 'No tienes autorización para acceder a este recurso. Por favor, inicia sesión.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'No autorizado'
]);
?>
