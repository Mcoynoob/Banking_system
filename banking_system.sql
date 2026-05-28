-- Create Database
CREATE DATABASE IF NOT EXISTS banking_system;
USE banking_system;

-- Accounts Table
CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Transactions Table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    type ENUM('deposit', 'withdraw', 'transfer') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    related_account_id INT NULL,
    description TEXT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

-- Insert Sample Data
INSERT INTO accounts (account_name, account_number, balance) VALUES
('John Doe', 'ACC1001', 5000.00),
('Jane Smith', 'ACC1002', 3500.00),
('Bob Johnson', 'ACC1003', 1200.00);