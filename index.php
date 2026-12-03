<?php
declare(strict_types=1);
session_start();

require 'conexion.php';
require 'Juego.php';

$pdo = getConexion();
$errores = [];

$stmtCategorias = $pdo->query('SELECT id, nombre FROM categoria ORDER BY nombre');
$categorias = $stmtCategorias->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoriaId = (int) ($_POST['categoria_id'] ?? 0);
    if (!isset($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }
    $usuarioId = $_SESSION['usuario']['id'];

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($descripcion === '') {
        $errores[] = 'La descripción es obligatoria.';
    }
    if ($categoriaId <= 0) {
        $errores[] = 'Debes seleccionar una categoría válida.';
    }

    if ($errores === []) {
        $sqlInsert = 'INSERT INTO juego (titulo, descripcion, categoria_id, usuario_id) 
                      VALUES (:titulo, :descripcion, :categoria_id, :usuario_id)';
        $insert = $pdo->prepare($sqlInsert);
        $insert->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':categoria_id' => $categoriaId,
            ':usuario_id' => $usuarioId,
        ]);

        header('Location: index.php');
        exit;
    }
}

$sqlJuegos = 'SELECT j.*, c.nombre AS categoria_nombre
              FROM juego j
              INNER JOIN categoria c ON j.categoria_id = c.id
              ORDER BY j.fecha_publicacion DESC';
$stmtJuegos = $pdo->query($sqlJuegos);

$juegos = [];
foreach ($stmtJuegos->fetchAll() as $fila) {
    $juegos[] = new Juego(
        titulo: $fila['titulo'],
        descripcion: $fila['descripcion'],
        categoriaId: (int) $fila['categoria_id'],
        usuarioId: (int) $fila['usuario_id'],
        categoriaNombre: $fila['categoria_nombre'],
        fechaPublicacion: $fila['fecha_publicacion'],
        imagen: $fila['imagen'],
        id: (int) $fila['id']
    );
}

require 'index.view.php';