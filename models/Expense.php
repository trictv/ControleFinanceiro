<?php
// models/Expense.php

class Expense {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create($user_id, $category_id, $amount, $description, $expense_date, $observations = null, $payment_method = null) {
        $created_at = get_current_time();
        $stmt = $this->db->prepare("INSERT INTO expenses (user_id, category_id, amount, description, expense_date, observations, payment_method, created_at) VALUES (:user_id, :category_id, :amount, :description, :expense_date, :observations, :payment_method, :created_at)");
        return $stmt->execute([
            ':user_id' => $user_id,
            ':category_id' => $category_id,
            ':amount' => $amount,
            ':description' => $description,
            ':expense_date' => $expense_date,
            ':observations' => $observations,
            ':payment_method' => $payment_method,
            ':created_at' => $created_at
        ]);
    }

    public function getAllByUser($user_id, $month = null, $year = null) {
        $query = "SELECT e.*, c.name as category_name, c.icon as category_icon, c.color as category_color
                  FROM expenses e
                  JOIN categories c ON e.category_id = c.id
                  WHERE e.user_id = :user_id";

        $params = [':user_id' => $user_id];

        if ($month && $year) {
            $query .= " AND MONTH(e.expense_date) = :month AND YEAR(e.expense_date) = :year";
            $params[':month'] = $month;
            $params[':year'] = $year;
        }

        $query .= " ORDER BY e.expense_date DESC, e.id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTotalMonth($user_id, $month, $year) {
        $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = :user_id AND MONTH(expense_date) = :month AND YEAR(expense_date) = :year");
        $stmt->execute([':user_id' => $user_id, ':month' => $month, ':year' => $year]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM expenses WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function update($id, $user_id, $category_id, $amount, $description, $expense_date, $observations, $payment_method) {
        $stmt = $this->db->prepare("UPDATE expenses SET category_id = :category_id, amount = :amount, description = :description, expense_date = :expense_date, observations = :observations, payment_method = :payment_method WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            ':category_id' => $category_id,
            ':amount' => $amount,
            ':description' => $description,
            ':expense_date' => $expense_date,
            ':observations' => $observations,
            ':payment_method' => $payment_method,
            ':id' => $id,
            ':user_id' => $user_id
        ]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM expenses WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $user_id]);
    }
}
