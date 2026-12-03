<?php
declare(strict_types=1);

session_start();
require 'conexion.php';

if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nombre === '') {
        $errores[] = 'El nombre de usuario es obligatorio.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Introduce un email válido.';
    }
    if (strlen($password) < 4) {
        $errores[] = 'La contraseña debe tener al menos 4 caracteres.';
    }

    if ($errores === []) {
        $pdo = getConexion();


        $stmtCheck = $pdo->prepare('SELECT id FROM usuario WHERE nombre = :nombre OR email = :email'); //Comprobar si existe el usuario
        $stmtCheck->execute([':nombre' => $nombre, ':email' => $email]);

        if ($stmtCheck->fetch()) {
            $errores[] = 'Ese nombre de usuario o email ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = $pdo->prepare('INSERT INTO usuario (nombre, email, password, role) VALUES (:nombre, :email, :password, :role)');
            $stmtInsert->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':password' => $hash,
                ':role' => 'ROLE_USER',
            ]);

            session_regenerate_id(true); //Iniciar Sesion tras registro
            $_SESSION['usuario'] = [
                'id' => (int) $pdo->lastInsertId(),
                'nombre' => $nombre,
                'email' => $email,
                'role' => 'ROLE_USER',
            ];

            header('Location: index.php');
            exit;
        }
    }
}

require 'registro.view.php';
