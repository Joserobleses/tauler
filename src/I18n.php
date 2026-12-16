<?php
declare(strict_types=1);

namespace App;

use PDO;

class I18n {
    private static array $translations = [];
    private static string $currentLang = 'es';
    private static ?array $allowedCodes = null;

    public static function init(): void {
        // Cambio de idioma por URL
        if (isset($_GET['lang']) && is_string($_GET['lang'])) {
            $lang = strtolower(trim($_GET['lang']));

            if (self::isAllowed($lang)) {
                if (isset($_SESSION['user_id'])) {
                    $db = \getDB();
                    $stmt = $db->prepare("UPDATE users SET language_code = :lang WHERE id = :id");
                    $stmt->execute([
                        'lang' => $lang,
                        'id' => $_SESSION['user_id'],
                    ]);
                } else {
                    $_SESSION['guest_lang'] = $lang;
                }
            }
        }

        // Usuario logueado
        if (isset($_SESSION['user_id'])) {
            $db = \getDB();
            $stmt = $db->prepare("SELECT language_code FROM users WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['user_id']]);
            $userLang = $stmt->fetchColumn();

            if ($userLang && self::isAllowed((string)$userLang)) {
                self::$currentLang = (string)$userLang;
            } else {
                self::$currentLang = self::getDefaultAllowed();
            }
        }
        // Invitado, por ejemplo en la pantalla de login
        elseif (isset($_SESSION['guest_lang']) && self::isAllowed((string)$_SESSION['guest_lang'])) {
            self::$currentLang = (string)$_SESSION['guest_lang'];
        }
        // Idioma por defecto configurado por el administrador
        else {
            self::$currentLang = self::getDefaultAllowed();
        }

        self::load();
    }

    private static function getDefaultAllowed(): string {
        $default = (string)\setting('default_language', 'es');
        $allowed = self::getAllowedCodes();

        if (self::isAllowed($default)) {
            return $default;
        }

        return $allowed[0] ?? 'es';
    }

    private static function getAllowedCodes(): array {
        if (self::$allowedCodes !== null) {
            return self::$allowedCodes;
        }

        $db = \getDB();

        $stmt = $db->query("SELECT code FROM languages WHERE is_active = 1 ORDER BY sort_order");
        $active = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        $availableSetting = (string)\setting('available_languages', '');
        $available = array_filter(array_map('trim', explode(',', $availableSetting)));

        if (!empty($available)) {
            $codes = array_values(array_intersect($active, $available));
        } else {
            $codes = $active;
        }

        self::$allowedCodes = !empty($codes) ? $codes : ['es'];

        return self::$allowedCodes;
    }

    public static function isAllowed(string $code): bool {
        return in_array($code, self::getAllowedCodes(), true);
    }

    private static function load(): void {
        $base = dirname(__DIR__) . '/lang';

        self::$translations = [];

        // Base castellana: garantiza que ninguna clave quede sin traducir
        // si un idioma todavía no tiene todas las cadenas.
        foreach ([$base . '/es.php', $base . '/es_extra.php'] as $file) {
            if (file_exists($file)) {
                $data = require $file;

                if (is_array($data)) {
                    self::$translations = array_merge(self::$translations, $data);
                }
            }
        }

        if (self::$currentLang === 'es') {
            return;
        }

        foreach ([
            $base . '/' . self::$currentLang . '.php',
            $base . '/' . self::$currentLang . '_extra.php',
        ] as $file) {
            if (file_exists($file)) {
                $data = require $file;

                if (is_array($data)) {
                    self::$translations = array_merge(self::$translations, $data);
                }
            }
        }
    }

    public static function t(string $key, array $params = []): string {
        $text = self::$translations[$key] ?? $key;

        foreach ($params as $paramKey => $paramValue) {
            $text = str_replace('{{' . $paramKey . '}}', (string)$paramValue, $text);
        }

        return $text;
    }

    public static function getCurrentLang(): string {
        return self::$currentLang;
    }

    /**
     * Textos de la landing de acceso.
     * Se carga lang/landing_es.php como base y se mezcla el idioma actual.
     */
    public static function landing(): array {
        static $cache = [];

        $lang = self::$currentLang;

        if (!isset($cache[$lang])) {
            $base = dirname(__DIR__) . '/lang/landing_es.php';
            $file = dirname(__DIR__) . '/lang/landing_' . $lang . '.php';

            $data = file_exists($base) ? (require $base) : [];

            if ($lang !== 'es' && file_exists($file)) {
                $translated = require $file;

                if (is_array($translated)) {
                    $data = array_merge($data, $translated);
                }
            }

            $cache[$lang] = is_array($data) ? $data : [];
        }

        return $cache[$lang];
    }

    /**
     * Textos de las páginas legales públicas.
     * Se carga lang/legal_es.php como base y se mezcla el idioma actual.
     */
    public static function legal(): array {
        static $cache = [];

        $lang = self::$currentLang;

        if (!isset($cache[$lang])) {
            $base = dirname(__DIR__) . '/lang/legal_es.php';
            $file = dirname(__DIR__) . '/lang/legal_' . $lang . '.php';

            $data = file_exists($base) ? (require $base) : [];

            if ($lang !== 'es' && file_exists($file)) {
                $translated = require $file;

                if (is_array($translated)) {
                    $data = array_merge($data, $translated);
                }
            }

            $cache[$lang] = is_array($data) ? $data : [];
        }

        return $cache[$lang];
    }

    public static function getAvailableLanguages(): array {
        $db = \getDB();

        $stmt = $db->query("
            SELECT code, name_es, name_native
            FROM languages
            WHERE is_active = 1
            ORDER BY sort_order
        ");

        $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_values(array_filter(
            $all,
            fn(array $lang): bool => in_array($lang['code'], self::getAllowedCodes(), true)
        ));
    }

    public static function getAllLanguages(): array {
        $db = \getDB();

        $stmt = $db->query("
            SELECT code, name_es, name_native, is_active, sort_order
            FROM languages
            ORDER BY sort_order
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}