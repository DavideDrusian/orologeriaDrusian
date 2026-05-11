<?php


include_once("../../model/product/product.php");
include_once("../../model/product/orderProduct.php");
include_once '../../model/db.php';
class Order implements JsonSerializable
{
    private $id;
    private $user;
    private $totalprice;
    private $completed;
    private $date;
    private $items;

    private static $db; // Istanza della connessione al database

    public function __construct($id = null, $user = null, $totalprice = null, $completed = null, $date = null)
    {
        $this->id =  $id;
        $this->user = $user;
        $this->totalprice = $totalprice;
        $this->completed = $completed;
        $this->date = $date;
        $this->items = [];
    }
    public function getId()
    {
        return $this->id;
    }
    public function getUser()
    {
        return $this->user;
    }
    public function getTotalprice()
    {
        return $this->totalprice;
    }
    public function getCompleted()
    {
        return $this->completed;
    }
    public function getDate()
    {
        return $this->date;
    }
    public function getItems()
    {
        return $this->items;
    }
    public function setTotalPrice($totalprice)
    {
        $this->totalprice = $totalprice;
    }
    public function setCompleted($completed)
    {
        $this->completed = $completed;
    }
    public function setDate($date)
    {
        $this->date = $date;
    }
    private static function initDb() //Controllata OK
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }
    }


    public function addOrder() //OK29
    {
        try {
            self::initDb();

            $query = "INSERT INTO orders (user, totalPrice, completed, date) VALUES (:user_id, :totalPrice, :completed, :date)";
            $st = self::$db->prepare($query);
            $st->bindParam(':user_id', $this->user, PDO::PARAM_INT);
            $st->bindParam(':totalPrice', $this->totalprice, PDO::PARAM_STR);
            $st->bindParam(':completed', $this->completed, PDO::PARAM_INT);
            $st->bindParam(':date', $this->date, PDO::PARAM_STR);
            // Esegui la query
            if ($st->execute()) {
                // Se l'inserimento ha avuto successo, imposto l'id dell'ordine
                $this->id = self::$db->lastInsertId();
                return;
            } else {
                throw new RuntimeException('Errore durante l\'inserimento dell\'ordine.');
            }
        } catch (PDOException $e) {
            // Gestione degli errori del database
            //error_log("Database error: " . $e->getMessage(), 0);
            //return ['success' => false, 'message' => 'Database error occurred.'];
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }


    public  function deleteOrder() //Ok29
    {
        try {
            self::initDb();

            $query = "DELETE FROM orders WHERE id = :order_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->id, PDO::PARAM_INT);
            // Esegui la query
            if (!$st->execute()) {
                throw new RuntimeException('Errore durante l\'esecuzione della query per l\'eliminazione dell\'ordine.');
            }
            if ($st->rowCount() === 0) {
                throw new RuntimeException('Nessun ordine trovato con l\'ID specificato.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }

    public function getOrder() //OK29
    {
        // Verifica che esista almeno un criterio di ricerca (ad es. ID o email)
        if ($this->id === null && $this->user === null) {
            throw new InvalidArgumentException('Deve essere specificato almeno un criterio di ricerca (ID o user).');
        }
        try {
            self::initDb();
            // Inizializza la query di base
            $query = "SELECT * FROM orders WHERE 1=1";
            $params = [];

            // Aggiungi dinamicamente i filtri alla query in base ai campi presenti nell'oggetto
            if ($this->id !== null) {
                $query .= " AND id = :id";
                $params[':id'] = $this->id;
            }
            if ($this->user !== null) {
                $query .= " AND user = :user_id";
                $params[':user_id'] = $this->user;
            }
            if ($this->totalprice !== null) {
                $query .= " AND totalPrice = :totalprice";
                $params[':totalprice'] = $this->totalprice;
            }
            if ($this->completed !== null) {
                $query .= " AND completed = :completed";
                $params[':completed'] = $this->completed;
            }
            if ($this->date !== null) {
                $query .= " AND date = :date";
                $params[':date'] = $this->date;
            }

            // Prepara la query SQL
            $st = self::$db->prepare($query);

            // Associa i parametri con i loro valori
            foreach ($params as $key => $value) {
                $st->bindValue($key, $value);
            }

            // Esegui la query
            $st->execute();

            $orderData = $st->fetch(PDO::FETCH_ASSOC);
            if ($orderData === false) {
                return;
            }

            // Prendi i dati dell'utente e valorizza l'istanza dell'oggetto
            $this->id = $orderData['id'];
            $this->user = $orderData['user'];
            $this->totalprice = $orderData['totalPrice'];
            $this->completed = $orderData['completed'];
            $this->date = $orderData['date'];
            return;
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }

    public function updateOrder(): void //OK29
    {
        if ($this->id === null) {
            throw new InvalidArgumentException('L\'ID dell\'ordine non è impostato. Non è possibile aggiornare un ordine senza specificare l\'Id.');
        }
        try {
            self::initDb();
            $query = "UPDATE orders SET totalPrice = :totalPrice, completed = :completed, date = :date 
                      WHERE id = :order_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->id, PDO::PARAM_INT);
            $st->bindParam(':totalPrice', $this->totalprice, PDO::PARAM_STR);
            $st->bindParam(':completed', $this->completed, PDO::PARAM_INT);
            $st->bindParam(':date', $this->date, PDO::PARAM_STR);
            // Esegui la query
            if ($st->execute()) {
                return; // Indica che l'aggiornamento è avvenuto con successo
            } else {
                // Gestione dell'errore durante l'esecuzione della query
                throw new RuntimeException('Impossibile aggiornare l\'ordine nel database.');
            }
        } catch (PDOException $e) {
            error_log('Errore nel recupero degli ordini: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli ordini: ' . $e->getMessage());
        }
    }
    public static function getOrders($userID) //OK29
    {
        try {
            self::initDb();
            // Inizializza la query di base
            $query = "SELECT * FROM orders WHERE completed IN (1,2)";
            $params = [];

            if ($userID !== null) {
                $query .= " AND user = :user_id";
                $params[':user_id'] = $userID;
            }

            // Prepara la query SQL
            $st = self::$db->prepare($query);

            // Associa i parametri con i loro valori
            foreach ($params as $key => $value) {
                $st->bindValue($key, $value);
            }

            // Esegui la query
            $st->execute();

            // Recupera tutti i risultati
            $results = $st->fetchAll(PDO::FETCH_ASSOC);

            // Inizializza un array per contenere gli ordini
            $orders = [];

            // Per ogni risultato, crea un oggetto Order e aggiungilo all'array
            foreach ($results as $result) {
                $order = new Order(
                    $result['id'],
                    $result['user'],
                    $result['totalPrice'],
                    $result['completed'],
                    $result['date']
                );
                // Popola l'ordine con i prodotti associati
                $order->getItemsDB();
                $orders[] = $order;
            }
            return $orders;
        } catch (PDOException $e) {
            error_log('Errore nel recupero degli ordini: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli ordini: ' . $e->getMessage());
        }
    }

    public function isEmptyOrder()//OK 29
    {
        try {
            self::initDb();

            // Controlliamo se ci sono righe nella tabella orderProduct con l'id dell'ordine corrente
            $query = "SELECT COUNT(*) FROM orderProduct WHERE order_id = :order_id";
            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->id, PDO::PARAM_INT);
            $st->execute();
            $count = $st->fetchColumn();
            //Restituisce true se count è uguale a 0
            return $count == 0;
        } catch (PDOException $e) {
            error_log('Errore nel recupero degli ordini: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli ordini: ' . $e->getMessage());
        }
    }

    public function getItemsDB()//OK29
    {
        try {
            self::initDb();
            $query = "SELECT p.*, op.quantity FROM orderProduct op JOIN product p ON op.product_id = p.id
                   WHERE op.order_id = :order_id;";

            $st = self::$db->prepare($query);
            $st->bindParam(':order_id', $this->id, PDO::PARAM_INT);
            $st->execute();
            $result = $st->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row) {
                $product = new Product($row['id'], $row['name'], $row['description'], $row['price'], $row['image'], $row['category']);
                $quantity = $row['quantity'];
                $item = new OrderProduct($this->id, $product, $quantity);
                $this->items[] = $item;
            }
        } catch (PDOException $e) {
            error_log('Errore nel recupero dei prodotti per l\'ordine : ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero dei prodotti per l\'ordine : ' . $e->getMessage());
        }
    }
    public static function getOrderCountByUser($userId)//OOK29
    {
        try {
            self::initDb();

            $query = "SELECT COUNT(*) as orderCount FROM orders WHERE user = :user_id";
            $st = self::$db->prepare($query);
            $st->bindValue(':user_id', $userId);
            $st->execute();

            $result = $st->fetch(PDO::FETCH_ASSOC);
            return $result['orderCount'] ?? 0;
        } catch (PDOException $e) {
            throw new RuntimeException('Errore nel recupero del numero ordini : ' . $e->getMessage());
        }
    }
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'user' => $this->user,
            'totalprice' => $this->totalprice,
            'completed' => $this->completed,
            'date' => $this->date,
            'products' => $this->items
        ];
    }
}
