# API Servicio Público de Salud (Laravel)

API REST desarrollada en **Laravel 11** que simula la gestión de datos médicos de un servicio público de salud, con autenticación stateless mediante tabla propia de tokens, control de acceso por roles (`paciente` / `medico`), respuestas JSON unificadas (`success`, `message`, `data`) con manejo de errores `try/catch`, y colección + entorno de **Postman** listos para importar.

---

## Requisitos previos

- PHP 8.2 o superior
- Composer
- SQLite (activado por defecto) o MySQL
- Postman

---

## Puesta en marcha rápida

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

> **Windows (PowerShell):** en lugar de `touch database/database.sqlite`, ejecuta `New-Item -Path database/database.sqlite -ItemType File -Force`.
> **MySQL:** edita `.env`, comenta `DB_CONNECTION=sqlite` y descomenta las variables `DB_*` de MySQL con tu base de datos `salud_api`.

---

## Usuarios de prueba (Seeder)

| ID | Nombre | Email | Contraseña | Rol |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Dra. Elena Martínez | `medico@salud.es` | `Password123!` | `medico` |
| 2 | Carlos Ruiz | `carlos@salud.es` | `Password123!` | `paciente` |
| 3 | Lucía Gómez | `lucia@salud.es` | `Password123!` | `paciente` |

---

## Endpoints

Todas las respuestas siguen el formato JSON unificado `{ "success": bool, "message": string, "data": any }`.

### Públicos
- `POST /api/register` — Registro de usuario (`paciente` o `medico`).
- `POST /api/login` — Login y generación de token único en `api_tokens`.

### Paciente (Requiere token válido; `401` si falla)
El token se acepta por cabecera `Authorization: Bearer <token>`, `X-API-Token` o parámetro `?token=<token>`.
- `GET /api/patient/me` — Consulta datos médicos e historial propio.
- `PUT /api/patient/biometrics` — Actualiza peso (`weight`) y/o altura (`height`).
- `POST /api/logout` — Revoca el token actual.

### Médico (Requiere token válido + rol `medico`; `403` si es paciente)
- `GET /api/doctor/patients` — Lista todos los pacientes.
- `GET /api/doctor/patients/{id}` — Consulta ficha e historial completo de un paciente.
- `POST /api/doctor/patients/{id}/records` — Añade una nueva entrada al historial médico.
- `PUT /api/doctor/patients/{id}/allergies` — Modifica las alergias del paciente.

---

## Pruebas en Postman

Importa ambos archivos incluidos en la carpeta `/postman` dentro de tu Workspace de Postman:
1. `postman/Salud_API.postman_collection.json`
2. `postman/Salud_API_Local.postman_environment.json`

Selecciona el entorno **Salud API - Entorno Local**, ejecuta **Login Paciente** y **Login Médico** (los tokens se guardan automáticamente) y lanza el resto de llamadas o ejecuta el **Collection Runner**.
