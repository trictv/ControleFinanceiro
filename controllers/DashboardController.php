<?php
// controllers/DashboardController.php

class DashboardController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $month = date('m');
        $year = date('Y');

        $expenseModel = new Expense();
        $incomeModel = new Income();

        $totalExpenses = $expenseModel->getTotalMonth($user_id, $month, $year);
        $totalIncomes = $incomeModel->getTotalMonth($user_id, $month, $year);
        $balance = $totalIncomes - $totalExpenses;

        $savedAmount = 0;
        $savedPercentage = 0;
        if ($totalIncomes > 0) {
            $savedPercentage = round((($totalIncomes - $totalExpenses) / $totalIncomes) * 100);
            if ($savedPercentage > 0) {
                $savedAmount = $totalIncomes - $totalExpenses;
            } else {
                $savedPercentage = 0;
            }
        }

        // Ultimas movimentações
        $allExpenses = $expenseModel->getAllByUser($user_id, $month, $year);
        $allIncomes = $incomeModel->getAllByUser($user_id, $month, $year);

        $recentTransactions = [];
        foreach($allExpenses as $e) {
            $e['type'] = 'expense';
            $recentTransactions[] = $e;
        }
        foreach($allIncomes as $i) {
            $i['type'] = 'income';
            $i['expense_date'] = $i['income_date']; // Normalize field name for sorting
            $recentTransactions[] = $i;
        }

        usort($recentTransactions, function($a, $b) {
            return strtotime($b['expense_date']) - strtotime($a['expense_date']);
        });

        $recentTransactions = array_slice($recentTransactions, 0, 5);

        require 'views/dashboard/index.php';
    }
}
