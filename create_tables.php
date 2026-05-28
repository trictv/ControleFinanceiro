<?php
// create_tables.php

require_once 'config/config.php';
require_once 'config/database.php';

try {
    $db = Database::getConnection();

    // Create users table
    $sql_users = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            photo VARCHAR(255) DEFAULT NULL,
            dark_mode TINYINT(1) DEFAULT 0,
            created_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_users);
    echo "Tabela 'users' verificada/criada com sucesso.<br>";

    // Create password_resets table
    $sql_resets = "
        CREATE TABLE IF NOT EXISTS password_resets (
            email VARCHAR(100) NOT NULL,
            token VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL,
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_resets);
    echo "Tabela 'password_resets' verificada/criada com sucesso.<br>";

    // Create categories table
    $sql_categories = "
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            type ENUM('expense', 'income') NOT NULL,
            budget_type ENUM('needs', 'wants', 'investments') DEFAULT NULL,
            icon VARCHAR(50) DEFAULT 'fas fa-tag',
            color VARCHAR(20) DEFAULT '#000000',
            created_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_type (user_id, type)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_categories);
    echo "Tabela 'categories' verificada/criada com sucesso.<br>";

    // Create expenses table
    $sql_expenses = "
        CREATE TABLE IF NOT EXISTS expenses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            category_id INT NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            description VARCHAR(255) NOT NULL,
            expense_date DATE NOT NULL,
            observations TEXT DEFAULT NULL,
            payment_method VARCHAR(50) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
            INDEX idx_user_date (user_id, expense_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_expenses);
    echo "Tabela 'expenses' verificada/criada com sucesso.<br>";

    // Create incomes table
    $sql_incomes = "
        CREATE TABLE IF NOT EXISTS incomes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            category_id INT NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            description VARCHAR(255) NOT NULL,
            income_date DATE NOT NULL,
            is_recurring TINYINT(1) DEFAULT 0,
            created_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
            INDEX idx_user_date (user_id, income_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_incomes);
    echo "Tabela 'incomes' verificada/criada com sucesso.<br>";

    // Create goals table
    $sql_goals = "
        CREATE TABLE IF NOT EXISTS goals (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT DEFAULT NULL,
            target_amount DECIMAL(10, 2) NOT NULL,
            saved_amount DECIMAL(10, 2) DEFAULT 0.00,
            deadline_date DATE NOT NULL,
            icon VARCHAR(50) DEFAULT 'fas fa-bullseye',
            created_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $db->exec($sql_goals);
    echo "Tabela 'goals' verificada/criada com sucesso.<br>";

    echo "<br><strong>Banco de dados instalado/atualizado com sucesso!</strong>";

} catch (PDOException $e) {
    echo "Erro na criação das tabelas: " . $e->getMessage();
}
