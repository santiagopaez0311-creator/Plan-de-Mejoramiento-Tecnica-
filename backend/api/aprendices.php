<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../conexion.php';
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($method) {
    case 'GET':
        if (!empty($_GET['id'])) {
            $stmt = $pdo->prepare('SELECT * FROM aprendices WHERE id = :id');
            $stmt->execute(['id' => (int)$_GET['id']]);
            echo json_encode($stmt->fetch() ?: []);
        } else {
            $stmt = $pdo->query('SELECT * FROM aprendices ORDER BY id ASC');
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $doc = trim($input['documento'] ?? '');
        $nom = trim($input['nombre'] ?? '');
        $cor = trim($input['correo'] ?? '');
        $prog = trim($input['programa'] ?? '');
        $est = ($input['estado'] ?? 'Activo') === 'Inactivo' ? 'Inactivo' : 'Activo';

        if ($doc === '' || $nom === '' || $cor === '' || $prog === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan campos obligatorios']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO aprendices (documento, nombre, correo, programa, estado) VALUES (:doc, :nom, :cor, :prog, :est)');
            $stmt->execute(['doc' => $doc, 'nom' => $nom, 'cor' => $cor, 'prog' => $prog, 'est' => $est]);
            http_response_code(201);
            echo json_encode(['mensaje' => 'Aprendiz creado', 'id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'Documento duplicado o error en BD']);
        }
        break;

    case 'PUT':
        $id = (int)($input['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID inválido']);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE aprendices SET documento = :doc, nombre = :nom, correo = :cor, programa = :prog, estado = :est WHERE id = :id');
        $stmt->execute([
            'doc' => trim($input['documento'] ?? ''),
            'nom' => trim($input['nombre'] ?? ''),
            'cor' => trim($input['correo'] ?? ''),
            'prog' => trim($input['programa'] ?? 'ADSO'),
            'est' => ($input['estado'] ?? 'Activo') === 'Inactivo' ? 'Inactivo' : 'Activo',
            'id' => $id
        ]);
        echo json_encode(['mensaje' => 'Aprendiz actualizado', 'afectados' => $stmt->rowCount()]);
        break;

    case 'DELETE':
        $id = (int)($input['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID inválido']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM aprendices WHERE id = :id');
        $stmt->execute(['id' => $id]);
        echo json_encode(['mensaje' => 'Aprendiz eliminado', 'afectados' => $stmt->rowCount()]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
