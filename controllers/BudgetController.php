<?php
// controllers/BudgetController.php

class BudgetController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $month = filter_input(INPUT_GET, 'month') ?: date('m');
        $year = filter_input(INPUT_GET, 'year') ?: date('Y');

        $expenseModel = new Expense();
        $incomeModel = new Income();

        $totalIncomes = $incomeModel->getTotalMonth($user_id, $month, $year);

        // Calcular gastos por tipo de categoria (needs, wants, investments)
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT c.budget_type, SUM(e.amount) as total
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.user_id = :user_id
            AND MONTH(e.expense_date) = :month
            AND YEAR(e.expense_date) = :year
            GROUP BY c.budget_type
        ");
        $stmt->execute([':user_id' => $user_id, ':month' => $month, ':year' => $year]);
        $budgetData = $stmt->fetchAll();

        $spent = [
            'needs' => 0,
            'wants' => 0,
            'investments' => 0
        ];

        foreach ($budgetData as $data) {
            if ($data['budget_type']) {
                $spent[$data['budget_type']] = (float) $data['total'];
            }
        }

        $targets = [
            'needs' => $totalIncomes * 0.50,
            'wants' => $totalIncomes * 0.30,
            'investments' => $totalIncomes * 0.20
        ];

        require 'views/budget/index.php';
    }
}
