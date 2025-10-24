<?php 
$this->layout('layouts/error', [
    'httpCode' => 400,
    'message' => $message ?? 'La solicitud no es válida. Por favor, verifica los datos enviados.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Solicitud incorrecta'
]);
?>
