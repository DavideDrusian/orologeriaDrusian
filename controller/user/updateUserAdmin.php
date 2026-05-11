<?php
include_once "../ensureLogin.php";
include_once("../../model/user/user.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

ensure_logged_in();


header("Content-type: application/json");

if ($_SESSION['role'] != 'admin') {
    http_response_code(401);
    echo json_encode([
        'status' => false,
        'message' => 'Utente senza privilegi'
    ]);
    exit;
}
$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$name = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['name']);
$surname = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['surname']);
$address = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['address']);
$phone = preg_replace("/[^0-9+\-\s]/", "", $_POST['phone']);
$mail = filter_input(INPUT_POST, 'mail', FILTER_VALIDATE_EMAIL);

if ($mail == false) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Email non valida.']);
    exit;
}

if ($user_id == false) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'User id non valido.']);
    exit;
}

// Funzione per aggiornare l'utente
$user = new User($user_id);
$user->getUserDB();
$user->setName($name);
$user->setSurname($surname);
$user->setAddress($address);
$user->setMail($mail);
$user->setPhone($phone);

try {
    $user->updateUser();
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' =>  $e->getMessage()]);
    exit;
}

echo json_encode([
    'status' => true,
    'message' => 'Utente aggiornato con successo.'
]);

exit();
