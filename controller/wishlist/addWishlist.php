<?php
include_once "../ensureLogin.php";
include_once("../../model/wishlist/wishlist.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only POST requests.");
}

ensure_logged_in();
header("Content-type: application/json");

$user_id =  $_SESSION['user_id'];

$product_id = isset($_POST["product_id"]) ? filter_var($_POST["product_id"], FILTER_SANITIZE_NUMBER_INT) : null;

if ($product_id === null) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Prodotto mancante.']);
    exit;
}
try {
    $wishlist = new Wishlist($user_id);
    $wishlist->getWishlist();  // Ottiene la wishlist dell'utente
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}


if ($wishlist != NULL) {
    $productExistsInWishlist = false;
    $products = $wishlist->getProducts();

    // Ciclare su ogni prodotto nella wishlist per verificare se esiste già
    foreach ($products as $prod) {
        $prodId = $prod->getCodProduct();
        if ((int) $prodId === (int) $product_id) {
            $productExistsInWishlist = true;
            break;  // Interrompe il ciclo se il prodotto esiste già
        }
    }

    if (!$productExistsInWishlist) {
        try {
            // Aggiungi il prodotto alla wishlist
            $wishlist->addProduct($product_id); 
            echo json_encode([
                'status' => true,
                'message' => 'Prodotto aggiunto alla wishlist.'
            ]);
            exit; 
        } catch (RuntimeException $e) {
            // Gestione errori di connessione al database o errori PDO
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
            exit;
        }
       
    } else {
        // Il prodotto esiste già nella wishlist
        header("Content-type: application/json");
        echo json_encode([
            'status' => true,
            'message' => 'Prodotto già nella wishlist.'
        ]);
        exit;    }
} else {
    // Nessuna wishlist trovata, crea una nuova e aggiungi il prodotto
    $wishlist = new Wishlist($user_id);
    try {
        // Aggiungi il prodotto alla wishlist
        $wishlist->addProduct($product_id); 
        echo json_encode([
            'status' => true,
            'message' => 'Wishlist create e prodotto aggiunto alla wishlist.'
        ]);
        exit; 
    } catch (RuntimeException $e) {
        // Gestione errori di connessione al database o errori PDO
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        exit;
    }
}
