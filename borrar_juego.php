<?php
declare(strict_types=1);

session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$juegoId = (int) ($_POST['id'] ?? 0);

if ($juegoId > 0) {
    $pdo = getConexion();

    $stmtCheck = $pdo->prepare('SELECT usuario_id FROM juego WHERE id = :id');
    $stmtCheck->execute([':id' => $juegoId]);
    $juego = $stmtCheck->fetch();

    if ($juego && ($_SESSION['usuario']['role'] === 'ROLE_ADMIN' || (int) $juego['usuario_id'] === $_SESSION['usuario']['id'])) {
        $pdo->prepare('DELETE FROM prestamo WHERE juego_id = :id')->execute([':id' => $juegoId]);
        $pdo->prepare('DELETE FROM juego WHERE id = :id')->execute([':id' => $juegoId]);
    }
}

header('Location: index.php');
exit;