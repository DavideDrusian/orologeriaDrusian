<?php
include_once "../ensureLogin.php";

include_once("../../model/order/order.php");
if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
}

ensure_logged_in();
header("Content-type: application/json");

if (isset($_REQUEST["order_id"])) {
    $order_id = filter_var($_REQUEST["order_id"], FILTER_SANITIZE_NUMBER_INT);
}
// Recupera gli ordini dal database e restituisci in formato JSON
$order = new Order($order_id, null, null, null, null);
try {
    $order->getOrder();
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
try {
    $order->setCompleted(2);
    $order->updateOrder();
    echo json_encode([
        'status' => true,
        'message' => 'Ordine inviato.'
    ]);
    exit;
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
