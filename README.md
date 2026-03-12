# Task Manager App

Aplicación web de gestión de tareas desarrollada con Laravel.

Permite a los usuarios registrarse, iniciar sesión y administrar sus propias tareas con control de autorización mediante Policies.

---

## 🚀 Características

- Autenticación de usuarios
- CRUD completo de tareas
- Filtros por estado (completadas / pendientes)
- Búsqueda por título
- Dashboard con métricas
- Autorización con Policies
- Tests de autorización
- Paginación
- Interfaz con Tailwind CSS

---

## 🛠️ Tecnologías utilizadas

- PHP
- Laravel
- MySQL
- Tailwind CSS
- Vite
- PHPUnit

---

## ⚙️ Instalación

Clonar el repositorio:

```bash
git clone https://github.com/tuusuario/task-manager.git
cd task-manager
```

Instalar dependencias:

```bash
composer install
npm install
```

Configurar entorno:

```bash
cp .env.example .env
php artisan key:generate
```

Migraciones y servidor:

```bash
php artisan migrate
npm run dev
php artisan serve
```

---

## 🧪 Ejecutar tests

```bash
php artisan test
```

---

## 🔐 Seguridad

La aplicación utiliza Policies para asegurar que cada usuario solo pueda ver, editar y eliminar sus propias tareas.

---

## 🎯 Objetivo del proyecto

Proyecto desarrollado con fines educativos para reforzar conceptos de autenticación, autorización y buenas prácticas en Laravel.

---

Desarrollado por Moises.
