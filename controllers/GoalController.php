<?php
// controllers/GoalController.php

class GoalController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $goalModel = new Goal();
        $goals = $goalModel->getAllByUser($user_id);

        require 'views/goals/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/goals/create');
            }

            $user_id = $_SESSION['user_id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $target_amount = str_replace(',', '.', str_replace('.', '', $_POST['target_amount']));
            $deadline_date = $_POST['deadline_date'];
            $icon = $_POST['icon'] ?? 'fas fa-bullseye';

            $goalModel = new Goal();
            if ($goalModel->create($user_id, $name, $description, $target_amount, $deadline_date, $icon)) {
                flash_message('success', 'Meta cadastrada com sucesso!');
                redirect('/goals');
            } else {
                flash_message('error', 'Erro ao cadastrar meta.');
            }
        }

        require 'views/goals/create.php';
    }
}
