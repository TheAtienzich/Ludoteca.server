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

    if ($_SESSION['usuario']['role'] === 'ROLE_ADMIN') {
        $stmt = $pdo->prepare('DELETE FROM juego WHERE id = :id');
        $stmt->execute([':id' => $juegoId]);
    } else {
        $stmt = $pdo->prepare('DELETE FROM juego WHERE id = :id AND usuario_id = :usuario_id');
        $stmt->execute([
            ':id' => $juegoId,
            ':usuario_id' => $_SESSION['usuario']['id'],
        ]);
    }
}

header('Location: index.php');
exit;