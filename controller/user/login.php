<?php

require_once '../../model/user/user.php';

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

session_start();

$mail = filter_input(INPUT_POST, 'mail', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];

if ($mail === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => false, 'message' => 'Email non valida.']);
    exit;
}

if (strlen($password) == 0) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => false, 'message' => 'Password non valida.']);
    exit;
}

$existingUser = new User(null, null, null, null, null, $mail, null, null);
$existingUser->getUserDB();

if (!$existingUser->verifyPassword($password)) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['status' => false, 'message' => 'Email o password errati.']);
    exit;
}

if ($existingUser) {
    $_SESSION['user_id'] = $existingUser->getId();
    $_SESSION['mail'] = $existingUser->getMail();
    $_SESSION['role'] = $existingUser->getRole();
    $_SESSION['name'] = $existingUser->getName();
    $_SESSION['surname'] = $existingUser->getSurname();

    header('Content-Type: application/json');

    echo json_encode(['status' => true, 'message' => 'Login effettuato con successo.']);
    exit;
}
