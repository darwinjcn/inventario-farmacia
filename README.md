# 🏥 Sistema de Inventario para Farmacia

> **Versión:** 1.0.0 | **Estado:** En Desarrollo | **Lenguaje:** PHP (Laravel)

---

[Documentación](https://github.com/darwinjcn/inventario-farmacia/blob/main/docs/01.documento-final.pdf)  
[Licencia](https://github.com/darwinjcn/inventario-farmacia/blob/main/LICENSE)  
[Diagrama ERD](https://github.com/darwinjcn/inventario-farmacia/blob/main/sql/generar-DER-ERD-dbeaver.pdf)  
[Base de Datos](https://github.com/darwinjcn/inventario-farmacia/blob/main/sql/inventario_farmacia_db.sql)  
[Caso de Uso](https://github.com/darwinjcn/inventario-farmacia/tree/main/captures/diagrama-caso-de-uso)  
[Vistas del Sistema](https://github.com/darwinjcn/inventario-farmacia/tree/main/captures/vistas-del-sistema)  
[Diagrama BBDD](https://github.com/darwinjcn/inventario-farmacia/tree/main/captures/bbdd)

---

## 📋 Descripción General

**Inventario-Farmacia** es un sistema de gestión de inventario especializado para farmacias y droguerías. Desarrollado con **Laravel**, este sistema permite el control eficiente de medicamentos, proveedores, ventas y existencias en tiempo real.

### 🎯 Objetivo

Facilitar la administración de productos farmacéuticos, optimizando procesos de compra, venta y control de stock, con un enfoque en la trazabilidad y cumplimiento normativo.

---

## ✨ Características Principales


| Módulo                       | Descripción                                                                                                       |
| ---------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| **📦 Gestión de Productos**  | Registro, edición y eliminación de medicamentos con código de barras, lote, fecha de vencimiento y categorización |
| **📊 Control de Inventario** | Seguimiento de stock en tiempo real con alertas automáticas de productos próximos a vencer o con stock mínimo     |
| **💼 Proveedores**           | Gestión de información de proveedores, pedidos y facturas                                                         |
| **🛒 Ventas**                | Registro de ventas, generación de facturas y reportes de ventas diarias/semanales/mensuales                       |
| **📈 Reportes**              | Generación de reportes detallados en PDF/Excel (inventario, ventas, productos vencidos, etc.)                     |
| **👥 Usuarios**              | Sistema de autenticación con roles y permisos (Administrador, Farmacéutico, Vendedor)                             |
| **🔍 Búsqueda Avanzada**     | Filtros por nombre, laboratorio, categoría, lote o fecha de vencimiento                                           |
| **📱 Responsivo**            | Interfaz adaptable a dispositivos móviles y de escritorio                                                         |


---

## 📚 Documentación

- [**Documento Final**](https://github.com/darwinjcn/inventario-farmacia/blob/main/docs/01.documento-final.pdf) - Documentación completa del proyecto

---

## 🖼️ Diagramas

### 🔗 Diagramas de Caso de Uso

- [**Diagrama HTML**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/diagrama-caso-de-uso/caso-uso-farmacia.html) - Versión interactiva
- [**Diagrama JPG**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/diagrama-caso-de-uso/caso-uso-farmacia.jpg) - Versión en imagen

### 🗃️ Diagramas de Base de Datos

- [**Diagrama ERD (DBeaver)**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/bbdd/diagrama-erd-inventario_farmacia_bbdd.png) - Diagrama Entidad-Relación
- [**Vista phpMyAdmin**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/bbdd/vista-phpmyadmin.png) - Captura de la estructura en phpMyAdmin

---

## 🖥️ Vistas del Sistema


| #   | Vista                                                                                                                                                         | Descripción                                          |
| --- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------- |
| 1   | [**Pantalla Principal**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/01.pantalla-principal.png)                    | Dashboard con resumen de inventario y estadísticas   |
| 2   | [**Listado de Medicamentos**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/02.listado-medicamentos.png)             | Lista completa de todos los medicamentos registrados |
| 3   | [**Listado de Laboratorios**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/03.listado-laboratorios.png)             | Gestión de laboratorios farmacéuticos                |
| 4   | [**Listado de Categorías**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/04.listado-categorias.png)                 | Clasificación de medicamentos por categorías         |
| 5   | [**Listado de Proveedores**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/05.listado-proveedores.png)               | Información de todos los proveedores                 |
| 6   | [**Historial de Movimientos**](https://github.com/darwinjcn/inventario-farmacia/blob/main/captures/vistas-del-sistema/06.historial-movimiento-inventario.png) | Registro de todas las transacciones de inventario    |


---

## 🗃️ Base de Datos

### 📄 Scripts SQL

- [**Script de Base de Datos**](https://github.com/darwinjcn/inventario-farmacia/blob/main/sql/inventario_farmacia_db.sql) - Script SQL para crear la base de datos completa
- [**Diagrama ERD (DBeaver)**](https://github.com/darwinjcn/inventario-farmacia/blob/main/sql/generar-DER-ERD-dbeaver.pdf) - Documento PDF con el diagrama Entidad-Relación detallado

---

## 🛠 Tecnologías Utilizadas


| Tecnología    | Versión | Uso                     |
| ------------- | ------- | ----------------------- |
| **PHP**       | 8.1+    | Lenguaje principal      |
| **Laravel**   | 10.x    | Framework backend       |
| **MySQL**     | 8.0+    | Base de datos           |
| **Bootstrap** | 5.x     | Framework CSS           |
| **Vite**      | 4.x     | Bundler de assets       |
| **Livewire**  | 3.x     | Componentes reactivos   |
| **Alpine.js** | 3.x     | Interactividad frontend |


---

## 🚀 Requisitos Previos

Antes de comenzar, asegúrate de tener instalado:

- **PHP** ≥ 8.1
- **Composer** ≥ 2.5
- **Node.js** ≥ 18.x
- **MySQL** ≥ 8.0
- **Git**
- Extensiones PHP: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`

---

## 📥 Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/darwinjcn/inventario-farmacia.git
cd inventario-farmacia
```

### 2. Instalar Dependencias

```bash
# Dependencias PHP (Backend)
composer install --no-dev --optimize-autoloader

# Dependencias Node.js (Frontend)
npm install
```

### 3. Configurar Variables de Entorno

Copia el archivo `.env.example` y renómbralo a `.env`:

```bash
cp .env.example .env
```

Edita el archivo `.env` con tus configuraciones:

```env
APP_NAME="Inventario Farmacia"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario_farmacia
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 5. Configurar Base de Datos

Crea la base de datos en MySQL:

```sql
CREATE DATABASE inventario_farmacia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ejecuta las migraciones y seeders:

```bash
php artisan migrate --seed
```

> **Nota:** También puedes importar directamente el script SQL desde [inventario\_farmacia\_db.sql](https://github.com/darwinjcn/inventario-farmacia/blob/main/sql/inventario_farmacia_db.sql)

### 6. Compilar Assets

```bash
npm run build
```

Para desarrollo (con hot reload):

```bash
npm run dev
```

### 7. Iniciar el Servidor

```bash
php artisan serve
```

Abre tu navegador en: [http://localhost:8000](http://localhost:8000)

---

## 🔧 Configuración Adicional

### Configuración de Almacenamiento (Storage)

Crea un enlace simbólico para el almacenamiento de archivos:

```bash
php artisan storage:link
```

### Configuración de Correo

Para pruebas locales, se recomienda usar **Mailpit**:

1. Descarga Mailpit: [https://mailpit.axllent.org/](https://mailpit.axllent.org/)
2. Configura en `.env`:
  ```env
   MAIL_MAILER=smtp
   MAIL_HOST=127.0.0.1
   MAIL_PORT=1025
  ```

### Configuración de Queues (Colas)

Para procesamiento en segundo plano (ej: envío de correos masivos):

```bash
php artisan queue:work
```

---

## 📁 Estructura del Proyecto

```
inventario-farmacia/
├── app/
│   ├── Models/           # Modelos Eloquent (Producto, Proveedor, Venta, etc.)
│   ├── Http/
│   │   ├── Controllers/  # Controladores
│   │   └── Requests/     # Form Requests (validaciones)
│   ├── Services/         # Lógica de negocio
│   ├── Repositories/     # Patrones Repository
│   └── ...
├── database/
│   ├── migrations/       # Migraciones de base de datos
│   ├── seeders/          # Seeders (datos iniciales)
│   └── factories/        # Factories (datos de prueba)
├── resources/
│   ├── views/            # Vistas Blade
│   ├── lang/             # Traducciones
│   └── js/               # Componentes JavaScript
├── routes/
│   ├── web.php           # Rutas web
│   └── api.php           # Rutas API (si aplica)
├── public/               # Archivos públicos
├── storage/              # Almacenamiento (logs, uploads, etc.)
├── tests/                # Pruebas automatizadas
├── config/               # Configuraciones de la aplicación
├── docs/                 # Documentación del proyecto
│   └── 01.documento-final.pdf
├── captures/             # Capturas y diagramas
│   ├── bbdd/             # Diagramas de base de datos
│   │   ├── diagrama-erd-inventario_farmacia_bbdd.png
│   │   └── vista-phpmyadmin.png
│   ├── diagrama-caso-de-uso/  # Diagramas de caso de uso
│   │   ├── caso-uso-farmacia.html
│   │   └── caso-uso-farmacia.jpg
│   └── vistas-del-sistema/    # Capturas de vistas
│       ├── 01.pantalla-principal.png
│       ├── 02.listado-medicamentos.png
│       ├── 03.listado-laboratorios.png
│       ├── 04.listado-categorias.png
│       ├── 05.listado-proveedores.png
│       └── 06.historial-movimiento-inventario.png
├── sql/                  # Scripts de base de datos
│   ├── generar-DER-ERD-dbeaver.pdf
│   └── inventario_farmacia_db.sql
└── ...
```

---

## 🎯 Uso del Sistema

### Acceso al Sistema

1. **Usuario Administrador** (creado por el seeder):
  - **Correo:** [admin@farmacia.com](mailto:admin@farmacia.com)
  - **Contraseña:** password
2. **Iniciar sesión:** [http://localhost:8000/login](http://localhost:8000/login)

### Flujos Principales

#### 📥 Registrar un Nuevo Producto

1. Navega a **Productos → Agregar Producto**
2. Completa el formulario:
  - Nombre del medicamento
  - Código de barras (opcional)
  - Laboratorio
  - Categoría (Antibiótico, Analgésico, etc.)
  - Presentación (Tabletas, Jarabe, Inyectable, etc.)
  - Concentración
  - Precio de compra
  - Precio de venta
  - Stock inicial
  - Stock mínimo (para alertas)
  - Fecha de vencimiento
  - Proveedor
3. Guarda el producto

#### 📤 Registrar una Venta

1. Navega a **Ventas → Nueva Venta**
2. Selecciona el cliente (opcional)
3. Busca y agrega productos al carrito
4. Ajusta cantidades si es necesario
5. Aplica descuentos (si aplica)
6. Finaliza la venta (genera factura automáticamente)

#### 📊 Generar Reportes

1. Navega a **Reportes**
2. Selecciona el tipo de reporte:
  - Inventario actual
  - Ventas por período
  - Productos próximos a vencer
  - Productos con stock mínimo
  - Compras a proveedores
3. Filtra por fechas o categorías
4. Exporta a PDF o Excel

---

## 🔌 API Endpoints (Opcional)

Si el sistema incluye una API REST:


| Endpoint             | Método    | Descripción                    |
| -------------------- | --------- | ------------------------------ |
| `/api/products`      | GET       | Listar todos los productos     |
| `/api/products`      | POST      | Crear un nuevo producto        |
| `/api/products/{id}` | GET       | Obtener un producto específico |
| `/api/products/{id}` | PUT/PATCH | Actualizar un producto         |
| `/api/products/{id}` | DELETE    | Eliminar un producto           |
| `/api/sales`         | GET       | Listar todas las ventas        |
| `/api/sales`         | POST      | Registrar una nueva venta      |
| `/api/providers`     | GET       | Listar todos los proveedores   |


---

## 🧪 Ejecutar Pruebas

```bash
# Ejecutar todas las pruebas
php artisan test

# Ejecutar pruebas de un archivo específico
php artisan test tests/Feature/ProductTest.php

# Con cobertura de código
php artisan test --coverage
```

---

## 🐛 Solución de Problemas

### Problemas Comunes


| Problema                                 | Solución                                                                   |
| ---------------------------------------- | -------------------------------------------------------------------------- |
| **Error de conexión a la base de datos** | Verifica las credenciales en `.env` y que el servicio MySQL esté activo    |
| **Migraciones fallidas**                 | Ejecuta `php artisan migrate:fresh --seed` para reiniciar la base de datos |
| **Assets no se cargan**                  | Ejecuta `npm run build` y verifica que el servidor de Vite esté corriendo  |
| **Error 500 en producción**              | Revisa los logs en `storage/logs/laravel.log`                              |
| **Problemas de permisos**                | Ejecuta `chmod -R 775 storage bootstrap/cache`                             |


### Depuración

- **Modo debug:** Asegúrate de que `APP_DEBUG=true` en `.env`
- **Logs:** `storage/logs/laravel.log`
- **Tinker:** Usa `php artisan tinker` para ejecutar código PHP interactivo

---

## 📝 Contribución

¡Las contribuciones son bienvenidas! Para contribuir:

1. **Fork** el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/nueva-caracteristica`)
3. **Commit** tus cambios (`git commit -m 'Añade nueva característica'`)
4. **Push** a la rama (`git push origin feature/nueva-caracteristica`)
5. Abre un **Pull Request**

### Estándares de Código

- **PHP:** PSR-12
- **JavaScript:** ESLint (configuración por defecto de Laravel)
- **Commits:** Convencional Commits (feat, fix, docs, etc.)

---

## 📜 Licencia

Este proyecto está licenciado bajo la **Licencia MIT**. Consulta el archivo [LICENSE](https://github.com/darwinjcn/inventario-farmacia/blob/main/LICENSE) para más detalles.

---

## 📞 Contacto


| Tipo         | Información                                                             |
| ------------ | ----------------------------------------------------------------------- |
| **Autor**    | Darwin Colmenares                                                       |
| **GitHub**   | [@darwinjcn](https://github.com/darwinjcn)                              |
| **Correo**   | [darwin.colmenares@example.com](mailto:darwin.colmenares@example.com)   |
| **Proyecto** | [inventario-farmacia](https://github.com/darwinjcn/inventario-farmacia) |


---

> **Nota:** Este proyecto está en constante evolución. ¡Siéntete libre de reportar errores o sugerir mejoras!