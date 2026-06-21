-- Banking App Database Schema
-- Run: mysql -u root < schema.sql

CREATE DATABASE IF NOT EXISTS banking_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banking_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) VALUES ('Admin', 'Password');

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    type ENUM('income','expense') NOT NULL,
    icon VARCHAR(10) DEFAULT '📦',
    UNIQUE(name, type)
);

INSERT INTO categories (name, type, icon) VALUES
('Salary', 'income', '💰'),
('Freelance', 'income', '💼'),
('Investment', 'income', '📈'),
('Other Income', 'income', '💵'),
('Food & Drinks', 'expense', '🍽️'),
('Transportation', 'expense', '🚗'),
('Shopping', 'expense', '🛒'),
('Bills & Utilities', 'expense', '📄'),
('Entertainment', 'expense', '🎮'),
('Health', 'expense', '💊'),
('Education', 'expense', '📚'),
('Rent', 'expense', '🏠'),
('Savings', 'expense', '🏦'),
('Other Expense', 'expense', '📦');

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('income','expense') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    category_id INT,
    description VARCHAR(255) DEFAULT '',
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE budgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    UNIQUE(user_id, category_id, month, year)
);
