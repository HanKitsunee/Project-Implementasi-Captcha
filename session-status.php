<?php
header('Content-Type: application/json; charset=utf-8');

session_start();

echo json_encode([
    'authenticated' => isset($_SESSION['username']),
    'username' => $_SESSION['username'] ?? null,
]);
