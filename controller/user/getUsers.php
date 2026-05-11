<?php
include_once "../ensureLogin.php";
include_once("../../model/user/user.php");
include_once("../../model/order/order.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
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

try {
    $users = User::getUsers();

} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

$response=[];

// Aggiungi il numero di ordini per ciascun utente
foreach ($users as $user) {
    // Usa l'accesso come oggetto invece di array
    $userOrders = Order::getOrderCountByUser($user->getId());
    $response[] = [
        'user' => [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'surname' => $user->getSurname(),
            'address' => $user->getAddress(),
            'phone' => $user->getPhone(),
            'mail' => $user->getMail(),
            'role' => $user->getRole()
        ],
        'numOrders' => $userOrders
    ];
}

echo json_encode($response);

exit;
