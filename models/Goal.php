<?php
// models/Goal.php

class Goal {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($user_id, $name, $description, $target_amount, $deadline_date, $icon = 'fas fa-bullseye') {
        $created_at = get_current_time();
        $stmt = $this->db->prepare("INSERT INTO goals (user_id, name, description, target_amount, deadline_date, icon, created_at) VALUES (:user_id, :name, :description, :target_amount, :deadline_date, :icon, :created_at)");
        return $stmt->execute([
            ':user_id' => $user_id,
            ':name' => $name,
            ':description' => $description,
            ':target_amount' => $target_amount,
            ':deadline_date' => $deadline_date,
            ':icon' => $icon,
            ':created_at' => $created_at
        ]);
    }

    public function getAllByUser($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM goals WHERE user_id = :user_id ORDER BY deadline_date ASC");
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM goals WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function update($id, $user_id, $name, $description, $target_amount, $saved_amount, $deadline_date, $icon) {
        $stmt = $this->db->prepare("UPDATE goals SET name = :name, description = :description, target_amount = :target_amount, saved_amount = :saved_amount, deadline_date = :deadline_date, icon = :icon WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':target_amount' => $target_amount,
            ':saved_amount' => $saved_amount,
            ':deadline_date' => $deadline_date,
            ':icon' => $icon,
            ':id' => $id,
            ':user_id' => $user_id
        ]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM goals WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $user_id]);
    }
}
