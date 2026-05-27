# Sistema de Evaluación Escolar y Gestión Cultural

Plataforma web desarrollada en **Laravel** diseñada para gestionar encuestas de evaluación docente y administrar eventos culturales de la institución. Permite a los estudiantes interactuar de manera sencilla con el sistema para calificar a sus maestros, mientras provee a la administración de herramientas robustas de análisis y reportes.

---

## 🎥 Demostración del Sistema

Puedes ver un recorrido en video mostrando el funcionamiento principal del sistema (panel de administración, encuestas de estudiantes y eventos culturales) en el siguiente enlace:

👉 **[Ver demostración en Loom](https://www.loom.com/share/6b631d12939543b99101a98525d8aa3e)**

---

## Características Principales

*   **Gestión de Usuarios y Roles:** 
    *   `Admin`: Acceso total al panel de control, CRUD de maestros, CRUD de eventos culturales, visualización de métricas y descarga de reportes.
    *   `Student`: Interfaz simplificada con **Simple Login** (acceso rápido con solo el nombre). Pueden ver perfiles de maestros y enviar encuestas.
*   **Sistema de Evaluación Docente:**
    *   Calificación rápida (1 a 5 estrellas) con comentarios.
    *   Encuestas detalladas (dinamismo, claridad, atención administrativa).
*   **Gamificación y Recompensas:** El sistema detecta automáticamente a los primeros alumnos en completar encuestas en ciertos lapsos de tiempo y les otorga "Premios" virtuales.
*   **Panel de Administración (Dashboard):**
    *   Visualización de promedios mediante gráficas interactivas.
    *   Exportación de encuestas a formato **PDF**.
    *   Notificaciones por correo electrónico automáticas al recibir nuevas encuestas.
*   **Gestión Cultural:** Publicación y administración de eventos cívicos y festividades (Día de la Independencia, Día de Muertos, Navidad, etc.) con soporte para galería de imágenes o videos embebidos (YouTube).
*   **Protección contra Borrado Accidental:** Modales interactivos (Soft UI) al intentar eliminar registros críticos.

---

## Tecnologías y Stack

**Backend:**
- PHP 8.x
- Framework Laravel (MVC)
- Autenticación con Laravel Breeze (adaptado)
- DOMPDF (Generación de reportes PDF)

**Frontend:**
- Motor de plantillas **Blade**
- **Tailwind CSS** (Framework de utilidades CSS con soporte nativo para Modo Oscuro/Dark Mode)
- **Alpine.js** (Interactividad ligera en modales y menús)
- **Chart.js** (Renderizado de gráficas en el Dashboard)
- **Vite** (Empaquetador y servidor de desarrollo para assets)

**Base de Datos:**
- MySQL / MariaDB

---

## Arquitectura y Componentes

- `SimpleLoginController`: Permite a los estudiantes iniciar sesión ágilmente sin requerir correos complejos ni contraseñas, auto-generando correos institucionales genéricos.
- `EncuestaController`: Corazón lógico de las evaluaciones. Calcula promedios matemáticos usando métodos optimizados de Eloquent (`withAvg`, `withCount`), gestiona la inyección de notificaciones y la exportación a PDF.
- `CulturalEventCrudController` / `CulturalEventController`: Separa la lógica de administración (CRUD protegido por Middleware `admin`) de la lógica de vista pública para los estudiantes.
- `NewSurveySubmitted`: Clase de notificación (Notification Queueable) encargada de avisar a los administradores vía email sobre nueva actividad.

---

## Requisitos Previos

Para levantar este proyecto en tu entorno local, necesitas tener instalado:

- PHP >= 8.1
- Composer (Gestor de dependencias de PHP)
- Node.js y npm (Para compilar Tailwind y Vite)
- Servidor web con base de datos (Ej: Laragon, XAMPP, o Laravel Herd)

---

##  Instalación y Configuración (Entorno Local)

1. **Clonar el repositorio:**
   ```bash
   git clone <url-del-repositorio>
   cd sistema_evaluacion
   ```

2. **Instalar dependencias de PHP y Node:**
   ```bash
   composer install
   npm install
   ```

3. **Configurar el entorno:**
   Duplica el archivo `.env.example` y renómbralo a `.env`.
   ```bash
   cp .env.example .env
   ```
   Genera la llave de la aplicación:
   ```bash
   php artisan key:generate
   ```

4. **Configurar Base de Datos:**
   Abre el archivo `.env` y ajusta las credenciales de tu base de datos local:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistema_evaluacion
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migraciones y Seeders (Poblado de datos):**
   Crea las tablas y genera el usuario administrador por defecto (`admin@ejemplo.com`):
   ```bash
   php artisan migrate --seed
   ```

  **Levantar servidores de desarrollo:**
   Necesitarás dos terminales abiertas.
   Terminal 1 (para compilar CSS/JS en tiempo real):
   ```bash
   npm run dev
   ```
   Terminal 2 (para el servidor PHP):
   ```bash
   php artisan serve
   ```
   Visita `http://localhost:8000` en tu navegador.

---

##  Despliegue (Producción)

Para subir tu proyecto a un servidor real (VPS, Hostinger, cPanel, Forge):

1. Asegúrate de configurar `.env` con:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tudominio.com
   ```
2. Optimiza la carga del sistema (Caché):
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Compila los assets de frontend para producción (NO uses `npm run dev` en producción):
   ```bash
   npm run build
   ```