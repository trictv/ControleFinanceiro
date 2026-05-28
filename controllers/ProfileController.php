<?php
// controllers/ProfileController.php

class ProfileController {
    public function index() {
        $user_id = $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->findById($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'])) {
                flash_message('error', 'Token de segurança inválido.');
                redirect('/profile');
            }

            $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = !empty($_POST['password']) ? $_POST['password'] : null;
            $dark_mode = isset($_POST['dark_mode']) ? 1 : 0;

            // Check if email already exists for another user
            $existingUser = $userModel->findByEmail($email);
            if ($existingUser && $existingUser['id'] != $user_id) {
                flash_message('error', 'Este e-mail já está em uso por outra conta.');
                redirect('/profile');
            }

            try {
                if ($userModel->update($user_id, $name, $email, $password, null, $dark_mode)) {
                    $_SESSION['user_name'] = $name;
                    $_SESSION['dark_mode'] = $dark_mode;
                    flash_message('success', 'Perfil atualizado com sucesso!');
                    redirect('/profile');
                } else {
                    flash_message('error', 'Erro ao atualizar perfil.');
                }
            } catch (PDOException $e) {
                flash_message('error', 'Erro no banco de dados ao atualizar perfil.');
            }
        }

        require 'views/profile/index.php';
    }
}
