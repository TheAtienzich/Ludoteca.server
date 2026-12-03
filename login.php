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
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errores[] = 'Introduce tu email y contraseña.';
    } else {
        $pdo = getConexion();
        $stmt = $pdo->prepare('SELECT id, nombre, email, password, role FROM usuario WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id' => (int) $usuario['id'],
                'nombre' => $usuario['nombre'],
                'email' => $usuario['email'],
                'role' => $usuario['role'],
            ];
            header('Location: index.php');
            exit;
        }

        $errores[] = 'Credenciales incorrectas.';
    }
}

require 'login.view.php';