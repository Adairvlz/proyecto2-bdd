# Proyecto 3 - Base de Datos | Celtics Store

Este proyecto es una aplicación web full stack enfocada en la gestión de una tienda temática de los Boston Celtics. En esta rama (**`proyecto-3`**), se ha extendido el sistema desarrollado en el Proyecto 2 introduciendo funcionalidades avanzadas de administración de bases de datos, tales como:
- **Roles en el DBMS** para control de accesos a nivel de base de datos.
- **Procedimientos Almacenados (Stored Procedures)** para la ejecución de lógica transaccional.
- **Mapeo ORM (Eloquent)** en el backend de Laravel.
- **Control de Acceso basado en Roles (RBAC)** en la interfaz de usuario.

---

## 🛠️ Tecnologías Utilizadas

- **Frontend:** React + Vite (Javascript)
- **Backend:** Laravel (PHP) + Eloquent ORM
- **Base de Datos:** PostgreSQL 16
- **Contenedores:** Docker + Docker Compose

---

## 🌟 Novedades e Implementaciones (Proyecto 3)

### 1. Roles del DBMS (`database/roles.sql`)
Se implementó un esquema de seguridad directamente en PostgreSQL con los siguientes roles y privilegios:
*   `rol_admin`: Acceso completo a todas las tablas y secuencias.
*   `rol_vendedor`: Puede ver productos/categorías/proveedores, crear/editar clientes, y registrar ventas.
*   `rol_bodega`: Puede ver/actualizar productos, e ingresar movimientos en el inventario.
*   `rol_reportes`: Permisos exclusivos de solo lectura (`SELECT`) en las tablas de negocio.
*   `rol_cliente`: Solo lectura sobre el catálogo de productos y categorías.
*   `proy3`: Usuario principal del sistema con privilegios de administrador (`rol_admin`).

### 2. Procedimientos Almacenados (`database/procedures.sql`)
Se migraron procesos de negocio clave hacia funciones y procedimientos almacenados en PL/pgSQL:
*   `sp_crear_cliente`: Registro formal de clientes.
*   `sp_crear_producto`: Inserción controlada de nuevos productos.
*   `sp_actualizar_stock`: Modificación del inventario y registro del movimiento (Entrada/Salida) en la tabla histórica.
*   `sp_registrar_venta`: Controla de forma segura el flujo de ventas mediante transacciones, validando la existencia de stock suficiente, calculando subtotal, IVA (12%) e ingresando registros en `ventas`, `detalle_ventas` y movimientos de inventario de forma atómica.
*   `sp_reporte_productos_mas_vendidos`: Retorna el listado ordenado de productos con mayor volumen de venta.

### 3. Backend - Laravel API REST
Las rutas expuestas en `backend/routes/api.php` consumen tanto el ORM Eloquent como los procedimientos almacenados de Postgres:
*   **CRUDs mediante ORM (Eloquent):**
    *   `GET/POST/PUT/DELETE /api/productos`
    *   `GET/POST/PUT/DELETE /api/clientes`
*   **Ejecución de Stored Procedures:**
    *   `POST /api/sp/clientes` -> Ejecuta `sp_crear_cliente`
    *   `POST /api/sp/productos` -> Ejecuta `sp_crear_producto`
    *   `POST /api/sp/stock` -> Ejecuta `sp_actualizar_stock`
    *   `POST /api/sp/ventas` -> Ejecuta `sp_registrar_venta`
    *   `GET /api/reportes/productos-mas-vendidos` -> Ejecuta `sp_reporte_productos_mas_vendidos`
*   **Autenticación:**
    *   `POST /api/login` -> Valida credenciales e identifica el rol asignado al usuario.

### 4. Control de Acceso en Frontend (React)
La interfaz de administración solicita inicio de sesión mediante un formulario dedicado. Según el rol devuelto por la base de datos, las pestañas superiores se habilitan dinámicamente:
*   **ADMIN:** Acceso completo a Dashboard, Productos, Clientes y Reportes.
*   **EMPLEADO:** Acceso limitado a Dashboard, Productos y Clientes.

---

## 🗂️ Estructura del Proyecto

```text
/backend
    ├─ app/Models/       <-- Modelos Eloquent (Producto, Cliente, Venta)
    └─ routes/api.php    <-- Rutas API y controladores en línea

/frontend
    ├─ src/context/      <-- AuthContext para manejo de sesiones
    ├─ src/pages/        <-- Componentes de vista (Login, Dashboard, Productos, Clientes, Reportes)
    └─ src/App.jsx       <-- Router y control de accesos por Rol

/database
    ├─ schema.sql        <-- Definición de tablas base
    ├─ seed.sql          <-- Carga de datos de prueba
    ├─ roles.sql         <-- Configuración de roles PostgreSQL
    └─ procedures.sql    <-- Definición de procedimientos almacenados y funciones
```

---

## 🚀 Instalación y Ejecución Local (con Docker)

### 1. Clonar el repositorio y acceder a la rama
Asegúrate de estar en la rama correspondiente a este proyecto:
```bash
git clone https://github.com/Adairvlz/proyecto2-bdd
cd proyecto2-bdd
git checkout proyecto-3
```

### 2. Configurar el archivo `.env` del Backend
Entra en la carpeta del backend, copia el archivo de ejemplo y asegúrate de configurar los valores de base de datos correctos para esta versión (`proy3` como usuario):

```bash
cd backend
cp .env.example .env
```

Edita el `.env` asegurando que tenga las siguientes credenciales:
```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=celtics_store
DB_USERNAME=proy3
DB_PASSWORD=secret
```
*Vuelve a la raíz del proyecto al terminar.*
```bash
cd ..
```

### 3. Levantar los contenedores de Docker
Ejecuta la orquestación. Los archivos SQL de inicialización en `database/` se montarán y ejecutarán de forma ordenada en la base de datos al levantar por primera vez.

```bash
docker compose up -d
```
> [!NOTE]
> Esto levantará la base de datos PostgreSQL, instalará las dependencias de Node.js en el frontend, compilará el servidor de desarrollo y configurará el entorno backend.

### 4. Completar configuración inicial de Laravel
Una vez que el contenedor del backend esté listo, ejecuta las siguientes tareas:

Instalar dependencias de PHP con Composer:
```bash
docker compose exec backend composer install
```

Generar la clave de la aplicación Laravel:
```bash
docker compose exec backend php artisan key:generate
```

---

## 🌐 Acceso a los Servicios Locales

*   **Frontend (React + Vite):** [http://localhost:5173](http://localhost:5173)
*   **Backend (Laravel API):** [http://localhost:8000](http://localhost:8000)
*   **Base de Datos (PostgreSQL):**
    *   **Host:** `localhost`
    *   **Puerto:** `5433` (mapeado desde el 5432 del contenedor)
    *   **Usuario:** `proy3`
    *   **Contraseña:** `secret`
    *   **Base de Datos:** `celtics_store`

---

## 🔑 Credenciales de Prueba

Puedes probar las restricciones de rol en la interfaz web utilizando los siguientes usuarios de prueba:

*   **Rol Administrador (ADMIN):**
    *   **Correo:** `admin1@celtics.com`
    *   **Contraseña:** `123`
    *   *(Acceso a Dashboard, Productos, Clientes y Reportes)*

*   **Rol Empleado (EMPLEADO):**
    *   **Correo:** `emp1@celtics.com`
    *   **Contraseña:** `123`
    *   *(Acceso limitado a Dashboard, Productos y Clientes. La pestaña "Reportes" no se muestra)*
