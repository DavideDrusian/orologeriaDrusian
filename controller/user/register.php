<?php
require_once '../../model/user/user.php';

session_start();
if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

header("Content-type: application/json");

$name = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['name']);
$surname = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['surname']);
$address = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['address']);
$phone = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['phone']);
$email = filter_input(INPUT_POST, 'mail', FILTER_VALIDATE_EMAIL);
$password = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['password']);

if ($email === false) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Email non valida.']);
    exit;
}
if(strlen($password)<8){
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Lunghezza password non valida.']);
    exit;
}
$user = new User(null, $name, $surname, $address, $phone, $email, $password);

try {
    // Cerca l'utente nel database
    $user->getUserDB();

    if ($user->getId() != null) {
        // Utente già registrato
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => "Utente già registrato"]);
    } else {
        // Utente non registrato, salvo su database
        $user->saveUserDb();

        // Imposta le variabili di sessione con i dati dell'utente
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['mail'] = $user->getMail();
        $_SESSION['role'] = $user->getRole();
        $_SESSION['name'] = $user->getName();
        $_SESSION['surname'] = $user->getSurname();

        echo json_encode(['status' => true, 'message' => "Utente registrato con successo."]);
    }
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' =>  $e->getMessage()]);
}
