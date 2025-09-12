<?php
require_once 'Database.php';

class User {
    private $id;
    private $username;

    public function __construct($id, $username) {
        $this->id = $id;
        $this->username = $username;
    }

    public static function register($username, $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            throw new Exception("Nome de usuário já está em uso!");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hashed_password]);
        
        return new self($db->lastInsertId(), $username);
    }

    public static function findById($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $user ? new self($user['id'], $user['username']) : null;
    }
    
    // ------------------- FUNÇÕES NOVAS ------------------- //
    
    /**
     * Atualiza os dados do usuário no banco de dados.
     */
    public function update($newUsername, $newPassword = null) {
        $db = Database::getInstance();
        
        // Se uma nova senha foi fornecida, atualiza a senha também
        if ($newPassword && !empty($newPassword)) {
            $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
            return $stmt->execute([$newUsername, $hashed_password, $this->id]);
        } else {
            // Se não, atualiza apenas o nome de usuário
            $stmt = $db->prepare("UPDATE users SET username = ? WHERE id = ?");
            return $stmt->execute([$newUsername, $this->id]);
        }
    }

    /**
     * Exclui o usuário do banco de dados.
     */
    public function delete() {
        $db = Database::getInstance();
        // CUIDADO: Esta ação é irreversível.
        // Garanta que o banco de dados esteja configurado com ON DELETE CASCADE para remover dados associados.
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$this->id]);
    }

    // ---------------------------------------------------- //

    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
}
?>