<?php

namespace App\Helpers;

/**
 * Helper para manejo de avatares de usuario
 */
class AvatarHelper
{
    /**
     * Obtiene la lista de avatares disponibles
     * 
     * @return array
     */
    public static function getAvailableAvatars(): array
    {
        $avatarsPath = __DIR__ . '/../../public/assets/avatars/index.php';
        
        if (file_exists($avatarsPath)) {
            return include $avatarsPath;
        }
        
        return [];
    }
    
    /**
     * Obtiene un avatar aleatorio
     * 
     * @return string|null
     */
    public static function getRandomAvatar(): ?string
    {
        $avatars = self::getAvailableAvatars();
        
        if (empty($avatars)) {
            return null;
        }
        
        $randomKey = array_rand($avatars);
        return $avatars[$randomKey]['url'];
    }
    
    /**
     * Obtiene avatares por género
     * 
     * @param string $gender
     * @return array
     */
    public static function getAvatarsByGender(string $gender): array
    {
        $avatars = self::getAvailableAvatars();
        
        return array_filter($avatars, function($avatar) use ($gender) {
            return $avatar['gender'] === $gender;
        });
    }
    
    /**
     * Obtiene avatares por estilo
     * 
     * @param string $style
     * @return array
     */
    public static function getAvatarsByStyle(string $style): array
    {
        $avatars = self::getAvailableAvatars();
        
        return array_filter($avatars, function($avatar) use ($style) {
            return $avatar['style'] === $style;
        });
    }
    
    /**
     * Genera HTML para un avatar
     * 
     * @param string $avatarUrl
     * @param array $attributes
     * @return string
     */
    public static function renderAvatar(string $avatarUrl, array $attributes = []): string
    {
        $defaultAttributes = [
            'class' => 'w-10 h-10 rounded-full border-2 border-gray-200',
            'alt' => 'Avatar',
            'loading' => 'lazy'
        ];
        
        $attributes = array_merge($defaultAttributes, $attributes);
        
        $attributeString = '';
        foreach ($attributes as $key => $value) {
            $attributeString .= " {$key}=\"{$value}\"";
        }
        
        return "<img src=\"{$avatarUrl}\"{$attributeString}>";
    }
    
    /**
     * Genera HTML para un avatar con fallback
     * 
     * @param string|null $avatarUrl
     * @param string $userName
     * @param array $attributes
     * @return string
     */
    public static function renderAvatarWithFallback(?string $avatarUrl, string $userName, array $attributes = []): string
    {
        if ($avatarUrl && file_exists(__DIR__ . '/../../public' . $avatarUrl)) {
            return self::renderAvatar($avatarUrl, $attributes);
        }
        
        // Fallback: Avatar con iniciales
        $initials = self::getInitials($userName);
        $bgColor = self::getAvatarColor($userName);
        
        $defaultAttributes = [
            'class' => 'w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold text-sm',
            'style' => "background-color: {$bgColor}"
        ];
        
        $attributes = array_merge($defaultAttributes, $attributes);
        
        $attributeString = '';
        foreach ($attributes as $key => $value) {
            $attributeString .= " {$key}=\"{$value}\"";
        }
        
        return "<div{$attributeString}>{$initials}</div>";
    }
    
    /**
     * Obtiene las iniciales de un nombre
     * 
     * @param string $name
     * @return string
     */
    private static function getInitials(string $name): string
    {
        $words = explode(' ', trim($name));
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        
        return substr($initials, 0, 2);
    }
    
    /**
     * Genera un color de fondo basado en el nombre
     * 
     * @param string $name
     * @return string
     */
    private static function getAvatarColor(string $name): string
    {
        $colors = [
            '#e74c3c', '#3498db', '#2ecc71', '#f39c12', '#9b59b6',
            '#1abc9c', '#34495e', '#e67e22', '#8e44ad', '#16a085'
        ];
        
        $hash = crc32($name);
        $index = abs($hash) % count($colors);
        
        return $colors[$index];
    }
    
    /**
     * Valida si un avatar existe
     * 
     * @param string $avatarUrl
     * @return bool
     */
    public static function avatarExists(string $avatarUrl): bool
    {
        $fullPath = __DIR__ . '/../../public' . $avatarUrl;
        return file_exists($fullPath);
    }
    
    /**
     * Obtiene información de un avatar específico
     * 
     * @param string $avatarName
     * @return array|null
     */
    public static function getAvatarInfo(string $avatarName): ?array
    {
        $avatars = self::getAvailableAvatars();
        
        return $avatars[$avatarName] ?? null;
    }
    
    /**
     * Obtiene el avatar de un usuario con fallback
     * 
     * @param mixed $user
     * @param array $attributes
     * @return string
     */
    public static function renderUserAvatar($user, array $attributes = []): string
    {
        if (is_array($user)) {
            $userName = $user['nombre'] ?? $user['name'] ?? 'Usuario';
            $userAvatar = $user['avatar'] ?? null;
        } elseif (is_object($user)) {
            $userName = $user->nombre ?? $user->name ?? 'Usuario';
            $userAvatar = $user->avatar ?? null;
        } else {
            $userName = 'Usuario';
            $userAvatar = null;
        }
        
        return self::renderAvatarWithFallback($userAvatar, $userName, $attributes);
    }
    
    /**
     * Genera un selector de avatares HTML
     * 
     * @param string $selectedAvatar
     * @param string $name
     * @param array $attributes
     * @return string
     */
    public static function renderAvatarSelector(string $selectedAvatar = '', string $name = 'avatar', array $attributes = []): string
    {
        $avatars = self::getAvailableAvatars();
        
        $defaultAttributes = [
            'class' => 'grid grid-cols-3 gap-4 p-4',
            'id' => 'avatar-selector'
        ];
        
        $attributes = array_merge($defaultAttributes, $attributes);
        
        $attributeString = '';
        foreach ($attributes as $key => $value) {
            $attributeString .= " {$key}=\"{$value}\"";
        }
        
        $html = "<div{$attributeString}>";
        
        foreach ($avatars as $avatar) {
            $isSelected = $selectedAvatar === $avatar['url'] ? 'ring-2 ring-blue-500' : '';
            
            $html .= "<label class=\"cursor-pointer\">";
            $html .= "<input type=\"radio\" name=\"{$name}\" value=\"{$avatar['url']}\" class=\"sr-only\"";
            $html .= $selectedAvatar === $avatar['url'] ? ' checked' : '';
            $html .= ">";
            $html .= "<div class=\"w-16 h-16 rounded-full border-2 border-gray-200 hover:border-blue-300 transition-colors {$isSelected}\">";
            $html .= "<img src=\"{$avatar['url']}\" alt=\"{$avatar['description']}\" class=\"w-full h-full rounded-full object-cover\">";
            $html .= "</div>";
            $html .= "<p class=\"text-xs text-center mt-1 text-gray-600\">" . substr($avatar['description'], 0, 15) . "...</p>";
            $html .= "</label>";
        }
        
        $html .= "</div>";
        
        return $html;
    }
    
    /**
     * Obtener la URL del avatar del usuario desde sesión o modelo
     * 
     * @param mixed $user Usuario (array de sesión o modelo User)
     * @return string URL del avatar
     */
    public static function getUserAvatarUrl($user): string
    {
        // Si es un array (sesión)
        if (is_array($user)) {
            $avatar = $user['avatar'] ?? null;
            $nombre = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '');
            $nombre = trim($nombre) ?: 'Usuario';
        } 
        // Si es un objeto (modelo)
        elseif (is_object($user)) {
            $avatar = $user->avatar ?? null;
            $nombre = ($user->nombre ?? '') . ' ' . ($user->apellido ?? '');
            $nombre = trim($nombre) ?: 'Usuario';
        } 
        // Fallback
        else {
            return self::getDefaultAvatarUrl('Usuario');
        }
        
        // Si tiene avatar
        if ($avatar) {
            // Si es URL completa
            if (filter_var($avatar, FILTER_VALIDATE_URL)) {
                return $avatar;
            }
            // Si ya es una ruta válida
            if (str_starts_with($avatar, '/')) {
                return $avatar;
            }
            // Si es solo un nombre de archivo
            return '/assets/avatars/' . $avatar;
        }
        
        // Si no tiene avatar, generar uno por defecto
        return self::getDefaultAvatarUrl($nombre);
    }
    
    /**
     * Generar URL de avatar por defecto con iniciales
     * 
     * @param string $nombre Nombre completo del usuario
     * @return string URL del avatar generado
     */
    public static function getDefaultAvatarUrl(string $nombre = 'Usuario'): string
    {
        // Generar iniciales
        $parts = explode(' ', trim($nombre));
        $initials = '';
        
        if (count($parts) >= 2) {
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        } elseif (count($parts) === 1 && !empty($parts[0])) {
            $initials = strtoupper(substr($parts[0], 0, 2));
        } else {
            $initials = 'U';
        }
        
        // Generar color basado en el nombre (para que sea consistente)
        $colors = ['3b82f6', '8b5cf6', 'ec4899', 'f59e0b', '10b981', '06b6d4', 'ef4444'];
        $colorIndex = abs(crc32($nombre)) % count($colors);
        $bgColor = $colors[$colorIndex];
        
        // Usar UI Avatars API
        return 'https://ui-avatars.com/api/?' . http_build_query([
            'name' => $initials,
            'background' => $bgColor,
            'color' => 'fff',
            'size' => 128,
            'bold' => true
        ]);
    }
}
