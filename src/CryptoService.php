<?php
declare(strict_types=1);

namespace App;

class CryptoService {
    private static function getKey(): string {
        $rawKey = env('APP_KEY', 'tauler_default_secret_key_change_me_32char');
        if (str_starts_with($rawKey, 'base64:')) {
            $decoded = base64_decode(substr($rawKey, 7), true);
            if ($decoded !== false) {
                return hash('sha256', $decoded, true);
            }
        }
        return hash('sha256', $rawKey, true);
    }

    public static function encrypt(string $plaintext): string {
        if ($plaintext === '') {
            return '';
        }
        $key = self::getKey();
        $iv = random_bytes(16);
        $ciphertext = openssl_encrypt($plaintext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
        if ($ciphertext === false) {
            throw new \RuntimeException('Encryption failed.');
        }
        return base64_encode($iv . $ciphertext);
    }

    public static function decrypt(string $payload): ?string {
        if ($payload === '') {
            return '';
        }
        $raw = base64_decode($payload, true);
        if ($raw === false || strlen($raw) < 17) {
            return null;
        }
        $key = self::getKey();
        $iv = substr($raw, 0, 16);
        $ciphertext = substr($raw, 16);
        $plaintext = openssl_decrypt($ciphertext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
        return $plaintext !== false ? $plaintext : null;
    }
}
