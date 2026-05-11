<?php
include_once "../ensureLogin.php";
include_once("../../model/order/order.php");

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

$order_id = filter_var($_POST["order_id"], FILTER_SANITIZE_NUMBER_INT);
if ($order_id == false) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'ID ordine mancante.'
    ]);
    exit;
}


// Recupera gli ordini dal database e restituisci in formato JSON
try {
    $order = new Order($order_id, null, null, null, null);
    $order->getOrder();
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
try {
    $order->getItemsDB();
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
try {
    $order->deleteOrder();
    echo json_encode([
        'status' => true,
        'message' => 'Ordine eliminato con successo.'
    ]);
    exit;
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
