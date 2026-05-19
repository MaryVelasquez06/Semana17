# Proyecto: Librería (Asignación)

Archivos añadidos para la actividad: migraciones, modelos Eloquent, controladores, rutas y componentes Vue.

Pasos para probar:

```bash
composer install
cp .env.example .env
php artisan key:generate
configurar .env con la base de datos
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
php artisan serve
```

Las rutas principales están en `routes/web.php` y la vista principal en `resources/views/home.blade.php`.
