<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class Auth
{
    /**
     * Número máximo de intentos fallidos por email/usuario.
     */
    private const LOGIN_MAX_ATTEMPTS = 5;

    /**
     * Número máximo de intentos fallidos por IP.
     * Ayuda a reducir ataques distribuidos simples.
     */
    private const LOGIN_MAX_IP_ATTEMPTS = 20;

    /**
     * Ventana de tiempo para contar intentos fallidos.
     * 900 segundos = 15 minutos.
     */
    private const LOGIN_DECAY_SECONDS = 900;

    /**
     * Tiempo de conservación de intentos antiguos.
     * 86400 segundos = 24 horas.
     */
    private const LOGIN_CLEANUP_SECONDS = 86400;

    /**
     * Resultado del último intento de login.
     * Útil para mostrar mensajes en el controlador.
     */
    private static ?array $lastAttemptResult = null;

    /**
     * Mantiene la compatibilidad con el uso actual:
     * Auth::attempt($email, $password)
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public static function attempt(string $email, string $password): bool
    {
        $result = self::attemptWithResult($email, $password);

        return $result['success'];
    }

    /**
     * Intento de login con protección anti fuerza bruta.
     *
     * Devuelve un array con:
     * - success: bool
     * - throttled: bool
     * - message: string
     *
     * @param string $email
     * @param string $password
     * @return array
     */
    public static function attemptWithResult(string $email, string $password): array
    {
        $db = \getDB();

        $email = trim($email);
        $identifier = self::normalizeIdentifier($email);
        $ip = self::clientIp();

        // Limpieza ocasional de intentos antiguos.
        self::purgeOldLoginAttempts($db);

        // Comprobar si hay bloqueo temporal por fuerza bruta.
        $retrySeconds = self::getThrottleRetrySeconds($db, $identifier, $ip);

        if ($retrySeconds > 0) {
            return self::setAttemptResult(
                false,
                true,
                self::throttledMessage($retrySeconds)
            );
        }

        $stmt = $db->prepare("
            SELECT id, name, email, password_hash, role_id, is_active, language_code
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email,
        ]);

        $user = $stmt->fetch();

        // Mensaje genérico para no revelar si el usuario existe o no.
        if (
            !$user
            || (int) $user['is_active'] !== 1
            || empty($user['password_hash'])
            || !password_verify($password, (string) $user['password_hash'])
        ) {
            self::recordLoginAttempt($db, $identifier, $ip, false);

            return self::setAttemptResult(
                false,
                false,
                'Credenciales incorrectas.'
            );
        }

        // Login correcto.
        self::recordLoginAttempt($db, $identifier, $ip, true);
        self::clearFailedLoginAttempts($db, $identifier);
        self::rehashPasswordIfNeeded($db, $user, $password);

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = (string) $user['name'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['language_code'] = (string) ($user['language_code'] ?? 'es');
        $_SESSION['created_at'] = time();
        $_SESSION['last_activity'] = time();
        // Nuevo token CSRF tras autenticar (evita fijación de token).
        unset($_SESSION['csrf_token']);

        return self::setAttemptResult(true, false, '');
    }

    /**
     * Devuelve el resultado del último intento de login.
     */
    public static function lastAttemptResult(): ?array
    {
        return self::$lastAttemptResult;
    }

    /**
     * Devuelve el mensaje del último intento fallido.
     */
    public static function lastErrorMessage(): string
    {
        return self::$lastAttemptResult['message'] ?? 'Credenciales incorrectas.';
    }

    /**
     * Indica si el último intento fue bloqueado por fuerza bruta.
     */
    public static function wasLastAttemptThrottled(): bool
    {
        return (bool) (self::$lastAttemptResult['throttled'] ?? false);
    }

    /**
     * Comprueba si hay un usuario autenticado.
     */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Devuelve los datos básicos del usuario autenticado.
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'role_id' => $_SESSION['role_id'],
            'language_code' => $_SESSION['language_code'] ?? null,
        ];
    }

    /**
     * Comprueba si el usuario actual tiene rol de administración.
     *
     * Roles:
     * 1 = superadmin
     * 2 = orientador
     */
    public static function isAdmin(): bool
    {
        return self::check() && in_array((int) ($_SESSION['role_id'] ?? 0), [1, 2], true);
    }

    /**
     * Comprueba si el usuario actual es el superadministrador (rol 1).
     */
    public static function isSuperAdmin(): bool
    {
        return self::check() && (int) ($_SESSION['role_id'] ?? 0) === 1;
    }

    /**
     * Cierra la sesión del usuario.
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
    }

    /**
     * Guarda el resultado del intento y lo devuelve.
     */
    private static function setAttemptResult(bool $success, bool $throttled, string $message): array
    {
        $result = [
            'success' => $success,
            'throttled' => $throttled,
            'message' => $message,
        ];

        self::$lastAttemptResult = $result;

        return $result;
    }

    /**
     * Genera el mensaje de bloqueo temporal.
     */
    private static function throttledMessage(int $retrySeconds): string
    {
        $minutes = max(1, (int) ceil($retrySeconds / 60));

        return sprintf(
            'Demasiados intentos. Inténtalo de nuevo en %d minutos.',
            $minutes
        );
    }

    /**
     * Normaliza el email para contar intentos.
     */
    private static function normalizeIdentifier(string $email): string
    {
        $email = trim($email);

        if (function_exists('mb_strtolower')) {
            return mb_strtolower($email);
        }

        return strtolower($email);
    }

    /**
     * Obtiene la IP del cliente.
     *
     * Se usa REMOTE_ADDR directamente.
     * No se debe confiar en X-Forwarded-For salvo que haya un proxy de confianza.
     */
    private static function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        if ($ip === '' || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return '0.0.0.0';
        }

        return $ip;
    }

    /**
     * Comprueba si el login está temporalmente bloqueado.
     *
     * Devuelve los segundos restantes para volver a intentarlo.
     * Si devuelve 0, no está bloqueado.
     */
    private static function getThrottleRetrySeconds(PDO $db, string $identifier, string $ip): int
    {
        try {
            // Intentos fallidos por email.
            $sqlIdentifier = "
                SELECT COUNT(*)
                FROM login_attempts
                WHERE success = 0
                  AND identifier = :identifier
                  AND attempted_at > (NOW() - INTERVAL " . self::LOGIN_DECAY_SECONDS . " SECOND)
            ";

            $stmt = $db->prepare($sqlIdentifier);
            $stmt->execute([
                'identifier' => $identifier,
            ]);

            $countByIdentifier = (int) $stmt->fetchColumn();

            // Intentos fallidos por IP.
            $sqlIp = "
                SELECT COUNT(*)
                FROM login_attempts
                WHERE success = 0
                  AND ip_address = :ip
                  AND attempted_at > (NOW() - INTERVAL " . self::LOGIN_DECAY_SECONDS . " SECOND)
            ";

            $stmt = $db->prepare($sqlIp);
            $stmt->execute([
                'ip' => $ip,
            ]);

            $countByIp = (int) $stmt->fetchColumn();

            // Si no se han superado los límites, no bloqueamos.
            if (
                $countByIdentifier < self::LOGIN_MAX_ATTEMPTS
                && $countByIp < self::LOGIN_MAX_IP_ATTEMPTS
            ) {
                return 0;
            }

            // Calcular segundos restantes.
            $sqlRetry = "
                SELECT COALESCE(
                    GREATEST(
                        0,
                        TIMESTAMPDIFF(
                            SECOND,
                            NOW(),
                            DATE_ADD(
                                MAX(attempted_at),
                                INTERVAL " . self::LOGIN_DECAY_SECONDS . " SECOND
                            )
                        )
                    ),
                    0
                )
                FROM login_attempts
                WHERE success = 0
                  AND (identifier = :identifier OR ip_address = :ip)
                  AND attempted_at > (NOW() - INTERVAL " . self::LOGIN_DECAY_SECONDS . " SECOND)
            ";

            $stmt = $db->prepare($sqlRetry);
            $stmt->execute([
                'identifier' => $identifier,
                'ip' => $ip,
            ]);

            return max(0, (int) $stmt->fetchColumn());
        } catch (PDOException $e) {
            // Si la tabla login_attempts no existe o hay un error SQL,
            // se registra el error y no se bloquea el login.
            // Esto evita romper la aplicación mientras se implanta la tabla.
            error_log('Auth throttle error: ' . $e->getMessage());

            return 0;
        }
    }

    /**
     * Registra un intento de login.
     */
    private static function recordLoginAttempt(PDO $db, string $identifier, string $ip, bool $success): void
    {
        try {
            $stmt = $db->prepare("
                INSERT INTO login_attempts (identifier, ip_address, success, attempted_at)
                VALUES (:identifier, :ip, :success, NOW())
            ");

            $stmt->execute([
                'identifier' => $identifier,
                'ip' => $ip,
                'success' => $success ? 1 : 0,
            ]);
        } catch (PDOException $e) {
            error_log('Auth login_attempts insert error: ' . $e->getMessage());
        }
    }

    /**
     * Limpia los intentos fallidos de un email tras un login correcto.
     */
    private static function clearFailedLoginAttempts(PDO $db, string $identifier): void
    {
        try {
            $stmt = $db->prepare("
                DELETE FROM login_attempts
                WHERE identifier = :identifier
                  AND success = 0
            ");

            $stmt->execute([
                'identifier' => $identifier,
            ]);
        } catch (PDOException $e) {
            error_log('Auth login_attempts clear error: ' . $e->getMessage());
        }
    }

    /**
     * Elimina intentos antiguos de forma ocasional.
     */
    private static function purgeOldLoginAttempts(PDO $db): void
    {
        // Se ejecuta solo en algunas peticiones para no sobrecargar.
        if (mt_rand(1, 100) !== 1) {
            return;
        }

        try {
            $stmt = $db->prepare("
                DELETE FROM login_attempts
                WHERE attempted_at < (NOW() - INTERVAL " . self::LOGIN_CLEANUP_SECONDS . " SECOND)
            ");

            $stmt->execute();
        } catch (PDOException $e) {
            error_log('Auth login_attempts purge error: ' . $e->getMessage());
        }
    }

    /**
     * Si el hash de contraseña usa un algoritmo antiguo, lo actualiza.
     */
    private static function rehashPasswordIfNeeded(PDO $db, array $user, string $password): void
    {
        try {
            if (
                empty($user['password_hash'])
                || !password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)
            ) {
                return;
            }

            $stmt = $db->prepare("
                UPDATE users
                SET password_hash = :password_hash
                WHERE id = :id
            ");

            $stmt->execute([
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'id' => (int) $user['id'],
            ]);
        } catch (PDOException $e) {
            error_log('Auth password rehash error: ' . $e->getMessage());
        }
    }
}