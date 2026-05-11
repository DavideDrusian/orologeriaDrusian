<?php
include_once '../../model/db.php';
include_once '../../model/order/order.php';
include_once 'product.php';

class OrderProduct implements JsonSerializable
{
    private $order;
    private $product;
    private $quantity;
    private static $db;

    // Costruttore
    public function __construct($order = null, Product $product = null, int $quantity = null)
    {
        $this->order = $order;
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function getOrder(): Order
    {
        return $this->order;
    }
    public function getProduct(): Product
    {
        return $this->product;
    }
    public function getQuantity(): int
    {
        return $this->quantity;
    }
    private static function initDb()
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }
    }


    // Metodo per aggiungere una riga alla tabella orderProduct
    public function addOrderProduct(): void //OK29
    {
        try {
            self::initDb();

            $product_id = $this->product->getCodProduct();
            $query = "INSERT INTO orderProduct (order_id, product_id, quantity) VALUES (:order_id, :product_id, :quantity)";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->order);
            $st->bindParam(':product_id', $product_id);
            $st->bindParam(':quantity', $this->quantity);
            // Esegui la query
            if ($st->execute()) {
                return;
            } else {
                throw new RuntimeException('Errore durante l\'inserimento di orderProduct.');
            }
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }

    // Metodo per aggiornare una riga della tabella orderProduct
    public function updateOrderProduct(): void //OK29
    {
        if ($this->product->getCodProduct() === null && $this->order === null) {
            throw new InvalidArgumentException('Parametri order e id product non impostati, impossibile fare update');
        }
        try {
            self::initDb();

            $product_id = $this->product->getCodProduct();
            $query = "UPDATE orderProduct SET quantity = :quantity WHERE order_id = :order_id AND product_id = :product_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->order);
            $st->bindParam(':product_id', $product_id);
            $st->bindParam(':quantity', $this->quantity);
            // Esegui la query
            if ($st->execute()) {
                return; // Indica che l'aggiornamento è avvenuto con successo
            } else {
                // Gestione dell'errore durante l'esecuzione della query
                throw new RuntimeException('Impossibile aggiornare orderProduct nel database.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore database: ' . $e->getMessage());
        }
    }

    // Metodo per eliminare una riga dalla tabella orderProduct
    public  function deleteOrderProduct(): void // OK29
    {
        try {
            self::initDb();

            $product_id = $this->product->getCodProduct();
            $query = "DELETE FROM orderProduct WHERE order_id = :order_id AND product_id = :product_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->order);
            $st->bindParam(':product_id', $product_id);
           // $st->execute();
            if (!$st->execute()) {
                throw new RuntimeException('Errore durante l\'esecuzione della query per l\'eliminazione di orderProduct.');
            }
            if ($st->rowCount() === 0) {
                throw new RuntimeException('Nessun orderProduct trovato con i parametri specificati.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }

    // Metodo per recuperare tutte le righe della tabella orderProduct
//NON VENGONO MAI USATI????????? 
    public static function getOrderProducts(int $order_id): array
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }

        try {
            $query = "SELECT * FROM orderProduct WHERE order_id = :order_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $st->execute();
            $rows = $st->fetchAll(PDO::FETCH_ASSOC);

            // Se non ci sono righe, restituisce un array vuoto
            if (empty($rows)) {
                return [];
            }

            $orderProducts = [];
            foreach ($rows as $row) {
                $product = new Product($row['id'], null, null, null, null, null);
                $product->getProductDB(); // DA IMPLEMENTARE 
                // $product = Product::getProductById($row['product_id']);
                $orderProduct = new self($row['order_id'], $product, $row['quantity']);
                $orderProducts[] = $orderProduct;
            }

            return $orderProducts;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage(), 0);
            echo "<p>Sorry, a database error occurred. Please try again later.</p>";
            return [];
        }
    }

    // Metodo per recuperare la riga di un prodotto dalla tabella orderProduct

    public function getOrderProduct()
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }

        try {
            $codprod =$this->product->getCodProduct();
            $query = "SELECT * FROM orderProduct WHERE order_id = :order_id AND product_id = :product_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':product_id',$codprod );
            $st->bindParam(':order_id', $this->order, PDO::PARAM_INT);
            $st->execute();
            $row = $st->fetch(PDO::FETCH_ASSOC);

            // Se non ci sono righe, restituisce un array vuoto
            if (empty($rows)) {
                return null;
            }
            $product = new Product($row['id'], null, null, null, null, null);
            $product->getProductDB(); // DA IMPLEMENTARE 
            // $product = Product::getProductById($row['product_id']);
            $orderProduct = new self($row['order_id'], $product, $row['quantity']);
            return $orderProduct;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage(), 0);
            echo "<p>Sorry, a database error occurred. Please try again later.</p>";
            return null;
        }
    }


    public function jsonSerialize(): mixed
    {
        return [
            'order' => $this->order,
            'product' => $this->product->jsonSerialize(),
            'quantity' => $this->quantity
        ];
    }
}
