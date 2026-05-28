<?php
// models/Category.php

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($user_id, $name, $type, $budget_type = null, $icon = 'fas fa-tag', $color = '#000000') {
        $created_at = get_current_time();
        $stmt = $this->db->prepare("INSERT INTO categories (user_id, name, type, budget_type, icon, color, created_at) VALUES (:user_id, :name, :type, :budget_type, :icon, :color, :created_at)");
        $stmt->execute([
            ':user_id' => $user_id,
            ':name' => $name,
            ':type' => $type,
            ':budget_type' => $budget_type,
            ':icon' => $icon,
            ':color' => $color,
            ':created_at' => $created_at
        ]);
        return $this->db->lastInsertId();
    }

    public function getAllByUserAndType($user_id, $type) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE user_id = :user_id AND type = :type ORDER BY name ASC");
        $stmt->execute([':user_id' => $user_id, ':type' => $type]);
        return $stmt->fetchAll();
    }

    public function getAllByUser($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE user_id = :user_id ORDER BY name ASC");
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function update($id, $user_id, $name, $budget_type, $icon, $color) {
        $stmt = $this->db->prepare("UPDATE categories SET name = :name, budget_type = :budget_type, icon = :icon, color = :color WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            ':name' => $name,
            ':budget_type' => $budget_type,
            ':icon' => $icon,
            ':color' => $color,
            ':id' => $id,
            ':user_id' => $user_id
        ]);
    }

    public function delete($id, $user_id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id AND user_id = :user_id");
            return $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        } catch (PDOException $e) {
            return false; // Can fail if there are related expenses/incomes
        }
    }
}
