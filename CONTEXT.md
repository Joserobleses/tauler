## Mini-parche aplicado (post-Entrega 7)
- **Fechas en formato espa?ol** (dd/mm/yyyy) en todas las visualizaciones excepto ingl¨¦s (Y-m-d).
  - Helper: `format_date()` y `format_datetime()` en `config/app.php`.
  - Los inputs `<input type="date">` mantienen Y-m-d (requisito HTML5).
- **Previsualizaci¨®n inline de adjuntos** mediante modal.
  - Endpoint: `/preview/att/{id}` (sirve inline con Content-Disposition: inline).
  - Im¨¢genes: `<img>` directo.
  - PDFs: `<iframe>`.
  - DOCX/ODT: Office Online Viewer (fallback: descarga).
  - Modal accesible (Escape cierra, clic fuera cierra, rol dialog).
- **CSS input tel reforzado**: prefijo ?? visible, padding correcto, z-index adecuado.

## Bugfixes aplicados (post-Entrega 7)

### 1. Redirección incorrecta al subir adjuntos
- Problema: los archivos `trainings/detail.php` y `self-applications/detail.php` tenían URLs hardcodeadas a `jobs/...`, por lo que al subir un adjunto en esos módulos se redirigía erróneamente a la sección de trabajos.
- Solución: se creó una **plantilla maestra unificada** en `templates/_shared/detail.php` que usa la variable `$type` (que ya pasa el Router) para construir dinámicamente el slug correcto (`jobs`, `trainings` o `self-applications`).
- Los 3 archivos `templates/{jobs,trainings,self-applications}/detail.php` ahora son copias idénticas que invocan esta lógica común.
- Beneficio adicional: cualquier mejora futura (nuevo campo, nuevo botón) solo se aplica una vez y se propaga a los 3 módulos.

### 2. Columna "Fecha" vacía en tabla de adjuntos
- Problema: `substr($att['created_at'], 0, 10)` mostraba vacío en algunos registros.
- Solución: ahora usa `format_datetime($att['created_at'])` que aplica el formato español (dd/mm/yyyy HH:MM) o internacional según el idioma.
- Bonus: las fechas del timeline de pasos ahora también se formatean automáticamente, y se muestra la hora de creación del paso.

### 3. Input teléfono sin estilo en trainings y self-applications
- Problema: solo `jobs/detail.php` tenía el `input-tel-wrap` con el icono ??.
- Solución: la plantilla maestra incluye el wrap en los 3 módulos por igual.
- Si el icono no aparece, verificar que el CSS `.input-tel-wrap` exista en `templates/partials/header.php`.

### 4. Auto-formato de campos fecha en el bloque de datos principales
- Cualquier campo que termine en `_date` se formatea automáticamente como fecha.
- Cualquier campo que termine en `_at` se formatea automáticamente como fecha+hora.
- Ya no depende de sustituciones manuales en cada vista.

## Hotfixes aplicados (post-Entrega 7)

### 1. Botones pequeños sin padding
- Problema: los `<button>` nativos y algunos inputs de formulario no heredaban el estilo `.button`.
- Solución: se añadió CSS global para `button`, `input[type="submit"]`, `input[type="button"]` con el mismo padding, border-radius y hover que `.button`.
- Se añadió margen derecho a botones dentro de `.toolbar` y `min-width: 140px` a botones de formulario.

### 2. Botones "Detalle" cruzados entre módulos
- Problema: en `trainings/index.php` el botón "Detalle" apuntaba a `self-applications/detail`, y en `self-applications/index.php` faltaba el botón.
- Solución: se corrigieron los 3 listados (jobs, trainings, self-applications) con enlaces correctos a su propio módulo.
- Cada botón usa `base_url('{module}/detail?id=X')` donde `{module}` es `jobs`, `trainings` o `self-applications`.

### 3. Iconos SVG no se aplicaban
- Problema: el usuario no copió la plantilla maestra `_shared/detail.php` a los 3 archivos de detalle.
- Solución: se proporcionó el código exacto de la columna de acciones con iconos SVG inline, y se recordó que debe copiarse `_shared/detail.php` a los 3 destinos.
- Los iconos usan `currentColor` para heredar el color del tema, `aria-label` para accesibilidad, y `title` para tooltips nativos.

### 4. Plantilla maestra unificada
- `templates/_shared/detail.php` es la única fuente de verdad para el detalle.
- Los 3 archivos `templates/{jobs,trainings,self-applications}/detail.php` son copias idénticas.
- Cualquier cambio futuro debe hacerse en `_shared/detail.php` y luego copiarse a los 3 destinos.

