<?php
include_once '../../model/db.php';
include_once("orderProduct.php");

class Product implements JsonSerializable
{
    private $codproduct;
    private $name;
    private $description;
    private $price;
    private $img;
    private $category;


    private static $db; // Istanza della connessione al database

    // Costruttore
    public function __construct($codproduct = null, $name = null, $description = null, $price = null, $img = null, $category = null)
    {
        $this->codproduct = $codproduct;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->img = $img;
        $this->category = $category;
    }

    public function getCodProduct()
    {
        return $this->codproduct;
    }

    public function getName()
    {
        return $this->name;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function getPrice()
    {
        return $this->price;
    }
    public function getImg()
    {
        return $this->img;
    }
    public function getCategory()
    {
        return $this->category;
    }
    public function setCodProduct($codproduct)
    {
        $this->codproduct = $codproduct;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setPrice($price)
    {
        $this->price = $price;
    }

    public function setImg($img)
    {
        $this->img = $img;
    }

    public function setCategory($category)
    {
        $this->category = $category;
    }

    private static function initDb() //Controllata OK
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }
    }

    public function getProductDB() //OK29
    {
        if ($this->codproduct === null) {
            throw new InvalidArgumentException('Deve essere specificato l\'id del prodotto.');
        }
        try {
            self::initDb();
            $query = "SELECT * FROM product WHERE id = :id";
            $st = self::$db->prepare($query);
            $st->bindParam(':id', $this->codproduct);
            $st->execute();
            $result = $st->fetch(PDO::FETCH_ASSOC);


            if ($result === false) {
                return;
            }
            //Valorizzo l'istanza product
            $this->codproduct = $result['id'];
            $this->name = $result['name'];
            $this->description = $result['description'];
            $this->price = $result['price'];
            $this->img = $result['image'];
            $this->category = $result['category'];

            //Restituisco l'oggetto product
            return;
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }

    public static function getProducts($name, $category): array //OK29
    {
        $products = [];

        try {
            self::initDb();
            $query = "SELECT * FROM product WHERE 1=1";

            if ($name) {
                $query .= " AND name LIKE :name";
            }

            if ($category && $category !== "all") {
                $query .= " AND category = :category";
            }

            $st = self::$db->prepare($query);

            if ($name) {
                $namesearch = '%' . $name . '%';
                $st->bindParam(':name', $namesearch);
            }

            if ($category && $category !== "all") {
                $st->bindParam(':category', $category);
            }

            $st->execute();
            $result = $st->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
                $products[] = new self($row['id'], $row['name'], $row['description'], $row['price'], $row['image'], $row['category']);
            }
        } catch (PDOException $e) {
            error_log('Errore nel recupero dei prodotti: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli utenti: ' . $e->getMessage());
        }

        return $products;
    }


    public function insertProductDB() // OK29
    {
        try {
            self::initDb();

            $query = "INSERT INTO product (name, description, price, image, category) VALUES (:name, :description, :price, :image, :category)";
            $st = self::$db->prepare($query);

            $st->bindParam(':name', $this->name);
            $st->bindParam(':description', $this->description);
            $st->bindParam(':price', $this->price);
            $st->bindParam(':image', $this->img);
            $st->bindParam(':category', $this->category);

            // Esegui la query
            if ($st->execute()) {
                // Se l'inserimento ha avuto successo, imposto id prodotto
                $this->codproduct = self::$db->lastInsertId();
                return;
            } else {
                throw new RuntimeException('Errore durante l\'inserimento del prodotto.');
            }
        } catch (PDOException $e) {
            // Gestione errore di connessione al database
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }

    public static function deleteProduct($codproduct) //OK29
    {
        try {
            self::initDb();

            $query = "DELETE FROM product WHERE id = :codproduct";
            $st = self::$db->prepare($query);
            $st->bindParam(':codproduct', $codproduct);
            if (!$st->execute()) {
                throw new RuntimeException('Errore durante l\'esecuzione della query per l\'eliminazione del prodotto.');
            }
            // Controlla se è stata eliminata almeno una riga
            if ($st->rowCount() === 0) {
                throw new RuntimeException('Nessun prodotto trovato con l\'ID specificato.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }

    public function updateProductDB() //OK29
    {
        if ($this->codproduct === null) {
            throw new InvalidArgumentException('L\'ID del prodotto non è impostato. Non è possibile aggiornare un prodotto senza ID.');
        }
        try {
            self::initDb();
            $query = "UPDATE product SET name = :name, description = :description, price = :price, image = :image, category = :category WHERE id = :codproduct";
            $st = self::$db->prepare($query);

            // Bind dei parametri
            $st->bindParam(':name', $this->name);
            $st->bindParam(':description', $this->description);
            $st->bindParam(':price', $this->price);
            $st->bindParam(':image', $this->img);
            $st->bindParam(':category', $this->category);
            $st->bindParam(':codproduct', $this->codproduct);

            // Esegui la query
            if ($st->execute()) {
                return; // Indica che l'aggiornamento è avvenuto con successo
            } else {
                // Gestione dell'errore durante l'esecuzione della query
                throw new RuntimeException('Impossibile aggiornare il prodotto nel database.');
            }
        } catch (PDOException $e) {
            error_log('Errore nel recupero dei prodotti: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero dei prodotti: ' . $e->getMessage());
        }
    }

    public function jsonSerialize(): mixed
    {
        return [
            'codproduct' => $this->codproduct,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'img' => $this->img,
            'category' => $this->category
        ];
    }
}
