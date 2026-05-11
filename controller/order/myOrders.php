<?php
include_once "../ensureLogin.php";
include_once("../../model/order/order.php");
include_once("../../model/product/product.php");
include_once("../../model/product/orderProduct.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
}

ensure_logged_in();
header("Content-type: application/json");

$user_id = $_SESSION["user_id"];
try {
    $myorders = Order::getOrders($user_id);
    echo json_encode($myorders);
    exit();
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
