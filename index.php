<?php
require_once 'db.php';

// Admin login check
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login
if(isset($_POST['login']) && isset($_POST['password']) && $_POST['password'] == 'admin123') {
    $_SESSION['admin_logged_in'] = true;
    header("Location: index.php");
    exit();
}

// Handle logout
if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Get statistics
$total_accounts = 0;
$total_balance = 0;
$total_transactions = 0;
$total_customers = 0;

$result = $conn->query("SELECT COUNT(*) as total FROM accounts");
if($result) $total_accounts = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT SUM(balance) as total FROM accounts");
if($result) $total_balance = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM transactions");
if($result) $total_transactions = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM customers");
if($result) $total_customers = $result->fetch_assoc()['total'];

// Get recent transactions for dashboard
$recent_transactions = $conn->query("
    SELECT t.*, a.account_name, a.account_number 
    FROM transactions t 
    JOIN accounts a ON t.account_id = a.id 
    ORDER BY t.date DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SecureBank</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }

        .logo span {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: #f3f4f6;
            color: #667eea;
        }

        .nav-links a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-logout {
            background: #ef4444;
            color: white !important;
        }

        .btn-logout:hover {
            background: #dc2626 !important;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .welcome-banner h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            opacity: 0.9;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            color: #6b7280;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #1a202c;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px;
            background: #f7fafc;
            border-radius: 15px;
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-3px);
        }

        /* Recent Transactions */
        .recent-section {
            background: white;
            padding: 30px;
            border-radius: 20px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 12px;
            background: #f7fafc;
            color: #4a5568;
            font-weight: 600;
        }

        .data-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .type-badge.deposit {
            background: #d1fae5;
            color: #065f46;
        }

        .type-badge.withdraw {
            background: #fee2e2;
            color: #991b1b;
        }

        .type-badge.transfer {
            background: #dbeafe;
            color: #1e40af;
        }

        /* Login Container */
        .login-container {
            max-width: 450px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .demo-text {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if(!$is_admin): ?>
            <!-- Admin Login Form -->
            <div class="login-container">
                <h2>👨‍💼 Admin Login</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>🔐 Password</label>
                        <input type="password" name="password" placeholder="Enter admin password" required>
                    </div>
                    <button type="submit" name="login" class="btn-login">Login to Dashboard →</button>
                </form>
                <div class="demo-text">
                    Demo Password: <strong>admin123</strong>
                </div>
            </div>
        <?php else: ?>
            <!-- Navigation Bar -->
            <nav class="navbar">
                <div class="logo">
                    🏦 <span>SecureBank Admin</span>
                </div>
                <div class="nav-links">
                    <a href="index.php" class="active">📊 Dashboard</a>
                    <a href="admin/create_account.php">➕ Create Account</a>
                    <a href="admin/accounts.php">📋 All Accounts</a>
                    <a href="admin/transaction.php">💸 Transactions</a>
                    <a href="admin/transactions_log.php">📜 Transaction Log</a>
                    <a href="?logout=1" class="btn-logout">🚪 Logout</a>
                </div>
            </nav>

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h1>👋 Welcome back, Admin!</h1>
                <p>Here's what's happening with your bank today.</p>
            </div>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🏦</div>
                    <div class="stat-number"><?php echo $total_accounts; ?></div>
                    <div class="stat-label">Total Accounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-number">₱<?php echo number_format($total_balance, 2); ?></div>
                    <div class="stat-label">Total Balance</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo $total_transactions; ?></div>
                    <div class="stat-label">Transactions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?php echo $total_customers; ?></div>
                    <div class="stat-label">Total Customers</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 class="section-title">⚡ Quick Actions</h2>
                <div class="actions-grid">
                    <a href="admin/create_account.php" class="action-btn">➕ Create New Account</a>
                    <a href="admin/accounts.php" class="action-btn">📋 View All Accounts</a>
                    <a href="admin/transaction.php" class="action-btn">💸 Make Transaction</a>
                    <a href="admin/transactions_log.php" class="action-btn">📜 View Transaction Log</a>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="recent-section">
                <h2 class="section-title">📊 Recent Transactions</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Account</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($recent_transactions && $recent_transactions->num_rows > 0): ?>
                                <?php while($row = $recent_transactions->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($row['date'])); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['account_name']); ?></strong><br>
                                        <small style="color: #6b7280;"><?php echo $row['account_number']; ?></small>
                                    </td>
                                    <td><span class="type-badge <?php echo $row['type']; ?>"><?php echo ucfirst($row['type']); ?></span></td>
                                    <td style="font-weight: 600;">₱<?php echo number_format($row['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px;">No transactions yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>