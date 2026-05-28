<?php
// models/Income.php

class Income {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($user_id, $category_id, $amount, $description, $income_date, $is_recurring = 0) {
        $created_at = get_current_time();
        $stmt = $this->db->prepare("INSERT INTO incomes (user_id, category_id, amount, description, income_date, is_recurring, created_at) VALUES (:user_id, :category_id, :amount, :description, :income_date, :is_recurring, :created_at)");
        return $stmt->execute([
            ':user_id' => $user_id,
            ':category_id' => $category_id,
            ':amount' => $amount,
            ':description' => $description,
            ':income_date' => $income_date,
            ':is_recurring' => $is_recurring,
            ':created_at' => $created_at
        ]);
    }

    public function getAllByUser($user_id, $month = null, $year = null) {
        $query = "SELECT i.*, c.name as category_name, c.icon as category_icon, c.color as category_color
                  FROM incomes i
                  JOIN categories c ON i.category_id = c.id
                  WHERE i.user_id = :user_id";

        $params = [':user_id' => $user_id];

        if ($month && $year) {
            $query .= " AND MONTH(i.income_date) = :month AND YEAR(i.income_date) = :year";
            $params[':month'] = $month;
            $params[':year'] = $year;
        }

        $query .= " ORDER BY i.income_date DESC, i.id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTotalMonth($user_id, $month, $year) {
        $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM incomes WHERE user_id = :user_id AND MONTH(income_date) = :month AND YEAR(income_date) = :year");
        $stmt->execute([':user_id' => $user_id, ':month' => $month, ':year' => $year]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM incomes WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function update($id, $user_id, $category_id, $amount, $description, $income_date, $is_recurring) {
        $stmt = $this->db->prepare("UPDATE incomes SET category_id = :category_id, amount = :amount, description = :description, income_date = :income_date, is_recurring = :is_recurring WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            ':category_id' => $category_id,
            ':amount' => $amount,
            ':description' => $description,
            ':income_date' => $income_date,
            ':is_recurring' => $is_recurring,
            ':id' => $id,
            ':user_id' => $user_id
        ]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM incomes WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $user_id]);
    }
}
