<?php 
$this->layout('layouts/error', [
    'httpCode' => $httpCode ?? 500,
    'message' => $message ?? 'Ha ocurrido un error inesperado. Por favor, intenta nuevamente más tarde.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => $title ?? 'Error'
]);
?>
