<?php
include_once "../ensureLogin.php";
include_once("../../model/product/product.php");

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

$name = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['name']);
$description = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['description']);
$price=filter_var($_POST["price"], FILTER_SANITIZE_NUMBER_FLOAT);
$image = preg_replace("/[^a-zA-Z0-9\s.]/", "", $_POST['image']);
$category = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['category']);




// Crea un oggetto Product
$product = new Product(null, $name, $description, $price, $image, $category);

try {
    $product->insertProductDB();
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

echo json_encode([
    'status' => true,
    'product' => $product // Assicurati che $product sia un array o un oggetto serializzabile in JSON
]);



exit();
