<?php 
$this->layout('layouts/error', [
    'httpCode' => 419,
    'message' => $message ?? 'La página ha expirado debido a inactividad. Por favor, intenta nuevamente.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Página expirada'
]);
?>
