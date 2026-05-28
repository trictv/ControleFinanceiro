<?php
// controllers/CategoryController.php

class CategoryController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $categoryModel = new Category();

        $categoriesExpense = $categoryModel->getAllByUserAndType($user_id, 'expense');
        $categoriesIncome = $categoryModel->getAllByUserAndType($user_id, 'income');

        require 'views/categories/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/categories/create');
            }

            $user_id = $_SESSION['user_id'];
            $name = $_POST['name'];
            $type = $_POST['type'];
            $budget_type = ($type === 'expense') ? ($_POST['budget_type'] ?? 'needs') : null;
            $icon = $_POST['icon'] ?? 'fas fa-tag';
            $color = $_POST['color'] ?? '#000000';

            $categoryModel = new Category();
            if ($categoryModel->create($user_id, $name, $type, $budget_type, $icon, $color)) {
                flash_message('success', 'Categoria criada com sucesso!');
                redirect('/categories');
            } else {
                flash_message('error', 'Erro ao criar categoria.');
            }
        }

        require 'views/categories/create.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/categories');
            }

            $id = $_POST['id'] ?? null;
            $user_id = $_SESSION['user_id'];

            if ($id) {
                $categoryModel = new Category();
                if ($categoryModel->delete($id, $user_id)) {
                    flash_message('success', 'Categoria excluída com sucesso!');
                } else {
                    flash_message('error', 'Erro ao excluir categoria (pode estar em uso por movimentações).');
                }
            }
        }
        redirect('/categories');
    }
}
