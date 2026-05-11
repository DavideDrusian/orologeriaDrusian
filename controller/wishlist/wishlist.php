<?php
include_once "../ensureLogin.php";
include_once("../../model/wishlist/wishlist.php");

if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] != "GET") {
    http_response_code(400);
    die("ERROR 400: Invalid request - This service accepts only GET requests.");
}

ensure_logged_in();
$user_id = $_SESSION['user_id'];

header("Content-type: application/json");
try {
    $wishlist = new Wishlist($user_id);
    $wishlist->getWishlist();
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

if ($wishlist) {
    echo json_encode($wishlist);
} else {
    echo json_encode(array());
}
