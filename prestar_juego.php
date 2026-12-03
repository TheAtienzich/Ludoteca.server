<?php
declare(strict_types=1);

session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$pdo = getConexion();
$accion = $_POST['accion'] ?? '';
$usuarioId = $_SESSION['usuario']['id'];

if ($accion === 'prestar') {
    $juegoId = (int) ($_POST['juego_id'] ?? 0);

    $stmtCheck = $pdo->prepare('SELECT id FROM prestamo WHERE juego_id = :juego_id');
    $stmtCheck->execute([':juego_id' => $juegoId]);

    if ($juegoId > 0 && !$stmtCheck->fetch()) {
        $stmtInsert = $pdo->prepare('INSERT INTO prestamo (usuario_id, juego_id) VALUES (:usuario_id, :juego_id)');
        $stmtInsert->execute([
            ':usuario_id' => $usuarioId,
            ':juego_id' => $juegoId,
        ]);
    }
} elseif ($accion === 'devolver') {
    $prestamoId = (int) ($_POST['prestamo_id'] ?? 0);

    if ($prestamoId > 0) {
        if ($_SESSION['usuario']['role'] === 'ROLE_ADMIN') {
            $stmtDel = $pdo->prepare('DELETE FROM prestamo WHERE id = :id');
            $stmtDel->execute([':id' => $prestamoId]);
        } else {
            $stmtDel = $pdo->prepare('DELETE FROM prestamo WHERE id = :id AND usuario_id = :usuario_id');
            $stmtDel->execute([
                ':id' => $prestamoId,
                ':usuario_id' => $usuarioId,
            ]);
        }
    }
}

header('Location: index.php');
exit;
