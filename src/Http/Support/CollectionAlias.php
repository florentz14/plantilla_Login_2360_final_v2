<?php

declare(strict_types=1);

/**
 * Alias para Collection personalizada
 * Este archivo permite usar nuestra Collection personalizada en lugar de Illuminate\Database\Eloquent\Collection
 */

// Asegurarse de que la clase Collection esté cargada
if (!class_exists('\App\Http\Support\Collection', false)) {
    require_once __DIR__ . '/Collection.php';
}

// Crear alias para la clase Collection solo si no existe
if (!class_exists('Illuminate\Database\Eloquent\Collection', false)) {
    class_alias('\App\Http\Support\Collection', 'Illuminate\Database\Eloquent\Collection');
}

// También crear alias directo para Collection si no existe
if (!class_exists('Collection', false)) {
    class_alias('\App\Http\Support\Collection', 'Collection');
}
