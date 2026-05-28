<?php
// models/User.php

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($name, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $created_at = get_current_time();

        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, :created_at)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':created_at', $created_at);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function update($id, $name, $email, $password = null, $photo = null, $dark_mode = null) {
        $query = "UPDATE users SET name = :name, email = :email";
        $params = [':name' => $name, ':email' => $email, ':id' => $id];

        if ($password) {
            $query .= ", password = :password";
            $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        if ($photo !== null) {
            $query .= ", photo = :photo";
            $params[':photo'] = $photo;
        }
        if ($dark_mode !== null) {
            $query .= ", dark_mode = :dark_mode";
            $params[':dark_mode'] = $dark_mode;
        }

        $query .= " WHERE id = :id";

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        return $stmt->execute();
    }
}
