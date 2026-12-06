<?php
require __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user']['id'])) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user']['id']]);
    if ($stmt->fetchColumn()) {
        log_activity($pdo, (int) $_SESSION['user']['id'], 'Signed out');
    }
}
$_SESSION = [];
session_destroy();
header('Location: /SIMS/login.php');
