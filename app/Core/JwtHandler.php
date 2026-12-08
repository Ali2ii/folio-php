<?php
namespace App\Core;

class JwtHandler {
    
    private const ALG = 'HS256';

    public static function generate(array $payload): string {
        $header = json_encode(['typ' => 'JWT', 'alg' => self::ALG]);
        
        $payload['iat'] = time();
        $payload['exp'] = time() + (24 * 60 * 60); 

        $base64Header = self::base64UrlEncode($header);
        $base64Payload = self::base64UrlEncode(json_encode($payload));

        $signature = self::sign($base64Header . "." . $base64Payload);
        
        return $base64Header . "." . $base64Payload . "." . $signature;
    }

    public static function validate(string $token): ?array {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;

        [$header, $payload, $signature] = $parts;

        $validSignature = self::sign($header . "." . $payload);
        if (!hash_equals($validSignature, $signature)) return null;

        $data = json_decode(self::base64UrlDecode($payload), true);
        
        if (isset($data['exp']) && $data['exp'] < time()) {
            return null;
        }

        return $data;
    }

    private static function sign(string $data): string {
        $secret = $_ENV['JWT_SECRET'] ?? '';

        if (!is_string($secret) || strlen($secret) < 32) {
            throw new \RuntimeException('JWT_SECRET is missing or shorter than 32 characters.');
        }

        $hash = hash_hmac('sha256', $data, $secret, true);
        return self::base64UrlEncode($hash);
    }

    private static function base64UrlEncode(string $data): string {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    private static function base64UrlDecode(string $data): string {
        $data = str_replace(['-', '_'], ['+', '/'], $data);
        $padding = strlen($data) % 4;
        if ($padding) {
            $data .= str_repeat('=', 4 - $padding);
        }
        return base64_decode($data);
    }
}