<?php
declare(strict_types=1);

session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$pdo = getConexion();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM juego WHERE id = :id');
$stmt->execute([':id' => $id]);
$juego = $stmt->fetch();

if (!$juego || ($_SESSION['usuario']['role'] !== 'ROLE_ADMIN' && (int) $juego['usuario_id'] !== $_SESSION['usuario']['id'])) {
    header('Location: index.php');
    exit;
}

$categorias = $pdo->query('SELECT id, nombre FROM categoria ORDER BY nombre')->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoriaId = (int) ($_POST['categoria_id'] ?? 0);

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($descripcion === '') {
        $errores[] = 'La descripción es obligatoria.';
    }
    if ($categoriaId <= 0) {
        $errores[] = 'Selecciona una categoría válida.';
    }

    if ($errores === []) {
        $stmtUpdate = $pdo->prepare('UPDATE juego SET titulo = :titulo, descripcion = :descripcion, categoria_id = :categoria_id WHERE id = :id');
        $stmtUpdate->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':categoria_id' => $categoriaId,
            ':id' => $id,
        ]);

        header('Location: index.php');
        exit;
    }
}

require 'editar_juego.view.php';
