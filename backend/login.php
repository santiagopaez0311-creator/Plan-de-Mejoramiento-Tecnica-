<?php
session_start();
require_once 'conexion.php';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: ../frontend/index.html?logout=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario === '' || $password === '') {
        header('Location: ../frontend/index.html?error=campos_vacios');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, usuario, password_hash FROM usuarios WHERE usuario = :usuario LIMIT 1');
    $stmt->execute(['usuario' => $usuario]);
    $userRow = $stmt->fetch();

    if ($userRow && password_verify($password, $userRow['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $userRow['id'];
        $_SESSION['usuario'] = $userRow['usuario'];
        header('Location: aprendices.php');
        exit;
    }

    header('Location: ../frontend/index.html?error=credenciales');
    exit;
}
