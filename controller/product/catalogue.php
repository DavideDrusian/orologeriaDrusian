<?php
session_start();
include_once("../../model/product/product.php");
include_once("../../model/wishlist/wishlist.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
}

header("Content-type: application/json");

// Filtraggio dei parametri
$cercanomeprodotto = htmlspecialchars($_GET["cercanomeprodotto"] ?? "", ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars($_GET["category"] ?? "", ENT_QUOTES, 'UTF-8');


// Recupera i prodotti
try {
    $catalogo = Product::getProducts($cercanomeprodotto, $category);
} catch (RuntimeException $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}
// Recupera l'ID dell'utente loggato
$user_id = $_SESSION['user_id'] ?? null;


$wishlistprod = [];
if ($user_id) {
    $wishlist = new Wishlist($user_id);
    
    // Verifica che getWishlist() non ritorni NULL o vuoto
    $wishlist->getWishlist();

    if ($wishlist->getProducts()) {
        foreach ($wishlist->getProducts() as $product) {
            $wishlistprod[] = $product->getCodProduct();  // Assicurati che getCodProduct() esista
        }
    }
}


// Crea un array per la risposta finale
$response = [];
foreach ($catalogo as $product) {
    $codproduct = $product->getCodProduct(); // Assicurati che getCodProduct() esista
    // Controlla se il prodotto è nella wishlist
   
        $isInWishlist = in_array($codproduct, $wishlistprod) ? 1 : 0;
    
    // Aggiungi informazioni sul prodotto e se è nella wishlist
    $response[] = [
        'codproduct' => $codproduct,
        'name' => $product->getName(),              // Assicurati che getName() esista
        'description' => $product->getDescription(), // Assicurati che getDescription() esista
        'price' => $product->getPrice(),             // Assicurati che getPrice() esista
        'img' => $product->getImg(),                // Assicurati che getImage() esista
        'wishlist' => $isInWishlist
    ];
}

echo json_encode($response);
exit;
