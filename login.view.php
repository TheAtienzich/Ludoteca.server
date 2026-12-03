<?php
/**
 * @var string[] $errores
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Iniciar sesión - Ludoteca</title>
</head>
<body>
<h1>Iniciar sesión</h1>

<?php if ($errores !== []): ?>
    <ul style="color: red;">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="" method="post">
    <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required>
    </p>
    <p>
        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <button type="submit">Entrar</button>
</form>

<p><a href="index.php">Volver al catálogo</a></p>
</body>
</html>
