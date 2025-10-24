<?php

declare(strict_types=1);

namespace App\Http\Support;

use App\Http\Support\Collection;

/**
 * Clase Paginator avanzada para manejar la paginación de resultados
 * Incorpora funcionalidades del Paginate.php existente
 */
class Paginator
{
    /**
     * @var Collection Datos paginados
     */
    protected Collection $data;
    
    /**
     * @var int Página actual
     */
    protected int $currentPage;
    
    /**
     * @var int Elementos por página
     */
    protected int $perPage;
    
    /**
     * @var int Total de elementos
     */
    protected int $total;
    
    /**
     * @var int Última página
     */
    protected int $lastPage;
    
    /**
     * @var int Desde qué elemento
     */
    protected int $from;
    
    /**
     * @var int Hasta qué elemento
     */
    protected int $to;
    
    /**
     * @var string Ruta base para URLs
     */
    protected string $path;
    
    /**
     * @var array Parámetros de query
     */
    protected array $query = [];
    
    /**
     * @var string Fragmento de URL
     */
    protected ?string $fragment = null;
    
    /**
     * @var string Nombre del parámetro de página
     */
    protected string $pageName = 'page';
    
    /**
     * @var int Número de páginas a mostrar a cada lado
     */
    protected int $onEachSide = 3;
    
    /**
     * Constructor
     */
    public function __construct(array $paginationData)
    {
        $this->data = $paginationData['data'];
        $this->currentPage = $paginationData['current_page'];
        $this->perPage = $paginationData['per_page'];
        $this->total = $paginationData['total'];
        $this->lastPage = $paginationData['last_page'];
        $this->from = $paginationData['from'];
        $this->to = $paginationData['to'];
        
        // Configurar opciones avanzadas
        $this->path = $this->resolveCurrentPath();
        $this->pageName = 'page';
    }
    
    /**
     * Crear una instancia de paginación simple
     */
    public static function make($items, $total, $perPage, $currentPage = null, array $options = []): self
    {
        $items = is_array($items) ? Collection::make($items) : $items;
        $currentPage = $currentPage ?? self::resolveCurrentPage();
        
        $lastPage = (int) ceil($total / $perPage);
        $from = ($currentPage - 1) * $perPage + 1;
        $to = min($currentPage * $perPage, $total);
        
        return new self([
            'data' => $items,
            'current_page' => $currentPage,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
            'from' => $from,
            'to' => $to,
        ]);
    }
    
    /**
     * Obtiene los elementos de la página actual
     */
    public function items(): array
    {
        return $this->data->toArray();
    }
    
    /**
     * Obtiene el primer elemento
     */
    public function first()
    {
        return $this->data->first();
    }
    
    /**
     * Obtiene el último elemento
     */
    public function last()
    {
        return $this->data->last();
    }
    
    /**
     * Cuenta los elementos de la página actual
     */
    public function count(): int
    {
        return $this->data->count();
    }
    
    /**
     * Verifica si está vacío
     */
    public function isEmpty(): bool
    {
        return $this->data->isEmpty();
    }
    
    /**
     * Verifica si no está vacío
     */
    public function isNotEmpty(): bool
    {
        return $this->data->isNotEmpty();
    }
    
    /**
     * Obtiene el total de elementos
     */
    public function total(): int
    {
        return $this->total;
    }
    
    /**
     * Obtiene la página actual
     */
    public function currentPage(): int
    {
        return $this->currentPage;
    }
    
    /**
     * Obtiene la última página
     */
    public function lastPage(): int
    {
        return $this->lastPage;
    }
    
    /**
     * Obtiene los elementos por página
     */
    public function perPage(): int
    {
        return $this->perPage;
    }
    
    /**
     * Obtiene el primer elemento de la página
     */
    public function firstItem(): ?int
    {
        return $this->from;
    }
    
    /**
     * Obtiene el último elemento de la página
     */
    public function lastItem(): ?int
    {
        return $this->to;
    }
    
    /**
     * Verifica si hay más páginas
     */
    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }
    
    /**
     * Verifica si es la primera página
     */
    public function onFirstPage(): bool
    {
        return $this->currentPage === 1;
    }
    
    /**
     * Verifica si es la última página
     */
    public function onLastPage(): bool
    {
        return $this->currentPage === $this->lastPage;
    }
    
    /**
     * Verifica si hay páginas
     */
    public function hasPages(): bool
    {
        return $this->total > 0;
    }
    
    /**
     * Obtiene la URL de la página anterior
     */
    public function previousPageUrl(): ?string
    {
        if ($this->currentPage > 1) {
            return $this->url($this->currentPage - 1);
        }
        
        return null;
    }
    
    /**
     * Obtiene la URL de la página siguiente
     */
    public function nextPageUrl(): ?string
    {
        if ($this->hasMorePages()) {
            return $this->url($this->currentPage + 1);
        }
        
        return null;
    }
    
    /**
     * Genera URL para una página específica
     */
    public function url(int $page): string
    {
        if ($page <= 0 || $page > $this->lastPage) {
            return '#';
        }
        
        // Preservar parámetros de consulta existentes
        $query = $_GET;
        $query[$this->pageName] = $page;
        
        $url = $this->path;
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }
        
        if ($this->fragment) {
            $url .= '#' . $this->fragment;
        }
        
        return $url;
    }
    
    /**
     * Obtiene el rango de URLs
     */
    public function getUrlRange(int $start, int $end): array
    {
        $urls = [];
        for ($i = $start; $i <= $end; $i++) {
            $urls[$i] = $this->url($i);
        }
        return $urls;
    }
    
    /**
     * Agrega parámetros de query
     */
    public function appends($key, $value = null): self
    {
        if (is_array($key)) {
            $this->query = array_merge($this->query, $key);
        } else {
            $this->query[$key] = $value;
        }
        
        return $this;
    }
    
    /**
     * Establece fragmento de URL
     */
    public function fragment(string $fragment): self
    {
        $this->fragment = $fragment;
        return $this;
    }
    
    /**
     * Establece la ruta base
     */
    public function withPath(string $path): self
    {
        $this->path = $path;
        return $this;
    }
    
    /**
     * Establece el nombre del parámetro de página
     */
    public function setPageName(string $name): self
    {
        $this->pageName = $name;
        return $this;
    }
    
    /**
     * Genera HTML para los enlaces de paginación
     */
    public function render(): string
    {
        if (!$this->hasPages()) {
            return '';
        }
        
        return $this->getHtmlPagination();
    }
    
    /**
     * Alias para render()
     */
    public function links(): string
    {
        return $this->render();
    }
    
    /**
     * Convierte a array
     */
    public function toArray(): array
    {
        return [
            'data' => $this->data->toArray(),
            'current_page' => $this->currentPage,
            'per_page' => $this->perPage,
            'total' => $this->total,
            'last_page' => $this->lastPage,
            'from' => $this->from,
            'to' => $this->to,
            'has_pages' => $this->hasPages(),
            'has_more_pages' => $this->hasMorePages(),
            'previous_page_url' => $this->previousPageUrl(),
            'next_page_url' => $this->nextPageUrl(),
        ];
    }
    
    /**
     * Convierte a JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }
    
    /**
     * Método mágico para convertir a string
     */
    public function __toString(): string
    {
        return $this->render();
    }
    
    /**
     * Genera HTML de paginación con estilos creativos y modernos
     */
    protected function getHtmlPagination(): string
    {
        $html = '<div class="mt-8 mb-4">';
        $html .= '<div class="bg-white/30 backdrop-blur-md rounded-2xl shadow-sm border border-white/40">';
        $html .= '<div class="flex items-center justify-between px-8 py-6">';
        
        // Información de paginación con estilo mejorado
        $html .= '<div class="flex items-center space-x-2">';
        $html .= '<div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>';
        $html .= '<div class="text-sm font-medium text-gray-700">';
        $html .= 'Mostrando ';
        $html .= '<span class="font-bold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">' . $this->from . '</span>';
        $html .= ' a ';
        $html .= '<span class="font-bold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">' . $this->to . '</span>';
        $html .= ' de ';
        $html .= '<span class="font-bold text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">' . $this->total . '</span>';
        $html .= ' resultados';
        $html .= '</div>';
        $html .= '</div>';
        
        // Navegación con estilos creativos
        $html .= '<div class="flex items-center space-x-2">';
        
        // Botón anterior (siempre visible) con estilo glassmorphism
        $prevDisabled = $this->currentPage <= 1;
        $prevClass = $prevDisabled 
            ? 'px-4 py-2.5 text-sm font-semibold text-gray-400 bg-white/20 border border-white/30 rounded-xl cursor-not-allowed backdrop-blur-sm'
            : 'px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white/40 border border-white/50 rounded-xl hover:bg-white/60 hover:shadow-sm hover:scale-105 transition-all duration-300 backdrop-blur-sm';
        
        if ($prevDisabled) {
            $html .= '<span class="' . $prevClass . '">';
            $html .= '<i class="bi bi-chevron-left mr-2"></i>Anterior';
            $html .= '</span>';
        } else {
            $html .= '<a href="' . $this->previousPageUrl() . '" class="' . $prevClass . '">';
            $html .= '<i class="bi bi-chevron-left mr-2"></i>Anterior';
            $html .= '</a>';
        }
        
        // Números de página con estilo moderno
        $start = max(1, $this->currentPage - $this->onEachSide);
        $end = min($this->lastPage, $this->currentPage + $this->onEachSide);
        
        // Mostrar "..." al inicio si es necesario
        if ($start > 1) {
            $html .= '<a href="' . $this->url(1) . '" class="px-3 py-2 text-sm font-medium text-gray-600 bg-white/30 border border-gray-300 rounded-lg hover:bg-white/50 hover:shadow-sm transition-all duration-200 backdrop-blur-sm">1</a>';
            if ($start > 2) {
                $html .= '<span class="px-3 py-2 text-sm font-medium text-gray-400">⋯</span>';
            }
        }
        
        for ($page = $start; $page <= $end; $page++) {
            $active = $page === $this->currentPage;
            $activeClass = $active 
                ? 'text-white bg-gradient-to-r from-blue-500 to-indigo-600 border-blue-500 shadow-sm transform scale-105' 
                : 'text-gray-700 bg-white/30 border-gray-300 hover:bg-white/50 hover:shadow-sm hover:scale-105';
            
            $html .= '<a href="' . $this->url($page) . '" class="px-3 py-2 text-sm font-medium border rounded-lg transition-all duration-200 ' . $activeClass . '">';
            $html .= $page;
            $html .= '</a>';
        }
        
        // Mostrar "..." al final si es necesario
        if ($end < $this->lastPage) {
            if ($end < $this->lastPage - 1) {
                $html .= '<span class="px-3 py-2 text-sm font-medium text-gray-400">⋯</span>';
            }
            $html .= '<a href="' . $this->url($this->lastPage) . '" class="px-3 py-2 text-sm font-medium text-gray-600 bg-white/30 border border-gray-300 rounded-lg hover:bg-white/50 hover:shadow-sm transition-all duration-200 backdrop-blur-sm">' . $this->lastPage . '</a>';
        }
        
        // Botón siguiente (siempre visible) con estilo glassmorphism
        $nextDisabled = !$this->hasMorePages();
        $nextClass = $nextDisabled 
            ? 'px-4 py-2.5 text-sm font-semibold text-gray-400 bg-white/20 border border-white/30 rounded-xl cursor-not-allowed backdrop-blur-sm'
            : 'px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white/40 border border-white/50 rounded-xl hover:bg-white/60 hover:shadow-sm hover:scale-105 transition-all duration-300 backdrop-blur-sm';
        
        if ($nextDisabled) {
            $html .= '<span class="' . $nextClass . '">';
            $html .= 'Siguiente<i class="bi bi-chevron-right ml-2"></i>';
            $html .= '</span>';
        } else {
            $html .= '<a href="' . $this->nextPageUrl() . '" class="' . $nextClass . '">';
            $html .= 'Siguiente<i class="bi bi-chevron-right ml-2"></i>';
            $html .= '</a>';
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Resuelve la ruta actual
     */
    protected function resolveCurrentPath(): string
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($path, PHP_URL_PATH);
        return $path ?: '/';
    }
    
    /**
     * Resuelve la página actual
     */
    protected static function resolveCurrentPage(string $pageName = 'page'): int
    {
        if (isset($_GET[$pageName])) {
            $page = (int) $_GET[$pageName];
            return $page < 1 ? 1 : $page;
        }
        
        return 1;
    }
}
