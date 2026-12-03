<?php
/**
 * @var string[] $errores
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro - Ludoteca</title>
</head>
<body>
<h1>Crear cuenta nueva</h1>

<?php if ($errores !== []): ?>
    <ul style="color: red;">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="" method="post">
    <p>
        <label for="nombre">Nombre de usuario:</label><br>
        <input type="text" id="nombre" name="nombre" required>
    </p>
    <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required>
    </p>
    <p>
        <label for="password">Contraseña (mín. 4 caracteres):</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <button type="submit">Registrarse</button>
</form>

<p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a> | <a href="index.php">Volver al catálogo</a></p>
</body>
</html>
