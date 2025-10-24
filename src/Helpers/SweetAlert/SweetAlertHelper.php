<?php

namespace App\Helpers\SweetAlert;

class SweetAlertHelper
{
    private string $type;
    private string $title;
    private string $message;
    private array $options;

    /**
     * Constructor de la clase
     */
    public function __construct()
    {
        $this->type = 'info';
        $this->title = '';
        $this->message = '';
        $this->options = [];
    }

    /**
     * Establece el tipo de alerta (success, error, warning, info, question)
     */
    public function setType(string $type): self
    {
        $validTypes = ['success', 'error', 'warning', 'info', 'question'];
        $this->type = in_array($type, $validTypes) ? $type : 'info';
        return $this;
    }

    /**
     * Establece el título de la alerta
     */
    public function setTitle(string $title): self
    {
        $this->title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        return $this;
    }

    /**
     * Establece el mensaje de la alerta
     */
    public function setMessage(string $message): self
    {
        $this->message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        return $this;
    }

    /**
     * Añade opciones adicionales para SweetAlert2
     */
    public function addOption(string $key, $value): self
    {
        $this->options[$key] = $value;
        return $this;
    }

    /**
     * Genera el código JavaScript para SweetAlert2
     */
    public function render(): string
    {
        $options = array_merge([
            'icon' => $this->type,
            'title' => $this->title,
            'text' => $this->message,
            'showConfirmButton' => true,
            'confirmButtonText' => 'OK'
        ], $this->options);

        $jsonOptions = json_encode($options, JSON_HEX_APOS | JSON_HEX_QUOT);

        return "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({$jsonOptions});
            });
        </script>";
    }

    /**
     * Método estático para mostrar una alerta de error rápidamente
     */
    public static function error(string $title, string $message): string
    {
        return (new self())
            ->setType('error')
            ->setTitle($title)
            ->setMessage($message)
            ->render();
    }

    /**
     * Método estático para mostrar una alerta de éxito rápidamente
     */
    public static function success(string $title, string $message): string
    {
        return (new self())
            ->setType('success')
            ->setTitle($title)
            ->setMessage($message)
            ->render();
    }

    /**
     * Método estático para mostrar una alerta de advertencia rápidamente
     */
    public static function warning(string $title, string $message): string
    {
        return (new self())
            ->setType('warning')
            ->setTitle($title)
            ->setMessage($message)
            ->render();
    }
}
?>