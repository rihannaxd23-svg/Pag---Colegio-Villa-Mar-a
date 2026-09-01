# 🏫 Colegio Villa María — Plataforma Web Institucional

Plataforma web oficial para el **Colegio Villa María**, desarrollada con **Laravel**, **Blade**, **Tailwind CSS**, **MySQL** y **Vite**.

---

## 🚀 Tecnologías Utilizadas

- **Backend:** [Laravel 12.x](https://laravel.com/) (PHP 8.2+)
- **Frontend / Plantillas:** Blade Engine + HTML5 + JavaScript nativo
- **Estilos CSS:** [Tailwind CSS v4](https://tailwindcss.com/)
- **Bundler / Compilador:** [Vite 7.x](https://vitejs.dev/)
- **Base de Datos:** MySQL (compatible con phpMyAdmin / XAMPP)
- **Gestores de Paquetes:** Composer (PHP) y NPM (Node.js)

---

## 📋 Requisitos Previos

Asegúrate de contar con el siguiente entorno instalado:

- **PHP** >= 8.2 (con extensiones `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `curl`)
- **Composer** >= 2.x
- **Node.js** >= 18.x (recomendado v20.x o v24.x)
- **NPM** >= 9.x
- **MySQL / MariaDB** (XAMPP, WAMP o servicio independiente en puerto `3306`)

---

## 🛠️ Instalación y Configuración Paso a Paso

### 1. Clonar o acceder a la carpeta del proyecto
```bash
cd c:\xampp\htdocs\villa-Maria
```

### 2. Instalar dependencias de PHP (Composer)
```bash
composer install
```

### 3. Configuración del Entorno (.env)
Si no existe el archivo `.env`, crea una copia desde `.env.example`:
```bash
cp .env.example .env
```
Genera la clave de encriptación de la aplicación:
```bash
php artisan key:generate
```

### 4. Configuración de Base de Datos MySQL
En el archivo `.env`, configura los parámetros de tu servidor MySQL local:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=villa_maria
DB_USERNAME=root
DB_PASSWORD=
```
> **Nota:** La base de datos `villa_maria` debe estar creada en MySQL (a través de phpMyAdmin o consola).

Ejecuta las migraciones iniciales para preparar las tablas del sistema:
```bash
php artisan migrate
```

### 5. Enlace Simbólico de Almacenamiento (Obligatorio)
Crea el enlace simbólico de almacenamiento público para que las imágenes y archivos multimedia (logo institucional, escudo, fotos de docentes, infraestructura, sedes, noticias y eventos) se visualicen correctamente en el navegador:
```bash
php artisan storage:link
```

### 6. Instalar dependencias Frontend (NPM)
```bash
npm install
```

---

## 💻 Ejecución en Entorno de Desarrollo

Para trabajar en el proyecto necesitas dos terminales activas:

### Terminal 1: Servidor Backend (Laravel)
```bash
php artisan serve
```
El servidor backend estará disponible en: **`http://127.0.0.1:8000`**

### Terminal 2: Servidor de Assets con HMR (Vite)
```bash
npm run dev
```

### Para compilar assets para producción:
```bash
npm run build
```

---

## 🎨 Identidad Visual y Colores Institucionales

Configurados como tokens en `resources/css/app.css` y utilizables en Tailwind CSS:

| Color | Token Tailwind | Código Hex | Uso |
|---|---|---|---|
| 🔴 **Rojo Villa María** | `bg-vm-red`, `text-vm-red` | `#C8102E` | Botones de acción, llamadas de atención, bordes |
| 🔵 **Azul Villa María** | `bg-vm-blue`, `text-vm-blue` | `#002F6C` | Barra superior, títulos, identidad principal |
| ⚪ **Blanco / Neutros** | `bg-white`, `bg-slate-50` | `#FFFFFF` / `#F8FAFC` | Fondo de tarjetas, contenedores y layouts limpios |

---

## 📁 Estructura del Proyecto

```text
villa-Maria/
├── app/                  # Lógica de la aplicación, Modelos y Controladores
├── config/               # Configuraciones del framework
├── database/             # Migraciones, factories y seeders
├── public/               # Punto de entrada público (index.php) y assets compilados
├── resources/
│   ├── css/              # app.css con configuración de Tailwind CSS
│   ├── js/               # app.js y lógica frontend
│   └── views/            # Vistas y componentes Blade
│       ├── layouts/      # app.blade.php (Layout maestro)
│       ├── components/   # navbar, footer, button, card, section-title
│       ├── public/       # Vistas públicas del colegio (welcome, etc.)
│       └── admin/        # Directorio reservado para futuras vistas administrativas
├── routes/
│   └── web.php           # Rutas web de la aplicación
├── storage/              # Logs, sesiones y archivos generados
├── tests/                # Pruebas unitarias y funcionales (PHPUnit)
├── .env.example          # Plantilla segura de variables de entorno
├── package.json          # Dependencias Node.js y scripts Vite
├── vite.config.js        # Configuración de Vite y plugin Tailwind
└── README.md             # Documentación del proyecto
```

---

## 🔒 Control de Versiones y Seguridad

- El archivo `.env` está expresamente excluido de Git vía `.gitignore` para proteger credenciales y contraseñas.
- `/vendor` y `/node_modules` son gestionados localmente y nunca deben subirse al repositorio.

