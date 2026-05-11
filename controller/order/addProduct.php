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

$product_id = isset($_POST["product_id"]) ? filter_var($_POST["product_id"], FILTER_SANITIZE_NUMBER_INT) : null;
$quantity = isset($_POST["quantity"]) ? filter_var($_POST["quantity"], FILTER_SANITIZE_NUMBER_INT) : null;


if ($product_id === null || $quantity === null) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Missing product_id or quantity.']);
    exit;
}

try {
    $order = new Order(null, $user_id, null, 0, null);
    $order->getOrder(); // Recupera l'ordine dal database
    
} catch (Exception $e) {
    // Gestione di altri errori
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
    // Gestione di altri errori
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    exit;
}

if ($order->getId() != null) {
    // Se l'ordine esiste già (c'è un carrello aperto)
    $productExistsInOrder = false;
    $orderItems = $order->getItems(); // Ottiene tutti i prodotti associati all'ordine
    // Ciclare su ogni prodotto nell'ordine per verificare se esiste già
    foreach ($orderItems as $orderProduct) {
        $itemsId = $orderProduct->getProduct()->getCodProduct();

        if ((int) $itemsId === (int) $product_id) {
            //Prodotto già nel carrello. Aggiornamento della quantità
            $productExistsInOrder = true;
            $newQuantity = $orderProduct->getQuantity() + $quantity;

            $totalPrice = $order->getTotalprice();
            $totalPrice += ($orderProduct->getProduct()->getPrice() * $quantity);
            $order->setTotalPrice($totalPrice);
            try {
                $order->updateOrder();
            } catch (Exception $e) {
                // Gestione di altri errori
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
            try {
                $orderProduct = new OrderProduct($order->getId(), $product, $newQuantity); // 1 è la quantità da aggiungere
                $orderProduct->updateOrderProduct();
            } catch (Exception $e) {
                // Gestione di altri errori
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => $e->getMessage()]);
                exit;
            }
            echo json_encode([
                'status' => true,
                'message' => 'Quantità aggiornata nel carrello per il prodotto aggiunto.'
            ]);
            exit;
        }
    }
    if (!$productExistsInOrder) {
        // Se il prodotto non esiste nel carrello. Aggiunta prodotto nel carrello
        try {
            $orderProduct = new OrderProduct($order->getId(), $product, $quantity); // 1 è la quantità da aggiungere
            $orderProduct->addOrderProduct();
        } catch (RuntimeException $e) {
            // Gestione errori di connessione al database o errori PDO
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
            exit;
        }
        $totalPrice = $order->getTotalprice();
        $totalPrice += ($orderProduct->getProduct()->getPrice() * $quantity);
        $order->setTotalPrice($totalPrice);
        try {
            $order->updateOrder();
        } catch (Exception $e) {
            // Gestione di altri errori
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
            exit;
        }
        echo json_encode([
            'status' => true,
            'message' => 'Prodotto aggiunto al carrello esistente.'
        ]);
        exit;
    }
} else {
    // Se l'ordine non esiste viene creato un nuovo ordine e aggiunto il prodotto.

    $user_id = $_SESSION["user_id"];
    try {
        $order = new Order(null, $user_id, null, 0, null);
        $order->addOrder();
    } catch (RuntimeException $e) {
        // Gestione di altri errori
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        exit;
    }
    try {
        $orderProduct = new OrderProduct($order->getId(), $product, $quantity);
        $orderProduct->addOrderProduct();
    } catch (RuntimeException $e) {
        // Gestione di altri errori
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        exit;
    }
    $totalPrice = $product->getPrice() * $quantity;
    $order->setTotalPrice($totalPrice);
    try {
        $order->updateOrder();
    } catch (Exception $e) {
        // Gestione di altri errori
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        exit;
    }
    echo json_encode([
        'status' => true,
        'message' => 'Ordine creato e prodotto aggiunto.'
    ]);
    exit;
}
