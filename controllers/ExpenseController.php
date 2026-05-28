<?php
// controllers/ExpenseController.php

class ExpenseController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $month = filter_input(INPUT_GET, 'month') ?: date('m');
        $year = filter_input(INPUT_GET, 'year') ?: date('Y');

        $expenseModel = new Expense();
        $expenses = $expenseModel->getAllByUser($user_id, $month, $year);

        require 'views/expenses/index.php';
    }

    public function create() {
        $user_id = $_SESSION['user_id'];
        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUserAndType($user_id, 'expense');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/expenses/create');
            }

            $amount = str_replace(',', '.', str_replace('.', '', $_POST['amount']));
            $category_id = $_POST['category_id'];
            $description = $_POST['description'];
            $expense_date = $_POST['expense_date'];
            $observations = $_POST['observations'];
            $payment_method = $_POST['payment_method'];

            $expenseModel = new Expense();
            if ($expenseModel->create($user_id, $category_id, $amount, $description, $expense_date, $observations, $payment_method)) {
                flash_message('success', 'Despesa cadastrada com sucesso!');
                redirect('/expenses');
            } else {
                flash_message('error', 'Erro ao cadastrar despesa.');
            }
        }

        require 'views/expenses/create.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) redirect('/expenses');

        $user_id = $_SESSION['user_id'];
        $expenseModel = new Expense();
        $expense = $expenseModel->findById($id, $user_id);

        if (!$expense) redirect('/expenses');

        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUserAndType($user_id, 'expense');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/expenses/edit?id=' . $id);
            }

            $amount = str_replace(',', '.', str_replace('.', '', $_POST['amount']));
            $category_id = $_POST['category_id'];
            $description = $_POST['description'];
            $expense_date = $_POST['expense_date'];
            $observations = $_POST['observations'];
            $payment_method = $_POST['payment_method'];

            if ($expenseModel->update($id, $user_id, $category_id, $amount, $description, $expense_date, $observations, $payment_method)) {
                flash_message('success', 'Despesa atualizada com sucesso!');
                redirect('/expenses');
            } else {
                flash_message('error', 'Erro ao atualizar despesa.');
            }
        }

        require 'views/expenses/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/expenses');
            }

            $id = $_POST['id'] ?? null;
            $user_id = $_SESSION['user_id'];

            if ($id) {
                $expenseModel = new Expense();
                if ($expenseModel->delete($id, $user_id)) {
                    flash_message('success', 'Despesa excluída com sucesso!');
                } else {
                    flash_message('error', 'Erro ao excluir despesa.');
                }
            }
        }
        redirect('/expenses');
    }
}
