<?php 
$this->layout('layouts/error', [
    'httpCode' => 403,
    'message' => $message ?? 'No tienes permisos para acceder a este recurso. Contacta al administrador si necesitas acceso.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Acceso prohibido'
]);
?>
