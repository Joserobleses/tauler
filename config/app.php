<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

// --------------------------------------------------
// .env loader
// --------------------------------------------------
function env(string $key, mixed $default = null): mixed {
    static $env = null;

    if ($env === null) {
        $env = [];
        $envFile = dirname(__DIR__) . '/.env';

        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                if (str_starts_with(trim($line), '#')) {
                    continue;
                }

                if (!str_contains($line, '=')) {
                    continue;
                }

                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
            }
        }
    }

    // Las variables de entorno reales (Docker, Apache SetEnv, shell...)
    // tienen prioridad sobre las definidas en el archivo .env.
    $value = getenv($key);

    if ($value !== false) {
        return $value;
    }

    return $env[$key] ?? $default;
}

// --------------------------------------------------
// Portabilidad: detectar carpeta base automáticamente
// --------------------------------------------------
function get_base_path(): string {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptDir = dirname($scriptName);

    return ($scriptDir === '/' || $scriptDir === '\\')
        ? ''
        : str_replace('\\', '/', $scriptDir);
}

function is_https_request(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

function base_url(string $path = ''): string {
    $scheme = is_https_request() ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = $scheme . '://' . $host . get_base_path();

    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function current_path(): string {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = get_base_path();

    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }

    $path = trim($uri, '/');

    return $path === 'index.php' ? '' : $path;
}

function current_url_with_lang(string $lang): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($uri);

    $path = $parts['path'] ?? '/';
    $base = get_base_path();

    if ($base !== '' && str_starts_with($path, $base)) {
        $rel = substr($path, strlen($base));
    } else {
        $rel = $path;
    }

    $rel = trim($rel, '/');

    parse_str($parts['query'] ?? '', $query);
    $query['lang'] = $lang;

    $qs = http_build_query($query);

    return base_url($rel === '' ? ('?' . $qs) : ($rel . '?' . $qs));
}

// --------------------------------------------------
// Base de datos
// --------------------------------------------------
function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $db   = env('DB_DATABASE', 'taulerempleu');
        $user = env('DB_USERNAME', 'mypuntomal7a');
        $pass = env('DB_PASSWORD', 'Estafilococ,4');

        $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        $pdo = new PDO($dsn, $user, $pass, $options);
    }

    return $pdo;
}

// --------------------------------------------------
// Settings
// --------------------------------------------------
function setting(string $key, ?string $default = null): ?string {
    static $settings = null;

    if ($settings === null) {
        $settings = [];

        try {
            $db = getDB();
            $stmt = $db->query("SELECT key_name, value FROM settings");

            foreach ($stmt as $row) {
                $settings[$row['key_name']] = $row['value'];
            }
        } catch (Throwable $e) {
            // Si aún no existe la tabla settings, devolvemos vacío.
        }
    }

    return $settings[$key] ?? $default;
}

function set_setting(string $key, string $value): void {
    $db = getDB();

    $sql = "INSERT INTO settings (key_name, value)
            VALUES (:key, :value)
            ON DUPLICATE KEY UPDATE value = :value2";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        'key' => $key,
        'value' => $value,
        'value2' => $value,
    ]);
}

// --------------------------------------------------
// Sesiones
// --------------------------------------------------
function session_idle_timeout(): int {
    return max(300, (int) env('SESSION_IDLE_TIMEOUT', 1800));
}

function session_absolute_timeout(): int {
    return max(1800, (int) env('SESSION_ABSOLUTE_TIMEOUT', 28800));
}

function init_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $isSecure = is_https_request();
        $cookiePath = get_base_path() ?: '/';

        // Endurecimiento de sesión: cookies sólo, modo estricto y sin IDs por URL.
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        ini_set('session.cookie_httponly', '1');

        session_set_cookie_params([
            // Cookie de sesión (se borra al cerrar el navegador); la sesión
            // caduca en servidor por inactividad y por tiempo máximo absoluto.
            'lifetime' => 0,
            'path' => $cookiePath,
            'domain' => '',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();

        // Caducidad por inactividad y por duración máxima absoluta.
        if (!empty($_SESSION['user_id'])) {
            $now = time();
            $createdAt = (int) ($_SESSION['created_at'] ?? $now);
            $lastActivity = (int) ($_SESSION['last_activity'] ?? $now);

            if (($now - $lastActivity) > session_idle_timeout()
                || ($now - $createdAt) > session_absolute_timeout()) {
                $_SESSION = [];
                session_regenerate_id(true);
                $_SESSION['auth_expired'] = true;
            } else {
                $_SESSION['last_activity'] = $now;
                if (empty($_SESSION['created_at'])) {
                    $_SESSION['created_at'] = $now;
                }
            }
        }
    }
}

// --------------------------------------------------
// CSRF
// --------------------------------------------------
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        exit('Token CSRF inválido.');
    }
}

// --------------------------------------------------
// Flash messages
// --------------------------------------------------
function flash(string $type, string $message): void {
    $_SESSION['flash'][] = [
        'type' => $type,
        'msg' => $message,
    ];
}

function get_flashes(): array {
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $flashes;
}

// --------------------------------------------------
// Escape HTML
// --------------------------------------------------
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// --------------------------------------------------
// Traducciones
// --------------------------------------------------
function __(string $key, array $params = []): string {
    return \App\I18n::t($key, $params);
}

// --------------------------------------------------
// Estados de candidaturas / opciones dinámicas
// --------------------------------------------------

function option_list_definitions(): array {
    return [
        'job_status' => [
            'es' => 'Estados de candidatura',
            'ca' => 'Estats de candidatura',
            'eu' => 'Kandidatura-egoerak',
            'gl' => 'Estados de candidatura',
            'en' => 'Job application statuses',
        ],
        'training_modality' => [
            'es' => 'Modalidades de formación',
            'ca' => 'Modalitats de formació',
            'eu' => 'Formakuntza-modalitateak',
            'gl' => 'Modalidades de formación',
            'en' => 'Training modalities',
        ],
        'training_status' => [
            'es' => 'Estados de formación',
            'ca' => 'Estats de formació',
            'eu' => 'Formakuntza-egoerak',
            'gl' => 'Estados de formación',
            'en' => 'Training statuses',
        ],
                'self_app_method' => [
            'es' => 'Vías de autocandidatura',
            'ca' => "Vies d'autocandidatura",
            'eu' => 'Autokandidatura-bideak',
            'gl' => 'Vías de autocandidatura',
            'en' => 'Self application methods',
        ],
        'self_app_status' => [
            'es' => 'Estados de autocandidatura',
            'ca' => "Estats d'autocandidatura",
            'eu' => 'Autokandidatura-egoerak',
            'gl' => 'Estados de autocandidatura',
            'en' => 'Self application statuses',
        ],
    ];
}

function option_list_name(string $listKey): string {
    $definitions = option_list_definitions();

    if (!isset($definitions[$listKey])) {
        return $listKey;
    }

    $lang = \App\I18n::getCurrentLang();

    return $definitions[$listKey][$lang] ?? $definitions[$listKey]['es'] ?? $listKey;
}

function option_rows(string $listKey, bool $onlyActive = true): array {
    static $cache = [];

    $cacheKey = $listKey . ($onlyActive ? ':active' : ':all');

    if (isset($cache[$cacheKey])) {
        return $cache[$cacheKey];
    }

    try {
        $db = getDB();

        $sql = "SELECT * FROM option_lists WHERE list_key = :list_key";

        if ($onlyActive) {
            $sql .= " AND is_active = 1";
        }

        $sql .= " ORDER BY sort_order ASC, label_es ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute(['list_key' => $listKey]);

        $rows = $stmt->fetchAll();
    } catch (Throwable $e) {
        $rows = [];
    }

    $cache[$cacheKey] = $rows;

    return $rows;
}

function option_label_from_row(array $row): string {
    $lang = \App\I18n::getCurrentLang();

    $label = $row['label_' . $lang] ?? '';

    if ($label === '') {
        $label = $row['label_es'] ?? '';
    }

    if ($label === '') {
        $label = $row['code'] ?? '';
    }

    return $label;
}

function option_label(string $listKey, string $code): string {
    foreach (option_rows($listKey, false) as $row) {
        if (($row['code'] ?? '') === $code) {
            return option_label_from_row($row);
        }
    }

    return $code;
}

function option_codes(string $listKey, array $fallback = [], bool $onlyActive = true): array {
    $rows = option_rows($listKey, $onlyActive);

    $codes = array_values(array_filter(array_column($rows, 'code')));

    if (!empty($codes)) {
        return $codes;
    }

    return $fallback;
}

function select_options(string $listKey, ?string $selected): string {
    $html = '';
    $found = false;

    foreach (option_rows($listKey, true) as $row) {
        $code = (string)($row['code'] ?? '');

        if ($code === '') {
            continue;
        }

        $isSelected = ($selected !== null && $selected === $code);

        if ($isSelected) {
            $found = true;
        }

        $html .= '<option value="' . e($code) . '"' . ($isSelected ? ' selected' : '') . '>'
            . e(option_label_from_row($row))
            . '</option>';
    }

    // Si el registro tiene una opción desactivada o antigua, la mostramos igualmente.
    if (!$found && $selected !== null && $selected !== '') {
        $html .= '<option value="' . e($selected) . '" selected>'
            . e(option_label($listKey, $selected))
            . '</option>';
    }

    return $html;
}

// --------------------------------------------------
// Compatibilidad con código existente
// --------------------------------------------------

function job_statuses(): array {
    return option_codes(
        'job_status',
        ['inscrito', 'pendiente_leer', 'en_proceso', 'entrevista_programada', 'descartado'],
        false
    );
}

function training_modalities(): array {
    return option_codes(
        'training_modality',
        ['presencial', 'online', 'mixta'],
        false
    );
}

function training_statuses(): array {
    return option_codes(
        'training_status',
        ['preinscrito', 'entrevista_acceso', 'admitido', 'en_curso', 'finalizado', 'descartado_training'],
        false
    );
}

function self_app_methods(): array {
    return option_codes(
        'self_app_method',
        ['email', 'web_form', 'linkedin', 'in_person', 'postal', 'phone'],
        false
    );
}

function self_app_statuses(): array {
    return option_codes(
        'self_app_status',
        ['enviada', 'confirmacion_recepcion', 'en_valoracion', 'entrevista_programada_self', 'sin_respuesta', 'descartada'],
        false
    );
}

// --------------------------------------------------
// Formato de fechas según idioma
// --------------------------------------------------
function format_date(?string $date, bool $includeTime = false): string {
    if ($date === null || $date === '' || $date === '0000-00-00') {
        return '-';
    }
    
    $lang = \App\I18n::getCurrentLang();
    
    // Formato internacional para inglés
    if ($lang === 'en') {
        $format = $includeTime ? 'Y-m-d H:i' : 'Y-m-d';
        $ts = strtotime($date);
        return $ts ? date($format, $ts) : $date;
    }
    
    // Formato español para el resto: dd/mm/yyyy
    $ts = strtotime($date);
    if (!$ts) return $date;
    
    if ($includeTime) {
        return date('d/m/Y H:i', $ts);
    }
    return date('d/m/Y', $ts);
}

function format_datetime(?string $datetime): string {
    return format_date($datetime, true);
}

// --------------------------------------------------
// Datos legales del titular (configurables)
// --------------------------------------------------
/**
 * Devuelve los datos identificativos del titular usados en las páginas
 * legales. Se leen primero de la tabla settings y, si están vacíos, de
 * variables de entorno. Nunca se inventan valores: si faltan, la plantilla
 * muestra un marcador de "pendiente de configurar".
 *
 * @return array{holder_name:string,holder_nif:string,holder_address:string,holder_email:string,dpo_email:string}
 */
function legal_holder_data(): array {
    $resolve = static function (string $settingKey, string $envKey): string {
        // Los datos legales se guardan en organization_settings desde
        // Administración > Organización; también se admite la tabla settings
        // y, como último recurso, variables de entorno LEGAL_*.
        $value = trim((string) \App\Organization::get($settingKey, ''));
        if ($value === '') {
            $value = trim((string) setting($settingKey, ''));
        }
        if ($value === '') {
            $value = trim((string) env($envKey, ''));
        }
        return $value;
    };

    return [
        'holder_name' => $resolve('legal_holder_name', 'LEGAL_HOLDER_NAME'),
        'holder_nif' => $resolve('legal_holder_nif', 'LEGAL_HOLDER_NIF'),
        'holder_address' => $resolve('legal_holder_address', 'LEGAL_HOLDER_ADDRESS'),
        'holder_email' => $resolve('legal_holder_email', 'LEGAL_HOLDER_EMAIL'),
        'dpo_email' => $resolve('legal_dpo_email', 'LEGAL_DPO_EMAIL'),
    ];
}

function send_security_headers(): void
{
    // Evita que el navegador interprete MIME types incorrectos
    header('X-Content-Type-Options: nosniff');

    // Protege contra clickjacking
    header('X-Frame-Options: SAMEORIGIN');

    // Controla qué información de referente se envía
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Desactiva el filtro XSS heredado
    header('X-XSS-Protection: 0');

    // Restringe APIs del navegador manteniendo las necesarias para la app:
    // geolocalización propia (mapa de citas) y cámara/micro en Jitsi Meet.
    header('Permissions-Policy: geolocation=(self), microphone=(self "https://meet.jit.si"), camera=(self "https://meet.jit.si")');

    // Aislamiento de origen cruzado
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');

    // Nonce CSP para scripts inline
    $nonce = csp_nonce();

    // Content Security Policy
    // Nota: mantenemos 'unsafe-inline' en style-src porque muchos
    // estilos inline (por ejemplo, atributos style="...") son difíciles
    // de cubrir con nonces. Se puede endurecer en una siguiente fase.
    $csp = implode('; ', [
        "default-src 'self'",
        "script-src 'self' 'nonce-{$nonce}'",
        "script-src-attr 'none'",
        "style-src 'self' 'unsafe-inline'",
        "img-src 'self' data: https:",
        "font-src 'self'",
        "connect-src 'self' https://nominatim.openstreetmap.org",
        // Servicios externos que sólo se cargan dentro de iframes cuando el
        // usuario abre de forma expresa la videollamada, la pizarra o un vídeo.
        "frame-src 'self' https://meet.jit.si https://wbo.ophir.dev https://www.youtube-nocookie.com",
        "frame-ancestors 'self'",
        "base-uri 'self'",
        "form-action 'self'",
        "object-src 'none'",
    ]);
    header('Content-Security-Policy: ' . $csp);

    // HSTS solo si estamos bajo HTTPS
    if (is_https_request()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Genera y devuelve el nonce CSP para la petición actual.
 * Se genera una sola vez por petición y se reutiliza en las plantillas.
 */
function csp_nonce(): string
{
    static $nonce = null;

    if ($nonce === null) {
        $nonce = base64_encode(random_bytes(16));
    }

    return $nonce;
}

