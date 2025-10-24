<?php
/**
 * Componente de alertas del sistema
 */
$type = $data['type'] ?? 'info';
$title = $data['title'] ?? '';
$message = $data['message'] ?? '';
$dismissible = $data['dismissible'] ?? true;
$icon = $data['icon'] ?? '';

// Configuración de colores por tipo
$alertConfig = [
    'success' => [
        'bg' => 'bg-green-50',
        'border' => 'border-green-200',
        'text' => 'text-green-800',
        'icon' => 'bi-check-circle-fill',
        'iconColor' => 'text-green-400'
    ],
    'error' => [
        'bg' => 'bg-red-50',
        'border' => 'border-red-200',
        'text' => 'text-red-800',
        'icon' => 'bi-exclamation-triangle-fill',
        'iconColor' => 'text-red-400'
    ],
    'warning' => [
        'bg' => 'bg-yellow-50',
        'border' => 'border-yellow-200',
        'text' => 'text-yellow-800',
        'icon' => 'bi-exclamation-triangle-fill',
        'iconColor' => 'text-yellow-400'
    ],
    'info' => [
        'bg' => 'bg-blue-50',
        'border' => 'border-blue-200',
        'text' => 'text-blue-800',
        'icon' => 'bi-info-circle-fill',
        'iconColor' => 'text-blue-400'
    ]
];

$config = $alertConfig[$type] ?? $alertConfig['info'];
$alertIcon = $icon ?: $config['icon'];
?>

<div class="rounded-lg border p-4 mb-4 <?= $config['bg'] ?> <?= $config['border'] ?> <?= $config['text'] ?>" 
     role="alert" 
     x-data="{ show: true }" 
     x-show="show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform scale-95"
     x-transition:enter-end="opacity-100 transform scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform scale-100"
     x-transition:leave-end="opacity-0 transform scale-95">
    
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="bi <?= $alertIcon ?> h-5 w-5 <?= $config['iconColor'] ?>"></i>
        </div>
        
        <div class="ml-3 flex-1">
            <?php if ($title): ?>
                <h3 class="text-sm font-medium mb-1">
                    <?= $this->e($title) ?>
                </h3>
            <?php endif; ?>
            
            <div class="text-sm">
                <?= $message ?>
            </div>
        </div>
        
        <?php if ($dismissible): ?>
            <div class="ml-auto pl-3">
                <div class="-mx-1.5 -my-1.5">
                    <button type="button" 
                            @click="show = false"
                            class="inline-flex rounded-md p-1.5 focus:outline-none focus:ring-2 focus:ring-offset-2 <?= $config['text'] ?> hover:opacity-75">
                        <span class="sr-only">Cerrar</span>
                        <i class="bi bi-x h-5 w-5"></i>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
