<?php
// controllers/AuthController.php

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/login');
            }

            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['dark_mode'] = $user['dark_mode'];
                redirect('/');
            } else {
                flash_message('error', 'Email ou senha inválidos.');
                redirect('/login');
            }
        }

        require 'views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/register');
            }

            $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            $userModel = new User();

            if ($userModel->findByEmail($email)) {
                flash_message('error', 'Email já cadastrado.');
                redirect('/register');
            }

            if ($userModel->create($name, $email, $password)) {

                // Create default categories
                $newUser = $userModel->findByEmail($email);
                $categoryModel = new Category();

                // Despesas
                $categoryModel->create($newUser['id'], 'Moradia', 'expense', 'needs', 'fas fa-home', '#4A5568');
                $categoryModel->create($newUser['id'], 'Alimentação', 'expense', 'needs', 'fas fa-utensils', '#E53E3E');
                $categoryModel->create($newUser['id'], 'Transporte', 'expense', 'needs', 'fas fa-car', '#3182CE');
                $categoryModel->create($newUser['id'], 'Lazer', 'expense', 'wants', 'fas fa-gamepad', '#D69E2E');

                // Receitas
                $categoryModel->create($newUser['id'], 'Salário', 'income', null, 'fas fa-money-bill-wave', '#38A169');
                $categoryModel->create($newUser['id'], 'Freelance', 'income', null, 'fas fa-laptop-code', '#805AD5');

                flash_message('success', 'Cadastro realizado com sucesso! Faça login.');
                redirect('/login');
            } else {
                flash_message('error', 'Erro ao realizar cadastro.');
                redirect('/register');
            }
        }

        require 'views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        redirect('/login');
    }
}
