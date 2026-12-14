<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    header('Location: ../frontend/index.html?error=no_autenticado');
    exit;
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear' || $accion === 'actualizar') {
        $id = (int)($_POST['id'] ?? 0);
        $documento = trim($_POST['documento'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $programa = trim($_POST['programa'] ?? '');
        $estado = ($_POST['estado'] ?? 'Activo') === 'Inactivo' ? 'Inactivo' : 'Activo';

        if ($documento === '' || $nombre === '' || $correo === '' || $programa === '') {
            $error = 'Todos los campos son obligatorios.';
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error = 'El formato del correo electrónico no es válido.';
        } else {
            try {
                if ($accion === 'crear') {
                    $stmt = $pdo->prepare('INSERT INTO aprendices (documento, nombre, correo, programa, estado) VALUES (:doc, :nom, :cor, :prog, :est)');
                    $stmt->execute([
                        'doc' => $documento,
                        'nom' => $nombre,
                        'cor' => $correo,
                        'prog' => $programa,
                        'est' => $estado
                    ]);
                    $mensaje = 'Aprendiz registrado correctamente.';
                } else {
                    $stmt = $pdo->prepare('UPDATE aprendices SET documento = :doc, nombre = :nom, correo = :cor, programa = :prog, estado = :est WHERE id = :id');
                    $stmt->execute([
                        'doc' => $documento,
                        'nom' => $nombre,
                        'cor' => $correo,
                        'prog' => $programa,
                        'est' => $estado,
                        'id' => $id
                    ]);
                    $mensaje = 'Aprendiz actualizado correctamente.';
                }
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = 'Ya existe un aprendiz con ese número de documento.';
                } else {
                    $error = 'Error al guardar el registro.';
                }
            }
        }
    } elseif ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM aprendices WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $mensaje = 'Aprendiz eliminado correctamente.';
    }
}

$editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM aprendices WHERE id = :id');
    $stmt->execute(['id' => (int)$_GET['editar']]);
    $editar = $stmt->fetch();
}

$aprendices = $pdo->query('SELECT * FROM aprendices ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Aprendices - ADSO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/css/estilos.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4 mb-4">
    <span class="navbar-brand">Plan de Mejora ADSO — Aprendices</span>
    <div>
        <a href="reportes.php" class="btn btn-outline-info btn-sm me-2">Reportes</a>
        <a href="login.php?logout=1" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
</nav>

<div class="container">
    <?php if ($mensaje): ?><div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="card mb-4">
        <div class="card-header"><?= $editar ? 'Editar Aprendiz' : 'Registrar Aprendiz' ?></div>
        <div class="card-body">
            <form method="POST" id="formAprendiz">
                <input type="hidden" name="accion" value="<?= $editar ? 'actualizar' : 'crear' ?>">
                <input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Documento</label>
                        <input type="text" name="documento" class="form-control" required value="<?= htmlspecialchars($editar['documento'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($editar['nombre'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required value="<?= htmlspecialchars($editar['correo'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Programa</label>
                        <input type="text" name="programa" class="form-control" required value="<?= htmlspecialchars($editar['programa'] ?? 'ADSO') ?>">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Activo" <?= (($editar['estado'] ?? '') === 'Activo') ? 'selected' : '' ?>>Activo</option>
                            <option value="Inactivo" <?= (($editar['estado'] ?? '') === 'Inactivo') ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary"><?= $editar ? 'Actualizar' : 'Guardar' ?></button>
                    <?php if ($editar): ?><a href="aprendices.php" class="btn btn-secondary">Cancelar</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Listado de Aprendices</div>
        <div class="card-body">
            <?php if (count($aprendices) === 0): ?>
                <p class="text-muted mb-0">No existen registros de aprendices.</p>
            <?php else: ?>
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>ID</th><th>Documento</th><th>Nombre</th><th>Correo</th><th>Programa</th><th>Estado</th><th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($aprendices as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['documento']) ?></td>
                            <td><?= htmlspecialchars($a['nombre']) ?></td>
                            <td><?= htmlspecialchars($a['correo']) ?></td>
                            <td><?= htmlspecialchars($a['programa']) ?></td>
                            <td><?= htmlspecialchars($a['estado']) ?></td>
                            <td>
                                <a href="?editar=<?= $a['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <form method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este aprendiz?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="../frontend/js/validaciones.js"></script>
</body>
</html>
