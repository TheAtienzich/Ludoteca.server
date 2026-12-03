<?php
/**
 * @var array $juego
 * @var array $categorias
 * @var string[] $errores
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar juego - Ludoteca</title>
</head>
<body>
<h1>Editar juego</h1>

<?php if ($errores !== []): ?>
    <ul style="color: red;">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="" method="post">
    <input type="hidden" name="id" value="<?= (int) $juego['id'] ?>">
    <p>
        <label for="titulo">Título:</label><br>
        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($juego['titulo'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        <label for="categoria_id">Categoría:</label><br>
        <select id="categoria_id" name="categoria_id" required>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= (int) $cat['id'] === (int) $juego['categoria_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="descripcion">Descripción:</label><br>
        <textarea id="descripcion" name="descripcion" rows="4" cols="40" required><?= htmlspecialchars($juego['descripcion'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </p>
    <button type="submit">Guardar cambios</button>
    <a href="index.php">Cancelar</a>
</form>
</body>
</html>
