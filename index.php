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

    $rutaImagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
        $tipoArchivo = mime_content_type($_FILES['imagen']['tmp_name']);

        if (!in_array($tipoArchivo, $tiposPermitidos, true)) {
            $errores[] = 'La imagen debe ser JPG, PNG o WEBP.';
        } else {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nombreUnico = uniqid('juego_', true) . '.' . $extension;
            $destino = 'uploads/' . $nombreUnico;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                $rutaImagen = $destino;
            } else {
                $errores[] = 'Error al guardar la imagen en el servidor.';
            }
        }
    }

    if ($errores === []) {
        $sqlInsert = 'INSERT INTO juego (titulo, descripcion, imagen, categoria_id, usuario_id) 
                      VALUES (:titulo, :descripcion, :imagen, :categoria_id, :usuario_id)';
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':imagen' => $rutaImagen,
            ':categoria_id' => $categoriaId,
            ':usuario_id' => $usuarioId,
        ]);

        header('Location: index.php');
        exit;
    }
}

$sqlJuegos = 'SELECT j.*, c.nombre AS categoria_nombre,
                     p.id AS prestamo_id, p.usuario_id AS prestado_usuario_id, u.nombre AS prestado_nombre
              FROM juego j
              INNER JOIN categoria c ON j.categoria_id = c.id
              LEFT JOIN prestamo p ON j.id = p.juego_id
              LEFT JOIN usuario u ON p.usuario_id = u.id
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
        id: (int) $fila['id'],
        prestamoId: $fila['prestamo_id'] !== null ? (int) $fila['prestamo_id'] : null,
        prestadoAUsuarioId: $fila['prestado_usuario_id'] !== null ? (int) $fila['prestado_usuario_id'] : null,
        prestadoANombre: $fila['prestado_nombre']
    );
}

require 'index.view.php';