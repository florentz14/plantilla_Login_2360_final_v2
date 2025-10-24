# 🖼️ Avatares de Usuario

Esta carpeta contiene avatares de ejemplo para usuarios del sistema.

## 📋 Avatares Disponibles

| Archivo | Descripción | Género | Estilo |
|---------|-------------|--------|--------|
| `avatar-1.svg` | Avatar masculino - Estilo clásico | Masculino | Clásico |
| `avatar-2.svg` | Avatar femenino - Estilo moderno | Femenino | Moderno |
| `avatar-3.svg` | Avatar masculino - Estilo profesional | Masculino | Profesional |
| `avatar-4.svg` | Avatar femenino - Estilo elegante | Femenino | Elegante |
| `avatar-5.svg` | Avatar masculino - Estilo casual | Masculino | Casual |
| `avatar-6.svg` | Avatar femenino - Estilo creativo | Femenino | Creativo |

## 🎨 Características

- **Formato**: SVG (escalable)
- **Tamaño**: 100x100 píxeles
- **Colores**: Gradientes suaves y profesionales
- **Estilos**: Variedad de géneros y estilos
- **Optimización**: Archivos ligeros y rápidos de cargar

## 💻 Uso en el Sistema

### En PHP
```php
// Obtener lista de avatares
$avatars = include 'public/assets/avatars/index.php';

// Usar en vistas
echo '<img src="' . $avatars['avatar-1.svg']['url'] . '" alt="Avatar">';

// Filtrar por género
$maleAvatars = array_filter($avatars, function($avatar) {
    return $avatar['gender'] === 'male';
});
```

### En HTML
```html
<!-- Avatar directo -->
<img src="/assets/avatars/avatar-1.svg" alt="Avatar" class="w-10 h-10 rounded-full">

<!-- Con clases de Tailwind -->
<img src="/assets/avatars/avatar-2.svg" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-gray-200">
```

### En JavaScript
```javascript
// Cargar avatares dinámicamente
const avatars = [
    '/assets/avatars/avatar-1.svg',
    '/assets/avatars/avatar-2.svg',
    '/assets/avatars/avatar-3.svg'
];

// Seleccionar avatar aleatorio
const randomAvatar = avatars[Math.floor(Math.random() * avatars.length)];
```

## 🔧 Personalización

Los avatares están creados en formato SVG, lo que permite:

- **Escalado**: Sin pérdida de calidad
- **Colores**: Fácil modificación de colores
- **Tamaños**: Adaptables a cualquier dimensión
- **Estilos**: Personalizables con CSS

### Ejemplo de personalización CSS
```css
.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid #e5e7eb;
    transition: transform 0.2s ease;
}

.avatar:hover {
    transform: scale(1.1);
}
```

## 📁 Estructura de Archivos

```
public/assets/avatars/
├── avatar-1.svg      # Avatar masculino clásico
├── avatar-2.svg      # Avatar femenino moderno
├── avatar-3.svg      # Avatar masculino profesional
├── avatar-4.svg      # Avatar femenino elegante
├── avatar-5.svg      # Avatar masculino casual
├── avatar-6.svg      # Avatar femenino creativo
├── index.php         # Índice de avatares
└── README.md         # Este archivo
```

## 🚀 Próximos Pasos

1. **Integración**: Usar en perfiles de usuario
2. **Selección**: Permitir a usuarios elegir su avatar
3. **Subida**: Implementar subida de avatares personalizados
4. **Generación**: Crear más avatares automáticamente
5. **Optimización**: Convertir a formatos optimizados (WebP)

## 📝 Notas

- Todos los avatares son de dominio público
- Diseñados para ser inclusivos y diversos
- Optimizados para rendimiento web
- Compatibles con todos los navegadores modernos
