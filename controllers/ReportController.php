<?php
// controllers/ReportController.php

class ReportController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $month = filter_input(INPUT_GET, 'month') ?: date('m');
        $year = filter_input(INPUT_GET, 'year') ?: date('Y');

        $db = Database::getConnection();

        // Despesas por categoria
        $stmt = $db->prepare("
            SELECT c.name, c.color, SUM(e.amount) as total
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.user_id = :user_id
            AND MONTH(e.expense_date) = :month
            AND YEAR(e.expense_date) = :year
            GROUP BY c.id
        ");
        $stmt->execute([':user_id' => $user_id, ':month' => $month, ':year' => $year]);
        $expensesByCategory = $stmt->fetchAll();

        require 'views/reports/index.php';
    }
}
