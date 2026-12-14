# SiMEP en Laravel

Aplicación Laravel para consultar proyectos de SiMEP y registrar sus avances. Esta copia conserva la aplicación PHP original por separado y trabaja sobre una base de desarrollo independiente.

## Requisitos

- PHP 8.3 o superior con `pdo_mysql`, `fileinfo` y `mbstring`.
- Composer.
- Node.js y npm para compilar los recursos de Vite.
- MySQL compatible con la copia local de la base legacy de SiMEP.

## Preparación local

1. Instalar dependencias:

   ```powershell
   composer install
   npm install
   npm run build
   ```

2. Crear `.env` solo si todavía no existe y generar la clave:

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

3. En `.env`, configurar una base local **separada** que contenga una copia de las tablas y datos legacy necesarios. No apuntar a la base original ni a producción.

4. Iniciar la aplicación:

   ```powershell
   php artisan serve
   ```

   La pantalla de acceso está en `http://127.0.0.1:8000/login`.

El ejemplo utiliza MySQL local en el puerto `3307` y una base llamada `simep_dev_local`; ajustar host, puerto, usuario y nombre según el entorno local. La sesión, caché y cola usan drivers que no requieren tablas Laravel auxiliares.

## Base legacy y seguridad de datos

SiMEP consulta y actualiza las tablas legacy existentes. No ejecutar `php artisan migrate`, `migrate:fresh`, `db:wipe` ni seeders contra una base legacy: el proyecto no necesita migraciones Laravel para sus tablas de negocio. Los scripts de instalación de Composer no ejecutan migraciones automáticamente.

Las pruebas de integración usan registros existentes y transacciones para revertir sus cambios. Ejecutarlas únicamente con la copia local de desarrollo configurada en `.env`, nunca contra la base original.

Las contraseñas planas heredadas se aceptan durante el acceso y se convierten a hash Laravel al iniciar sesión. Los nuevos archivos de verificación se almacenan en el disco privado de Laravel y se descargan mediante una ruta autenticada. Algunos registros históricos apuntan a adjuntos cuyos archivos físicos no estaban disponibles en la copia original.

## Organización

- `app/Http/Controllers`: endpoints y coordinación de las pantallas.
- `app/Http/Requests`: validación y autorización de solicitudes.
- `app/Models`: modelos para las tablas que usa Eloquent.
- `app/Support`: acceso a proyectos y valores compartidos del dominio.
- `resources/views`: vistas Blade y layout compartido.
- `public/css`, `public/js`, `public/fonts` y `public/images`: recursos institucionales servidos localmente.
- `tests/Feature`: cobertura de autenticación, permisos y flujos de avances.

Las rutas web tienen nombres y middleware explícitos. El acceso a cada proyecto se verifica además de los roles de sesión; el rol de solo lectura no puede crear ni eliminar avances.

## Pruebas

```powershell
php artisan test
```

Las pruebas de integración requieren que `.env` apunte a la base de desarrollo independiente con los datos legacy esperados.
