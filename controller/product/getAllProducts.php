<?php
include_once "../ensureLogin.php";
include_once("../../model/product/product.php");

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

// Recupera i prodotti
try {
    $products = Product::getProducts(null, null);
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

$response = [];

// Aggiungi le informazioni dei prodotti all'array di risposta
foreach ($products as $product) {
    $response[] = [
        'product' => [
            'codproduct' => $product->getCodProduct(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice(),
            'image' => $product->getImg(),
            'category' => $product->getCategory(),
        ]
    ];
}


echo json_encode($response);
exit;
