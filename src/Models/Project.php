<?php

namespace App\Models;

class Project extends Model
{
    protected string $table = 'projects';

    protected array $fillable = [
        'code',
        'slug',
        'name',
        'description',
        'owner_user_id',
        'created_by_user_id',
        'visibility',
        'status',
        'is_active',
        'start_date',
        'end_date',
        'archived_at',
        'deleted_at',
        'homepage_url',
        'repo_url',
        'avatar_url',
        'color_hex',
        'default_iteration_len_days',
        'settings_json',
        'metadata_json'
    ];

    protected array $casts = [
        'is_active' => 'boolean',
        'settings_json' => 'array',
        'metadata_json' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'archived_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected array $dates = [
        'created_at',
        'updated_at',
        'start_date',
        'end_date',
        'archived_at',
        'deleted_at'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Usuario propietario del proyecto
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    /**
     * Usuario que creó el proyecto
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Iteraciones/sprints del proyecto
     */
    public function iterations()
    {
        return $this->hasMany(Iteration::class);
    }

    /**
     * Issues/incidentes del proyecto
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Casos de prueba del proyecto
     */
    public function testCases()
    {
        return $this->hasMany(TestCase::class);
    }

    /**
     * Tareas del proyecto
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Comentarios del proyecto
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'target');
    }

    /**
     * Adjuntos del proyecto
     */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'target');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para proyectos activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }

    /**
     * Scope para proyectos por visibilidad
     */
    public function scopeVisible($query, $visibility = 'public')
    {
        return $query->where('visibility', $visibility);
    }

    /**
     * Scope para proyectos del usuario
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('owner_user_id', $userId);
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si el usuario es propietario
     */
    public function isOwner($userId)
    {
        return $this->owner_user_id == $userId;
    }

    /**
     * Verificar si el usuario puede acceder al proyecto
     */
    public function canAccess($userId)
    {
        if ($this->isOwner($userId)) {
            return true;
        }

        if ($this->visibility === 'public') {
            return true;
        }

        // Aquí se puede agregar lógica para miembros del equipo
        return false;
    }

    /**
     * Obtener estadísticas del proyecto
     */
    public function getStats()
    {
        return [
            'total_incidents' => $this->incidents()->count(),
            'open_incidents' => $this->incidents()->whereHas('status', function($q) {
                $q->whereIn('name', ['New', 'Assigned', 'In Progress']);
            })->count(),
            'closed_incidents' => $this->incidents()->whereHas('status', function($q) {
                $q->whereIn('name', ['Resolved', 'Closed']);
            })->count(),
            'total_tasks' => $this->tasks()->count(),
            'completed_tasks' => $this->tasks()->whereHas('status', function($q) {
                $q->where('is_closed', true);
            })->count(),
            'total_test_cases' => $this->testCases()->count(),
            'passed_test_cases' => $this->testCases()->whereHas('status', function($q) {
                $q->where('name', 'Passed');
            })->count()
        ];
    }

    /**
     * Obtener progreso del proyecto
     */
    public function getProgress()
    {
        $stats = $this->getStats();
        
        if ($stats['total_tasks'] == 0) {
            return 0;
        }

        return round(($stats['completed_tasks'] / $stats['total_tasks']) * 100, 2);
    }

    /**
     * Generar código único para el proyecto
     */
    public static function generateUniqueCode($prefix = 'PRJ')
    {
        do {
            $code = $prefix . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Generar slug único
     */
    public static function generateUniqueSlug($name)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        
        $originalSlug = $slug;
        $counter = 1;
        
        while (self::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
