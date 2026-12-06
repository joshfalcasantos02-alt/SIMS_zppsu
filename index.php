<?php
require __DIR__ . '/includes/bootstrap.php';
header('Location: ' . (empty($_SESSION['user']) ? '/SIMS/login.php' : '/SIMS/dashboard.php'));
