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

$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

if ($product_id === false) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'ID prodotto non valido.']);
    exit;
}

$name = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['name']);
$description = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['description']);
$price=filter_var($_POST["price"], FILTER_SANITIZE_NUMBER_FLOAT);
$img = preg_replace("/[^a-zA-Z0-9\s.]/", "", $_POST['img']);
$category = preg_replace("/[^a-zA-Z0-9\s]/", "", $_POST['category']);

// Funzione per aggiornare il prodotto
$product = new Product($product_id);
$product->getProductDB();
$product->setName($name);
$product->setDescription($description);
$product->setPrice($price);
$product->setImg($img);
$product->setCategory($category);

try {
    $product->updateProductDB();
} catch (Exception $e) {
    // Gestione degli errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

echo json_encode([
    'status' => true,
    'message' => 'Prodotto aggiornato con successo.'
]);

exit();
