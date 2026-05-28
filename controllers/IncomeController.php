<?php
// controllers/IncomeController.php

class IncomeController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $month = filter_input(INPUT_GET, 'month') ?: date('m');
        $year = filter_input(INPUT_GET, 'year') ?: date('Y');

        $incomeModel = new Income();
        $incomes = $incomeModel->getAllByUser($user_id, $month, $year);

        require 'views/incomes/index.php';
    }

    public function create() {
        $user_id = $_SESSION['user_id'];
        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUserAndType($user_id, 'income');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/incomes/create');
            }

            $amount = str_replace(',', '.', str_replace('.', '', $_POST['amount']));
            $category_id = $_POST['category_id'];
            $description = $_POST['description'];
            $income_date = $_POST['income_date'];
            $is_recurring = isset($_POST['is_recurring']) ? 1 : 0;

            $incomeModel = new Income();
            if ($incomeModel->create($user_id, $category_id, $amount, $description, $income_date, $is_recurring)) {
                flash_message('success', 'Receita cadastrada com sucesso!');
                redirect('/incomes');
            } else {
                flash_message('error', 'Erro ao cadastrar receita.');
            }
        }

        require 'views/incomes/create.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) redirect('/incomes');

        $user_id = $_SESSION['user_id'];
        $incomeModel = new Income();
        $income = $incomeModel->findById($id, $user_id);

        if (!$income) redirect('/incomes');

        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUserAndType($user_id, 'income');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/incomes/edit?id=' . $id);
            }

            $amount = str_replace(',', '.', str_replace('.', '', $_POST['amount']));
            $category_id = $_POST['category_id'];
            $description = $_POST['description'];
            $income_date = $_POST['income_date'];
            $is_recurring = isset($_POST['is_recurring']) ? 1 : 0;

            if ($incomeModel->update($id, $user_id, $category_id, $amount, $description, $income_date, $is_recurring)) {
                flash_message('success', 'Receita atualizada com sucesso!');
                redirect('/incomes');
            } else {
                flash_message('error', 'Erro ao atualizar receita.');
            }
        }

        require 'views/incomes/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/incomes');
            }

            $id = $_POST['id'] ?? null;
            $user_id = $_SESSION['user_id'];

            if ($id) {
                $incomeModel = new Income();
                if ($incomeModel->delete($id, $user_id)) {
                    flash_message('success', 'Receita excluída com sucesso!');
                } else {
                    flash_message('error', 'Erro ao excluir receita.');
                }
            }
        }
        redirect('/incomes');
    }
}
