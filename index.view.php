<?php
/**
 * @var Juego[] $juegos
 * @var array $categorias
 * @var string[] $errores
 *
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ludoteca</title>
</head>
<body>
<h1>Catálogo de la Ludoteca</h1>

<table>
    <thead>
    <tr>
        <th>Título</th>
        <th>Categoría</th>
        <th>Descripción</th>
        <th>Fecha publicación</th>
        <th>Estado</th>
        <th>Acciones</th>
        <th>Caratula</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($juegos === []): ?>
        <tr>
            <td colspan="5">Todavía no hay juegos registrados en la base de datos.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($juegos as $juego): ?>
            <tr>
                <td><strong><?= htmlspecialchars($juego->getTitulo(), ENT_QUOTES, 'UTF-8') ?></strong></td>
                <td><?= htmlspecialchars($juego->getCategoriaNombre() ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($juego->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($juego->getFechaPublicacion() ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <?php if (isset($_SESSION['usuario'])): ?>
                <td>
                <?php if ($juego->getPrestamoId() === null): ?>
                    <span style="color: green;">Disponible</span>
                    <?php if (isset($_SESSION['usuario'])): ?>
                        <form action="prestar_juego.php" method="post" style="display:inline;">
                            <input type="hidden" name="accion" value="prestar">
                            <input type="hidden" name="juego_id" value="<?= $juego->getId() ?>">
                            <button type="submit">Pedir prestado</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <span style="color: orange;">Prestado a <strong><?= htmlspecialchars($juego->getPrestadoANombre() ?? '', ENT_QUOTES, 'UTF-8') ?></strong></span>
                    <?php if (isset($_SESSION['usuario']) && ($_SESSION['usuario']['role'] === 'ROLE_ADMIN' || $_SESSION['usuario']['id'] === $juego->getPrestadoAUsuarioId())): ?>
                        <form action="prestar_juego.php" method="post" style="display:inline;">
                            <input type="hidden" name="accion" value="devolver">
                            <input type="hidden" name="prestamo_id" value="<?= $juego->getPrestamoId() ?>">
                            <button type="submit">Devolver</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
                </td>
                <td>
                <?php if ($_SESSION['usuario']['role'] === 'ROLE_ADMIN' || $_SESSION['usuario']['id'] === $juego->getUsuarioId()): ?>
                    <form action="borrar_juego.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este juego?');">
                        <input type="hidden" name="id" value="<?= $juego->getId() ?>">
                        <button type="submit">Eliminar</button>
                        <a href="editar_juego.php?id=<?= $juego->getId() ?>">Editar</a>
                    </form>
                <?php endif; ?>
                </td>
                <?php endif; ?>
                <td>
                <?php if ($juego->getImagen()): ?>
                    <img src="<?= htmlspecialchars($juego->getImagen(), ENT_QUOTES, 'UTF-8') ?>" alt="Carátula" width="60">
                <?php else: ?>
                    Sin imagen
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<h2>Añadir nuevo juego</h2>

<?php if ($errores !== []): ?>
    <ul style="color: red;">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php if (isset($_SESSION['usuario'])): ?>
<form action="" method="post" enctype="multipart/form-data">
    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" required><br><br>

    <label for="categoria_id">Categoría:</label><br>
    <select id="categoria_id" name="categoria_id" required>
        <option value="">-- Selecciona una categoría --</option>
        <?php foreach ($categorias as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>">
                <?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="descripcion">Descripción:</label><br>
    <textarea id="descripcion" name="descripcion" rows="3" cols="40" required></textarea><br><br>

    <label for="imagen">Carátula (opcional, JPG/PNG/WEBP):</label><br>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp"><br><br>

    <button type="submit">Guardar juego</button><br><br>
</form>
<?php endif; ?>
<nav>
    <?php if (isset($_SESSION['usuario'])): ?>
        Hola, <strong><?= htmlspecialchars($_SESSION['usuario']['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
        (<?= htmlspecialchars($_SESSION['usuario']['role'], ENT_QUOTES, 'UTF-8') ?>) |
        <a href="logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="login.php">Iniciar sesión</a>
        <a href="registro.php">Registrarse</a>
    <?php endif; ?>
</nav>
<hr>
</body>
</html>