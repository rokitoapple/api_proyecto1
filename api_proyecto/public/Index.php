<?php
// public/index.php

// Iniciar buffer para controlar la salida accidental
ob_start();

// --- CORS ---
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Authorization, Content-Type, X-API-KEY, Origin, X-Requested-With, Accept");
// --- FIN CORS ---

// Responder OPTIONS rápido (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Normalizar / registrar Authorization header cuando Apache lo oculta
if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
    // try apache_request_headers (may fix capitalization issues)
    if (function_exists('apache_request_headers')) {
        $reqHeaders = apache_request_headers();
        if (isset($reqHeaders['Authorization'])) {
            $_SERVER['HTTP_AUTHORIZATION'] = $reqHeaders['Authorization'];
        } elseif (isset($reqHeaders['authorization'])) {
            $_SERVER['HTTP_AUTHORIZATION'] = $reqHeaders['authorization'];
        }
    }
    // fallback: algunos servidores ponen el header en REDIRECT_HTTP_AUTHORIZATION
    if (empty($_SERVER['HTTP_AUTHORIZATION']) && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $_SERVER['HTTP_AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }
}

// Opcional: si querés poner el token ya parseado en una variable global
// (descomenta si tu router lo necesita)
// if (!empty($_SERVER['HTTP_AUTHORIZATION']) && preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $m)) {
//     $_SERVER['BEARER_TOKEN'] = $m[1];
// }

// DEBUG: mostrar errores en desarrollo (quitar o desactivar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/*
|-------------------------------------------------------------------------- 
| Delegar en Routes.php (tu router / dispatcher)
|-------------------------------------------------------------------------- 
*/
require_once __DIR__ . '/../routes/Routes.php';

// Enviar todo el buffer (no limpiar, porque esto borraría la respuesta JSON)
if (ob_get_length()) {
    ob_end_flush();
}
