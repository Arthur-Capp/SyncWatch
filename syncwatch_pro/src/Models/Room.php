<?php
require_once 'Database.php';

class Room {
    private $id;
    private $name;
    private $code;
    private $ownerId;

    public function __construct($id, $name, $code, $ownerId) {
        $this->id = $id;
        $this->name = $name;
        $this->code = $code;
        $this->ownerId = $ownerId;
    }

    public static function create($name, $ownerId) {
        $db = Database::getInstance();
        $code = self::generateCode();
        $stmt = $db->prepare("INSERT INTO rooms (name, code, owner_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $code, $ownerId]);
        return new self($db->lastInsertId(), $name, $code, $ownerId);
    }

    private static function generateCode($length = 6) {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, $max)];
        }
        return $code;
    }
    
    // ------------------- FUNÇÕES NOVAS ------------------- //
    
    /**
     * Encontra uma sala pelo seu ID.
     */
    public static function findById($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['id'], $data['name'], $data['code'], $data['owner_id']);
        }
        return null;
    }

    /**
     * Atualiza o nome da sala.
     */
    public function update($newName) {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE rooms SET name = ? WHERE id = ?");
        return $stmt->execute([$newName, $this->id]);
    }

    /**
     * Exclui a sala do banco de dados.
     */
    public function delete() {
        $db = Database::getInstance();
        // CUIDADO: Esta ação é irreversível.
        $stmt = $db->prepare("DELETE FROM rooms WHERE id = ?");
        return $stmt->execute([$this->id]);
    }

    // ---------------------------------------------------- //

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getCode() { return $this->code; }
    public function getOwnerId() { return $this->ownerId; }
}
?>