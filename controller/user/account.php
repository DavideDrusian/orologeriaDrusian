<?php
include_once "../ensureLogin.php";
include_once("../../model/user/user.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
}

ensure_logged_in();
$user_id = $_SESSION['user_id'];

header("Content-type: application/json");

// Crea un'istanza dell'utente
try {
    $existingUser = new User($user_id, null, null, null, null, null);

    // Cerca l'utente nel database e recupera le informazioni
    $existingUser->getUserDB();

    if ($existingUser->getMail() == $_SESSION['mail']) {
        // Utente trovato, restituisce i dettagli dell'utente in formato JSON
        echo json_encode($existingUser);
        exit;
    }
    // Utente non trovato distruggo la sessione
    http_response_code(401);
    session_destroy();
    echo json_encode(['status' => false, 'message' => 'Errore nella sessione utente.']);
    exit;
} catch (InvalidArgumentException $e) {
    // Gestione di altri errori
    http_response_code(401);
    session_destroy();
    echo json_encode(['status' => false, 'message' => 'Errore nella sessione utente.']);
    exit;
}catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
} 
