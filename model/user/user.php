<?php
include_once '../../model/db.php';

class User implements JsonSerializable
{
    private $id;
    private $name;
    private $surname;
    private $address;
    private $phone;
    private $mail;
    private $password;
    private $role;

    private static $db; // Istanza della connessione al database

    public function __construct($id = null, $name = null, $surname = null, $address = null, $phone = null, $mail = null, $password = null, $role = 'user')
    {
        $this->id = $id;
        $this->name = $name;
        $this->surname = $surname;
        $this->address = $address;
        $this->phone = $phone;
        $this->mail = $mail;
        $this->password = $password;
        $this->role = $role;
    }

    public function getId()
    {
        return $this->id;
    }
    public function getMail()
    {
        return $this->mail;
    }
    public function getAddress()
    {
        return $this->address;
    }
    public function getPhone()
    {
        return $this->phone;
    }
    public function getName()
    {
        return $this->name;
    }
    public function getSurname()
    {
        return $this->surname;
    }
    public function getRole()
    {
        return $this->role;
    }
    // Setter methods
    public function setId($id)
    {
        $this->id = $id;
    }

    public function setMail($mail)
    {
        $this->mail = $mail;
    }

    public function setAddress($address)
    {
        $this->address = $address;
    }

    public function setPhone($phone)
    {
        $this->phone = $phone;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setSurname($surname)
    {
        $this->surname = $surname;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function setRole($role)
    {
        $this->role = $role;
    }
    private static function initDb() //Controllata OK
    {
        if (!self::$db) {
            self::$db = dbConnection();
        }
    }

    public function getUserDB()
    {
        // Verifica che esista almeno un criterio di ricerca (ad es. ID o email)
        if ($this->id === null && $this->mail === null) {
            throw new InvalidArgumentException('Deve essere specificato almeno un criterio di ricerca (ID o email).');
        }
        try {
            self::initDb();

            // Prepara la query in base ai campi valori(zzati
            $query = "SELECT * FROM user WHERE ";
            if ($this->id !== null) {
                $query .= "id = :id";
            } elseif ($this->mail !== null) {
                $query .= "mail = :mail";
            }

            // Prepara la dichiarazione SQL
            $stmt = self::$db->prepare($query);

            // Associa il parametro in base al criterio di ricerca
            if ($this->id !== null) {
                $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            } elseif ($this->mail !== null) {
                $stmt->bindParam(':mail', $this->mail, PDO::PARAM_STR);
            }

            // Esegui la query
            $stmt->execute();

            // Ottieni il risultato della query
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($userData === false) {
                return;
            }

            // Prendi i dati dell'utente e valorizza l'istanza dell'oggetto
            $this->id = $userData['id'];
            $this->name = $userData['name'];
            $this->surname = $userData['surname'];
            $this->address = $userData['address'];
            $this->phone = $userData['phone'];
            $this->mail = $userData['mail'];
            $this->password = $userData['password'];
            $this->role = $userData['role'];

            // Ritorna l'oggetto User
            return;
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }
    public function saveUserDb()
    {
        try {
            self::initDb();

            // Prepara la query per inserire l'utente nel database
            $query = "INSERT INTO user (name, surname, address, phone, mail, password, role) 
                  VALUES (:name, :surname, :address, :phone, :mail, :password, :role)";

            // Prepara la dichiarazione SQL
            $stmt = self::$db->prepare($query);

            // Hash della password per la sicurezza
            $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

            // Associa i parametri
            $stmt->bindParam(':name', $this->name, PDO::PARAM_STR);
            $stmt->bindParam(':surname', $this->surname, PDO::PARAM_STR);
            $stmt->bindParam(':address', $this->address, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $this->phone, PDO::PARAM_STR);
            $stmt->bindParam(':mail', $this->mail, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':role', $this->role, PDO::PARAM_STR);

            // Esegui la query
            if ($stmt->execute()) {
                // Se l'inserimento ha avuto successo, puoi anche impostare l'ID dell'utente
                $this->id = self::$db->lastInsertId();
                return;
            } else {
                throw new RuntimeException('Errore durante l\'inserimento dell\'utente.');
            }
        } catch (PDOException $e) {
            // Gestione errore di connessione al database o problemi con la query
            throw new RuntimeException("Errore durante la connessione al database: " . $e->getMessage());
        }
    }


    public static function deleteUser($user_id)
    {
        try {
            self::initDb();
    
            $query = "DELETE FROM user WHERE id = :user_id";
            $stmt = self::$db->prepare($query);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    
            // Esegui la query
            if (!$stmt->execute()) {
                throw new RuntimeException('Errore durante l\'esecuzione della query per l\'eliminazione dell\'utente.');
            }
    
            // Controlla se è stata eliminata almeno una riga
            if ($stmt->rowCount() === 0) {
                throw new RuntimeException('Nessun utente trovato con l\'ID specificato.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }
    
    public function verifyPassword($inputPassword)
    {
        return password_verify($inputPassword, $this->password);
    }

    public static function updatePassword($email, $newPassword)
    {
        try {
            self::initDb();


            $query = "UPDATE user SET password = :password WHERE mail = :mail";
            $stmt = self::$db->prepare($query);
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':mail', $email, PDO::PARAM_STR);

            if (!$stmt->execute()) {
                throw new RuntimeException('Errore durante l\'aggiornamento della password.');
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Errore del database: ' . $e->getMessage());
        }
    }

    public static function getUsers()
    {
        try {
            self::initDb();

            $query = "SELECT * FROM user";
            $stmt = self::$db->prepare($query);
            $stmt->execute();

            $userData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $users = [];
            foreach ($userData as $data) {
                $users[] = new User(
                    $data['id'],
                    $data['name'],
                    $data['surname'],
                    $data['address'],
                    $data['phone'],
                    $data['mail'],
                    null,
                    $data['role']
                );
            }

            return $users;
        } catch (PDOException $e) {
            error_log('Errore nel recupero degli utenti: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli utenti: ' . $e->getMessage());
        }
    }



    public function updateUser()
    {
        if ($this->id === null) {
            throw new InvalidArgumentException('L\'ID dell\'utente non è impostato. Non è possibile aggiornare un utente senza ID.');
        }
        try {
            self::initDb();

            // Prepara la query per aggiornare i dettagli dell'utente nel database
            $query = "UPDATE user 
              SET name = :name, 
                  surname = :surname, 
                  address = :address, 
                  phone = :phone, 
                  mail = :mail, 
                  role = :role 
              WHERE id = :id";

            // Prepara la dichiarazione SQL
            $stmt = self::$db->prepare($query);

            // Associa i parametri
            $stmt->bindParam(':name', $this->name, PDO::PARAM_STR);
            $stmt->bindParam(':surname', $this->surname, PDO::PARAM_STR);
            $stmt->bindParam(':address', $this->address, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $this->phone, PDO::PARAM_STR);
            $stmt->bindParam(':mail', $this->mail, PDO::PARAM_STR);
            $stmt->bindParam(':role', $this->role, PDO::PARAM_STR);
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

            // Esegui la query
            if ($stmt->execute()) {
                return; // Indica che l'aggiornamento è avvenuto con successo
            } else {
                // Gestione dell'errore durante l'esecuzione della query
                throw new RuntimeException('Impossibile aggiornare l\'utente nel database.');
            }
        } catch (PDOException $e) {

            error_log('Errore nel recupero degli utenti: ' . $e->getMessage());
            throw new RuntimeException('Errore nel recupero degli utenti: ' . $e->getMessage());
        }
    }


    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'surname' => $this->surname,
            'address' => $this->address,
            'phone' => $this->phone,
            'mail' => $this->mail,
            'role' => $this->role
        ];
    }
}
