<?php
include_once "../ensureLogin.php";
include_once("../../model/user/user.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

ensure_logged_in();
header("Content-type: application/json");

$user_id =  $_SESSION['user_id'];


try {
    User::deleteUser($user_id);
    echo json_encode([
        'status' => true,
        'message' => 'Utente eliminato con successo.'
    ]);
    exit;
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

