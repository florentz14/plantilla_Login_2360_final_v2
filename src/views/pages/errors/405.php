<?php 
$this->layout('layouts/error', [
    'httpCode' => 405,
    'message' => $message ?? 'El método HTTP utilizado no está permitido para este recurso.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Método no permitido'
]);
?>
