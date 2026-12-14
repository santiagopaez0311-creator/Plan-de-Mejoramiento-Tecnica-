<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../frontend/index.html?error=no_autenticado');
    exit;
}

$filtroEstado = $_GET['estado'] ?? 'Todos';
$sql = 'SELECT documento, nombre, correo, programa, estado FROM aprendices';
$params = [];

if ($filtroEstado === 'Activo' || $filtroEstado === 'Inactivo') {
    $sql .= ' WHERE estado = :estado';
    $params['estado'] = $filtroEstado;
}
$sql .= ' ORDER BY nombre ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll();

$totalGeneral = (int)$pdo->query('SELECT COUNT(*) FROM aprendices')->fetchColumn();
$totalActivos = (int)$pdo->query("SELECT COUNT(*) FROM aprendices WHERE estado = 'Activo'")->fetchColumn();
$totalInactivos = (int)$pdo->query("SELECT COUNT(*) FROM aprendices WHERE estado = 'Inactivo'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Aprendices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Reporte de Aprendices</h2>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-success btn-sm">Imprimir / Guardar PDF</button>
            <a href="aprendices.php" class="btn btn-secondary btn-sm">Volver al CRUD</a>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4"><div class="alert alert-secondary mb-0">Total registrados: <strong><?= $totalGeneral ?></strong></div></div>
        <div class="col-md-4"><div class="alert alert-success mb-0">Activos: <strong><?= $totalActivos ?></strong></div></div>
        <div class="col-md-4"><div class="alert alert-warning mb-0">Inactivos: <strong><?= $totalInactivos ?></strong></div></div>
    </div>

    <form method="GET" class="row g-2 mb-3 no-print">
        <div class="col-auto">
            <select name="estado" class="form-select">
                <option value="Todos" <?= $filtroEstado === 'Todos' ? 'selected' : '' ?>>Todos los estados</option>
                <option value="Activo" <?= $filtroEstado === 'Activo' ? 'selected' : '' ?>>Activo</option>
                <option value="Inactivo" <?= $filtroEstado === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Documento</th><th>Nombre</th><th>Correo</th><th>Programa</th><th>Estado</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($registros as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['documento']) ?></td>
                <td><?= htmlspecialchars($r['nombre']) ?></td>
                <td><?= htmlspecialchars($r['correo']) ?></td>
                <td><?= htmlspecialchars($r['programa']) ?></td>
                <td><?= htmlspecialchars($r['estado']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
