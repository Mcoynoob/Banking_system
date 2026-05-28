<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "banking_system";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);
$conn->set_charset("utf8");

// Create accounts table
$conn->query("CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('active', 'inactive') DEFAULT 'active',
    pin_code VARCHAR(10) DEFAULT '1234',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create transactions table
$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    type ENUM('deposit', 'withdraw', 'transfer') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    related_account_id INT NULL,
    description TEXT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
)");

// Create customers table
$conn->query("CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    account_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL
)");

// Add sample data if no accounts exist
$result = $conn->query("SELECT COUNT(*) as count FROM accounts");
if($result && $result->fetch_assoc()['count'] == 0) {
    $conn->query("INSERT INTO accounts (account_name, account_number, balance) VALUES 
        ('John Doe', 'ACC1001', 5000.00),
        ('Jane Smith', 'ACC1002', 3500.00),
        ('Bob Johnson', 'ACC1003', 1200.00)
    ");
    
    // Add customers linked to accounts
    $conn->query("INSERT INTO customers (username, password, full_name, email, account_id) VALUES 
        ('john123', 'pass123', 'John Doe', 'john@email.com', 1),
        ('jane456', 'pass456', 'Jane Smith', 'jane@email.com', 2),
        ('bob789', 'pass789', 'Bob Johnson', 'bob@email.com', 3)
    ");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>