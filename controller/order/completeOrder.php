<?php
include_once "../ensureLogin.php";
include_once("../../model/order/order.php");
include_once("../../model/product/product.php");
include_once("../../model/product/orderProduct.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

ensure_logged_in();

header("Content-type: application/json");

$user_id = $_SESSION["user_id"];
$totalPrice = isset($_POST['totalPrice']) ? filter_var($_POST['totalPrice'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
if ($order_id === false) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'ID ordine non valido.']);
    exit;
}


$now = time(); // Ottieni il timestamp corrente
$formattedDate = date('Y-m-d H:i:s', $now); // Converte il timestamp in formato DATETIME



$orderCompleted = new Order($order_id, $user_id, null, 0, null);
try {
    $orderCompleted->getOrder();
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
try {
    $orderCompleted->getItemsDB();
} catch (RuntimeException $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
$orderCompleted->setDate($formattedDate);
$orderCompleted->setCompleted(1);

try {
    $orderCompleted->updateOrder();
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
echo json_encode($orderCompleted);

exit();
