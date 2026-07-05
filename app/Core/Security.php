<?php

namespace App\Core;

class Security
{
    public function getToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        return $_SESSION['csrf_token'];
    }

    public function verifyToken($token)
    {
        if (empty($_SESSION['csrf_token']) || empty($token)) return false;
        if (($_SESSION['csrf_token_time'] ?? 0) + 3600 < time()) {
            $this->regenerateToken();
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public function regenerateToken()
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }

    public function sanitizeInput($input)
    {
        return htmlspecialchars(trim(stripslashes($input)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }

    public function rateLimit($key, $maxAttempts = 5, $window = 300)
    {
        $sessionKey = 'ratelimit_' . md5($key . ($_SERVER['REMOTE_ADDR'] ?? '0'));
        $now = time();
        
        $data = $_SESSION[$sessionKey] ?? ['attempts' => 0, 'start' => $now];
        if ($data['start'] + $window < $now) {
            $data = ['attempts' => 0, 'start' => $now];
        }
        $data['attempts']++;
        $_SESSION[$sessionKey] = $data;
        
        if ($data['attempts'] > $maxAttempts) {
            return false;
        }
        return true;
    }

    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function validatePasswordStrength($password)
    {
        $errors = [];
        if (strlen($password) < 8) $errors[] = 'Минимум 8 символов';
        if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Заглавная буква';
        if (!preg_match('/[a-z]/', $password)) $errors[] = 'Строчная буква';
        if (!preg_match('/[0-9]/', $password)) $errors[] = 'Цифра';
        return $errors;
    }

    public function preventCSRF()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!$this->verifyToken($token)) {
                // Не используем exit — возвращаем false
                return false;
            }
        }
        return true;
    }
}