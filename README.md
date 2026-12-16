## Ficha de detalle e histórico

Cada candidatura, formación y autocandidatura tiene una **ficha de detalle** accesible desde el listado, con 4 bloques:

1. **Datos del registro** (todos los campos).
2. **Datos de contacto** de la persona de RRHH / centro formativo.
3. **Pasos del proceso** (timeline con fecha + descripción).
4. **Documentos adjuntos** (CV, cartas, justificantes, capturas, etc.).

### Adjuntos
- Formatos: `.docx`, `.odt`, `.pdf`, `.jpg`, `.jpeg`, `.bmp`.
- Límite: **40 MB** por archivo.
- Almacenamiento privado (no accesible por URL directa).
- Validación MIME real (no solo por extensión).
- Descarga solo con permisos de usuario autorizado.
- Hash SHA-256 guardado para verificar integridad.

## Docker

El proyecto incluye un entorno Docker propio (PHP 8.5 + Apache + MariaDB 11.4) con
importación automática de la base de datos:

```powershell
docker compose up -d --build
```

Aplicación en <http://localhost:8090>. Instrucciones completas, usuarios de ejemplo y
opciones (MySQL 8.4, phpMyAdmin, variables) en [DOCKER.md](DOCKER.md).