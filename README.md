# Biblioteca Laravel

Aplicación web de gestión de biblioteca desarrollada con Laravel, MySQL y Bootstrap 5.

El sistema permite administrar libros y préstamos mediante operaciones CRUD completas, relaciones entre tablas, procedimientos almacenados y exportación de información en formato CSV.

---

# Características

## Gestión de libros

- Listado paginado de libros
- Crear libros
- Editar libros
- Eliminar libros
- Visualizar detalle de libro
- Validaciones de formularios
- Exportación de historial por ISBN a CSV

## Gestión de préstamos

- Listado paginado de préstamos
- Crear préstamos
- Editar préstamos
- Eliminar préstamos
- Visualizar detalle de préstamo
- Relación entre usuarios y libros

## Base de datos

- Relaciones entre tablas
- Llaves foráneas
- Procedimientos almacenados (Stored Procedures)
- Consultas optimizadas
- Collation UTF8MB4

## Interfaz

- Diseño responsive con Bootstrap 5
- Alertas visuales
- Formularios estilizados
- Paginación personalizada
- Bloqueo de botones durante peticiones

---

# Tecnologías utilizadas

- PHP 8
- Laravel 12/13
- MySQL
- Bootstrap 5
- Blade
- HeidiSQL
- Laragon

---

# Estructura del proyecto

```bash
app/
database/
resources/views/
routes/
```

---

# Instalación del proyecto

## 1. Clonar repositorio

```bash
git clone https://github.com/TU_USUARIO/biblioteca-laravel.git
```

## 2. Entrar al proyecto

```bash
cd biblioteca-laravel
```

## 3. Instalar dependencias

```bash
composer install
```

## 4. Configurar variables de entorno

Copiar archivo `.env`

```bash
cp .env.example .env
```

## 5. Generar key

```bash
php artisan key:generate
```

---

# Configuración de base de datos

Crear una base de datos llamada:

```sql
biblioteca
```

Modificar `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=
```

---

# Importar scripts SQL

Importar los archivos ubicados en:

```bash
database/sql/
```

Archivos:

- Libros.sql
- Usuarios.sql
- Historial.sql
- procedures.sql

---

# Ejecutar proyecto

```bash
php artisan serve
```

Abrir en navegador:

```txt
http://127.0.0.1:8000
```

---

# Stored Procedures implementados

## Historial por ISBN

```sql
sp_historial_libro_por_isbn
```

Obtiene historial de préstamos de un libro utilizando el ISBN.

## Historial por matrícula

```sql
sp_historial_usuario_por_matricula
```

Obtiene historial de préstamos de un usuario utilizando matrícula.

---

# Funcionalidades extra

- Exportación CSV
- Validaciones backend
- Mensajes en español
- Prevención de doble submit
- Paginación Bootstrap
- Relaciones Eloquent

---

# Capturas

## Libros

- Listado de libros
- Crear libro
- Editar libro
- Detalle libro

## Préstamos

- Listado de préstamos
- Crear préstamo
- Editar préstamo
- Detalle préstamo

---

# Autor

Desarrollado por ValdezGonzalezGael