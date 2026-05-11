<?php
include_once "../ensureLogin.php";
include_once("../../model/user/user.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

ensure_logged_in();

header("Content-type: application/json");

$name = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['name']);
$surname = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['surname']);
$address = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['address']);
$phone = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['phone']);
$mail = filter_input(INPUT_POST, 'mail', FILTER_VALIDATE_EMAIL);

if ($mail == false) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Email non valida.']);
    exit;
}


$user_id =  $_SESSION['user_id'];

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

$_SESSION['mail'] = $user->getMail();
$_SESSION['name'] = $user->getName();
$_SESSION['surname'] = $user->getSurname();


echo json_encode([
    'status' => true,
    'message' => 'Utente aggiornato con successo.'
]);

exit();
