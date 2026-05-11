<?php
include_once '../../model/db.php';
include_once("../../model/product/product.php");
include_once("../../model/product/orderProduct.php");

class Wishlist implements JsonSerializable
{
    private $user;
    private $products;

    private static $db;

    // Costruttore
    public function __construct($user = null,)
    {
        $this->user = $user;
        $this->products = [];
    }

    public function getUser()
    {
        return $this->user;
    }
    public function getProducts(): array
    {
        return $this->products;
    }
    private static function initDb()
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }
    }



    public function getWishlist() //OK29
    {
        if ($this->user === null) {
            throw new InvalidArgumentException('Deve essere specificato l\'id per recuperare la wihslist).');
        }
        try {
            self::initDb();


            $query = "SELECT * FROM wishlist WHERE 1=1";

            if ($this->user !== null) {
                $query .= " AND user = :user";
            }
            $st = self::$db->prepare($query);

            if ($this->user !== null) {
                $st->bindParam(':user', $this->user, PDO::PARAM_INT);
            }
            $st->execute();
            $results = $st->fetchAll(PDO::FETCH_ASSOC);
            $this->products = [];
            if ($results) {
                foreach ($results as $result) {
                    $prod = new Product($result['product']);
                    $prod->getProductDB();
                    if ($prod) {
                        $this->products[] = $prod;
                    }
                }
            }
            return;
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }

    public function addProduct($product_id) //OK29
    {

        try {
            self::initDb();

            $query = "INSERT INTO wishlist (user, product) VALUES (:user, :product)";
            $st = self::$db->prepare($query);
            $st->bindParam(':user', $this->user, PDO::PARAM_INT);
            $st->bindParam(':product', $product_id, PDO::PARAM_INT);
            // Esegui la query
            if ($st->execute()) {
                return;
            } else {
                throw new RuntimeException('Errore durante l\'inserimento prodotto in wishlist.');
            }
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }


    public function deleteProduct($product_id)//OK29
    {
        try {
            self::initDb();

            $query = "DELETE FROM wishlist WHERE user = :user AND product = :product";
            $st = self::$db->prepare($query);
            $st->bindParam(':user', $this->user, PDO::PARAM_INT);
            $st->bindParam(':product', $product_id, PDO::PARAM_INT);
            // Esegui la query
            if (!$st->execute()) {
                throw new RuntimeException('Errore durante l\'esecuzione della query per l\'eliminazione del prodotto nella wishlist.');
            }
            // Controlla se è stata eliminata almeno una riga
            if ($st->rowCount() === 0) {
                throw new RuntimeException('Nessun prodotto o utente trovato nella wishlist.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }


    public function jsonSerialize(): mixed
    {
        return [
            'user' => $this->user,
            'products' => $this->products,

        ];
    }
}
