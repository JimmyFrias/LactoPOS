# LactoPOS

Sistema de Punto de Venta (POS) para gestión de inventario, ventas y reabastecimiento.

## Tecnologías

- **Framework:** Laravel 8.x
- **PHP:** ^7.3|^8.0
- **Base de datos:** MySQL
- **Frontend:** Laravel Mix (Webpack)

## Características

- Gestión de productos y categorías
- Control de inventario y movimientos
- Registro de ventas con detalles
- Gestión de cajas registradoras
- Reabastecimiento de stock
- Reportes y exportación (Excel/PDF)
- Sistema de roles y permisos
- Registro de actividad (activity logs)

## Requisitos

- PHP >= 7.3
- Composer
- MySQL
- Node.js y NPM

## Instalación

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/JimmyFrias/LactoPOS.git
   cd LactoPOS
   ```

2. Instalar dependencias de PHP:
   ```bash
   composer install
   ```

3. Instalar dependencias de Node:
   ```bash
   npm install
   ```

4. Configurar el archivo de entorno:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. Configurar la base de datos en el archivo `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lactopos
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Ejecutar las migraciones y seeders:
   ```bash
   php artisan migrate --seed
   ```

7. Compilar assets:
   ```bash
   npm run dev
   ```

8. Iniciar el servidor:
   ```bash
   php artisan serve
   ```

## Licencia

MIT
