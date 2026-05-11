<?php

require_once '../../model/user/user.php';

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

session_start();

// Distruggi la sessione
session_destroy();
header('Content-Type: application/json');
echo json_encode(['status' => true, 'message' => 'Logout effettuato con successo.']);
exit;
