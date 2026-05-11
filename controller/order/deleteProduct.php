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

// Verifica che product_id e order_id siano impostati
$product_id = filter_var($_POST["product_id"], FILTER_SANITIZE_NUMBER_INT);
if ($product_id == false) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'ID prodotto mancante.'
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


// Creazione dell'ordine temporaneo e recupero dell'ordine completo
try {
    $order = new Order($order_id, $user_id);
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
    $product = new Product($product_id, null, null, null, null, null);
    $product->getProductDB();
} catch (Exception $e) {
    // Gestione errori di connessione al database o errori PDO
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

// Controllo se l'oggetto ordine è stato recuperato correttamente

$orderItems = $order->getItems(); // Ottiene tutti i prodotti associati all'ordine
// Ciclare su ogni prodotto nell'ordine per verificare se esiste già
foreach ($orderItems as $orderProduct) {
    $itemsId = $orderProduct->getProduct()->getCodProduct();
    if ((int) $itemsId === (int) $product_id) {
        //Prodotto trovato da eliminare dall'ordine
        if ($orderProduct->getQuantity() > 1) {
            // Aggiornare la quantità del prodotto esistente
            $newQuantity = $orderProduct->getQuantity() - 1; // Diminuisci la quantità di 1
            $orderProduct = new OrderProduct($order->getId(), $product, $newQuantity);
            try {
                $orderProduct->updateOrderProduct();
            } catch (Exception $e) {
                // Gestione errori di connessione al database o errori PDO
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
            $totalPrice = $order->getTotalprice();
            $totalPrice -= $product->getPrice();
            $order->setTotalPrice($totalPrice);
            try {
                $order->updateOrder();
                echo json_encode([
                    'status' => true,
                    'message' => 'Quantità prodotto aggiornata nel carrello.'
                ]);
                exit;
            } catch (Exception $e) {
                // Gestione errori di connessione al database o errori PDO
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
        } else {
            // Eliminare il prodotto dal carello.
            try {
                $orderProduct = new OrderProduct($order->getId(), $product);
                $orderProduct->deleteOrderProduct();
            } catch (RuntimeException $e) {
                // Gestione errori di connessione al database o errori PDO
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
            try {
                $order->getOrder();
            } catch (Exception $e) {
                // Gestione errori di connessione al database o errori PDO
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }

            $totalPrice = $order->getTotalprice();
            $totalPrice -= $product->getPrice();
            $order->setTotalPrice($totalPrice);
            try {
                $order->updateOrder();
            } catch (Exception $e) {
                // Gestione errori di connessione al database o errori PDO
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
            if (count($order->getItems()) === 0) {
                //Se era l'ultimo prodotto nell'ordine cancello l'ordine.
                try {
                    $order->deleteOrder();
                    echo json_encode([
                        'status' => true,
                        'message' => 'Prodotto e Ordine eliminti con successo.'
                    ]);
                    exit;
                } catch (RuntimeException $e) {
                    // Gestione errori di connessione al database o errori PDO
                    http_response_code(500);
                    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                    exit;
                }
            } else {
                echo json_encode([
                    'status' => true,
                    'message' => 'Prodotto eliminato con successo dall\'ordine.'
                ]);
                exit;
            }
        }
    }
}
