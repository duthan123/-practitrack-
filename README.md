# PractiTrack 🎓

**Sistema web de gestión de prácticas preprofesionales**

Plataforma desarrollada en PHP para registrar, supervisar y evaluar prácticas preprofesionales de estudiantes, con control de acceso por roles y seguimiento de avances semanales.

---

## ✨ Funcionalidades

- **Autenticación segura** con 4 roles: Administrador, Coordinador, Supervisor y Estudiante
- **Dashboard interactivo** con métricas, avance global y últimas prácticas registradas
- **Gestión de estudiantes** — CRUD completo con registro por código, DNI y carrera
- **Gestión de empresas** — CRUD completo con RUC, rubro y representante
- **Gestión de supervisores** — Asignación a empresas y usuarios del sistema
- **Gestión de prácticas** — Asignación de estudiante, empresa, supervisor y coordinador
- **Avances semanales** — Registro de horas por semana con actualización automática del progreso
- **Evaluaciones** — Calificación por criterio con nota y observaciones
- **Reportes** — Estadísticas globales, distribución por estado, top empresas y carreras
- **Seguridad**: consultas preparadas (anti SQL injection), tokens CSRF, XSS escape

---

## 🛠️ Tecnologías

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 7+ (nativo, sin frameworks) |
| Frontend | HTML5, CSS3 (responsive, sin librerías externas) |
| Base de datos | MySQL 8+ / MariaDB |
| Estilos | CSS personalizado (layout tipo app, sidebar fijo, tarjetas métricas) |

---

## ⚙️ Instalación

### Requisitos

- XAMPP / WAMP / LAMP (Apache + PHP + MySQL)
- PHP 7.0 o superior
- MySQL 5.7 o superior

### Pasos

1. Clonar o copiar el proyecto en `htdocs/` (o `www/`):
   ```bash
   git clone https://github.com/duthan123/-practitrack-.git
   ```

2. Configurar credenciales de base de datos en `config/.env`:
   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=
   DB_NAME=practitrack_db
   DB_PORT=3306
   ```

3. Iniciar Apache y MySQL desde el panel de XAMPP.

4. En el navegador, ejecutar el seed de datos:
   ```
   http://localhost/practitrack/crear_datos_iniciales.php
   ```

5. Iniciar sesión con las credenciales por defecto:

   | Usuario | Contraseña | Rol |
   |---------|-----------|-----|
   | admin | 123456 | Administrador |
   | coordinador | 123456 | Coordinador |
   | supervisor | 123456 | Supervisor |
   | estudiante | 123456 | Estudiante |

> **Nota:** La base de datos y las tablas se crean automáticamente al conectar. No es necesario ejecutar scripts SQL manualmente.

---

## 🧑‍💼 Roles y permisos

| Módulo | Admin | Coordinador | Supervisor | Estudiante |
|--------|:-----:|:-----------:|:----------:|:----------:|
| Dashboard | ✅ | ✅ | ✅ | ✅ |
| Estudiantes (CRUD) | ✅ | ✅ | ❌ | ❌ |
| Empresas (CRUD) | ✅ | ✅ | ❌ | ❌ |
| Supervisores (CRUD) | ✅ | ✅ | ❌ | ❌ |
| Prácticas (ver) | ✅ todas | ✅ todas | ✅ asignadas | ✅ propia |
| Prácticas (crear/editar) | ✅ | ✅ | ❌ | ❌ |
| Avances (ver) | ✅ todos | ✅ todos | ✅ asignados | ✅ propios |
| Avances (crear/editar) | ✅ | ✅ | ✅ | ❌ |
| Evaluaciones (ver) | ✅ todas | ✅ todas | ✅ propias | ✅ propias |
| Evaluaciones (crear/editar) | ✅ | ✅ | ✅ | ❌ |
| Reportes | ✅ | ✅ | ❌ | ❌ |
| **Eliminar registros** | ✅ **solo Admin** | ❌ | ❌ | ❌ |

---

## 📁 Estructura del proyecto

```
practitrack/
├── index.php                     # Redirección al login
├── login.php                     # Inicio de sesión
├── logout.php                    # Cierre de sesión
├── dashboard.php                 # Panel principal con métricas
├── crear_datos_iniciales.php     # Poblador de datos de prueba
│
├── config/
│   ├── .env                      # Credenciales de BD
│   ├── conexion.php              # Conexión y creación automática de tablas
│   └── verificar_sesion.php      # Middleware de autenticación y roles
│
├── includes/
│   ├── sidebar.php               # Menú lateral adaptativo por rol
│   └── csrf.php                  # Protección CSRF
│
├── database/
│   └── schema.sql                # Esquema SQL de referencia
│
├── estudiantes/                  # CRUD completo
├── empresas/                     # CRUD completo
├── supervisores/                 # CRUD completo
├── practicas/                    # CRUD completo
├── avances/                      # CRUD completo
├── evaluaciones/                 # CRUD completo
├── reportes/                     # Estadísticas y métricas
│
└── assets/
    ├── css/style.css             # Estilos del sistema
    └── uploads/                  # Directorio para archivos (reservado)
```

---

## 🔒 Características de seguridad

- **Prepared statements** en todas las consultas SQL (mysqli)
- **Tokens CSRF** en todos los formularios POST
- **Escapado XSS** con `htmlspecialchars()` en toda salida
- **Contraseñas hasheadas** con `password_hash()` / `password_verify()`
- **Regeneración de ID de sesión** tras login exitoso
- **Cabeceras anti-caché** en páginas autenticadas
- **Validación y saneamiento** de todos los inputs
- **Archivo `.env` ignorado** por Git (credenciales fuera del repositorio)

---

## 📌 Autor

**DUTHAN JOAB PALMA BAUTISTA**

Desarrollado como parte del sistema de gestión de prácticas preprofesionales.

---
