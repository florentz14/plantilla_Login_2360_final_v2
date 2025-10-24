<?php 
$this->layout('layouts/error', [
    'httpCode' => 422,
    'message' => $message ?? 'Los datos enviados no son válidos. Por favor, revisa la información y vuelve a intentar.',
    'appName' => $appName ?? 'NovaSolutions',
    'title' => 'Datos inválidos'
]);
?>
