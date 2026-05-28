<?php
// config/config.php

// Define fuso horário para São Paulo
date_default_timezone_set('America/Sao_Paulo');

// Define a URL base da aplicação
define('BASE_URL', 'http://localhost:8000'); // Ajustar em produção

// Funções utilitárias globais

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

function asset($path) {
    return BASE_URL . '/public/' . ltrim($path, '/');
}

function flash_message($key, $message = null) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
}

function get_current_time() {
    return date('Y-m-d H:i:s');
}

function format_currency($value) {
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function format_date($date) {
    return date('d/m/Y', strtotime($date));
}

// Proteção CSRF
function generate_csrf_token() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}
