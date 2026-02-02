# Sistema de Blog Laravel - Instrucciones de Ejecución

## 📋 Descripción del Sistema

Sistema de blog completo con:
- **Modelos**: User, Post, Comment
- **Relaciones**: 
  - User tiene muchos Posts
  - User tiene muchos Comments
  - Post pertenece a User
  - Post tiene muchos Comments
  - Comment pertenece a Post y User
- **Factories y Seeders**: Generación de datos realistas con Faker
- **Eager Loading**: Consultas optimizadas para evitar el problema N+1

## 🚀 Pasos para Ejecutar

### 1. Configurar Base de Datos MySQL

Edita el archivo `.env` y configura tu conexión MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_blog
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Crear la Base de Datos

Abre phpMyAdmin o MySQL Workbench y ejecuta:

```sql
CREATE DATABASE laravel_blog;
```

O desde la línea de comandos:

```bash
mysql -u root -p -e "CREATE DATABASE laravel_blog"
```

### 3. Ejecutar las Migraciones

```bash
php artisan migrate
```

Esto creará las tablas:
- users
- posts (con foreign key a users)
- comments (con foreign keys a posts y users)

### 4. Generar Datos de Prueba

```bash
php artisan db:seed
```

Esto generará:
- 10 usuarios
- Entre 2-5 posts por usuario (20-50 posts totales)
- Entre 3-8 comentarios por post (60-400 comentarios totales)

### 5. Iniciar el Servidor

```bash
php artisan serve
```

## 🌐 Rutas Disponibles

Una vez iniciado el servidor, visita:

- **http://localhost:8000/blog** - Lista de todos los posts con comentarios
- **http://localhost:8000/blog/stats** - Estadísticas del blog
- **http://localhost:8000/blog/post/1** - Detalle de un post específico
- **http://localhost:8000/blog/user/1** - Posts de un usuario específico

## 🔍 Características de Eager Loading

El sistema usa carga ansiosa (eager loading) para optimizar consultas:

### En BlogController.php:

1. **index()** - Todos los posts con comentarios y autores:
```php
Post::with(['user', 'comments.user'])->latest()->get()
```

2. **show($id)** - Post individual con relaciones:
```php
Post::with(['user', 'comments.user'])->findOrFail($id)
```

3. **userPosts($userId)** - Posts de usuario con comentarios:
```php
User::with(['posts.comments.user'])->findOrFail($userId)
```

4. **stats()** - Estadísticas con conteo de relaciones:
```php
User::withCount(['posts', 'comments'])->get()
Post::withCount('comments')->orderBy('comments_count', 'desc')->get()
```

## 📊 Estructura de Archivos Creados

```
app/
├── Http/Controllers/
│   └── BlogController.php
└── Models/
    ├── Post.php
    ├── Comment.php
    └── User.php (actualizado)

database/
├── factories/
│   ├── PostFactory.php
│   └── CommentFactory.php
├── migrations/
│   ├── 2024_01_01_000003_create_posts_table.php
│   └── 2024_01_01_000004_create_comments_table.php
└── seeders/
    └── DatabaseSeeder.php (actualizado)

resources/views/blog/
├── index.blade.php (lista de posts)
├── show.blade.php (detalle de post)
├── user-posts.blade.php (posts por usuario)
└── stats.blade.php (estadísticas)

routes/
└── web.php (actualizado con rutas del blog)
```

## 💡 Comandos Útiles

```bash
# Reiniciar base de datos y seeders
php artisan migrate:fresh --seed

# Ver rutas disponibles
php artisan route:list

# Limpiar caché
php artisan cache:clear
php artisan config:clear
```

## ✅ Verificación del Sistema

Para verificar que todo funciona correctamente:

1. Las migraciones deben ejecutarse sin errores
2. Los seeders deben generar datos en las 3 tablas
3. Las vistas deben mostrar posts con sus autores y comentarios
4. Las estadísticas deben mostrar conteos correctos
5. No debe haber errores de consultas N+1 (verificable en el log de queries)

## 🎯 Relaciones Implementadas

### User Model
- `hasMany(Post::class)` - Un usuario tiene muchos posts
- `hasMany(Comment::class)` - Un usuario tiene muchos comentarios

### Post Model
- `belongsTo(User::class)` - Un post pertenece a un usuario
- `hasMany(Comment::class)` - Un post tiene muchos comentarios

### Comment Model
- `belongsTo(Post::class)` - Un comentario pertenece a un post
- `belongsTo(User::class)` - Un comentario pertenece a un usuario
