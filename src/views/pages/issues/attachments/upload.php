<?php $this->layout('layouts/main'); ?>

<?php $this->start('title'); ?>
Attachments - Sistema de Issues
<?php $this->stop(); ?>

<?php $this->start('breadcrumb'); ?>
<?php $this->insert('layouts/components/private/breadcrumb', [
    'title' => 'Attachments',
    'description' => 'Formulario de subida de adjuntos',
    'items' => [
        ['name' => 'Dashboard', 'url' => url('/dashboard')],
        ['name' => 'Issues', 'url' => url('/dashboard/issues')],
        ['name' => 'Attachments', 'url' => null]
    ]
]); ?>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Attachments</h1>
            <p class="mt-1 text-sm text-gray-500">
                Formulario de subida de adjuntos
            </p>
        </div>
    </div>

    <!-- Contenido -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <div class="px-6 py-12 text-center">
            <div class="mx-auto h-12 w-12 text-gray-400">
                <i class="bi bi-paperclip text-4xl"></i>
            </div>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Attachments</h3>
            <p class="mt-1 text-sm text-gray-500">
                Formulario de subida de adjuntos
            </p>
        </div>
    </div>
</div>
<?php $this->stop(); ?>