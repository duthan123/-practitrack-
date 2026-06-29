<?php
if (!function_exists('generar_csrf_token')) {
    function generar_csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('validar_csrf_token')) {
    function validar_csrf_token($token) {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('csrf_input')) {
    function csrf_input() {
        $token = generar_csrf_token();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}
