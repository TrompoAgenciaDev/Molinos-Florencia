# Molinos Florencia

Sitio web oficial de Molinos Florencia S.A.

## Descripción

Sitio web corporativo desarrollado en PHP para Molinos Florencia, empresa familiar dedicada a la molienda de harina desde 1931.

## Características

- Sitio multidioma (Español, Inglés, Portugués)
- Catálogo de productos completo
- Sistema de cotización
- Formularios de contacto
- Sección para transportistas
- Recursos Humanos

## Tecnologías

- PHP
- HTML/CSS
- JavaScript
- PHPMailer

## Estructura del Proyecto

```
├── components/      # Componentes reutilizables
├── data/           # Datos de productos y contenido (multidioma)
├── layout/         # Layout principal
├── pages/          # Páginas del sitio
├── public/         # Archivos públicos (CSS, imágenes, JS)
└── utils/          # Utilidades y funciones
```

## Instalación

1. Clonar el repositorio
2. Configurar un servidor web (Apache/Nginx) o usar el servidor incorporado de PHP:
   ```bash
   php -S localhost:8000 router.php
   ```
3. Acceder a `http://localhost:8000`

## Configuración

- El archivo `index.php` detecta automáticamente si está en desarrollo local o producción
- Los datos de productos se encuentran en `data/data-{idioma}.php`
- Para desarrollo local, usar `router.php` en lugar de `.htaccess`

## Licencia

Propietario - Molinos Florencia S.A.

