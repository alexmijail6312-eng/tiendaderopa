<?php
/* ============================================================
   CONEXION.PHP — Conexión PDO a MySQL
   Incluir con: require_once __DIR__ . '/../shared/config/conexion.php';
   (ajustar la cantidad de ../ según la profundidad del módulo)
   ============================================================ */

$host    = '127.0.0.1';
$db      = 'tienda_emi';
$user    = 'root';
$pass    = '';          // Cambiar si tu MySQL tiene contraseña
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode([
        'error' => true,
        'mensaje' => 'Error de conexión a la base de datos: ' . $e->getMessage()
    ]));
}
