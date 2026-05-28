<?php
require_once 'db.php';

// Get statistics for display
$total_accounts = 0;
$total_balance = 0;
$total_transactions = 0;

$result = $conn->query("SELECT COUNT(*) as total FROM accounts");
if($result) $total_accounts = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT SUM(balance) as total FROM accounts");
if($result) $total_balance = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM transactions");
if($result) $total_transactions = $result->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureBank - Modern Digital Banking</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: rgba(241, 239, 239, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #000909;
        }

        .logo span {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #e6ebea;
        }

        .btn-nav {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: white !important;
            padding: 10px 24px;
            border-radius: 25px;
            transition: transform 0.3s !important;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 60px 40px;
            gap: 50px;
        }

        .hero-content {
            flex: 1;
            min-width: 280px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #f0f2f2, #e8ebeb);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: #f5f5f5;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #d0dddc, #14b8a6);
            color: white;
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: white;
            color: #0f766e;
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid #0f766e;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #0f766e;
            color: white;
            transform: translateY(-3px);
        }

        .hero-image {
            flex: 1;
            min-width: 280px;
            text-align: center;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Stats Section */
        .stats-section {
            background: white;
            padding: 60px 40px;
            border-radius: 40px;
            margin: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-card {
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #edf0ef, #14b8a6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            color: #f2f3f6;
            font-size: 1rem;
            margin-top: 10px;
        }

        /* Features Section */
        .features-section {
            padding: 60px 40px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: #1a202c;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #2d3748;
        }

        .feature-card p {
            color: #718096;
            line-height: 1.6;
        }

        /* Portal Cards */
        .portal-section {
            padding: 60px 40px;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .portal-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            cursor: pointer;
        }

        .portal-card:hover {
            transform: scale(1.05);
        }

        .portal-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .portal-card h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .portal-card p {
            color: #718096;
            margin-bottom: 25px;
        }

        .portal-btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .customer-portal .portal-btn {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: white;
        }

        .admin-portal .portal-btn {
            background: #0f766e;
            color: white;
        }

        .portal-btn:hover {
            transform: translateY(-2px);
        }

        /* Testimonials */
        .testimonials-section {
            background: white;
            padding: 60px 40px;
            border-radius: 40px;
            margin: 20px;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .testimonial-card {
            background: #3abaa3;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
        }

        .testimonial-text {
            font-style: italic;
            color: #00050d;
            margin-bottom: 20px;
        }

        .testimonial-name {
            font-weight: bold;
            color: #2d3748;
        }

        /* Footer */
        .footer {
            background: #1a202c;
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 30px 30px 0 0;
            margin-top: 40px;
        }

        .footer a {
            color: #a0aec0;
            text-decoration: none;
            margin: 0 10px;
        }

        .footer a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero {
                padding: 40px 20px;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .portal-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            🏦 <span>SecureBank</span>
        </div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#portals">Access</a>
            <a href="#contact">Contact</a>
            <a href="customer/login.php" class="btn-nav">Customer Login</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero" id="home">
        <div class="hero-content">
            <h1>Banking That Works For You</h1>
            <p>Experience the future of digital banking with SecureBank. Send money, check balances, and manage your finances anytime, anywhere.</p>
            <div class="hero-buttons">
                <a href="customer/login.php" class="btn-primary">Open Account →</a>
                <a href="#portals" class="btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <div style="font-size: 8rem;">🏦</div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_accounts; ?>+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($total_balance / 1000, 1); ?>K</div>
                <div class="stat-label">Total Assets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_transactions; ?>+</div>
                <div class="stat-label">Transactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Customer Support</div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section" id="features">
        <h2 class="section-title">Why Choose SecureBank?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Instant Transfers</h3>
                <p>Send and receive money instantly with our fast payment system</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Bank-Grade Security</h3>
                <p>Your money and data are protected with advanced encryption</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Mobile Banking</h3>
                <p>Manage your account from anywhere with our responsive design</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>No Hidden Fees</h3>
                <p>Transparent pricing with zero hidden charges</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Real-time Analytics</h3>
                <p>Track your spending with detailed transaction history</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Smart Dashboard</h3>
                <p>Intuitive interface designed for the best user experience</p>
            </div>
        </div>
    </div>

    <!-- Portal Access Section -->
    <div class="portal-section" id="portals">
        <h2 class="section-title">Access Your Account</h2>
        <div class="portal-grid">
            <div class="portal-card customer-portal">
                <div class="portal-icon">👤</div>
                <h2>Customer Portal</h2>
                <p>Access your personal account, check balance, transfer money, and view transaction history</p>
                <a href="customer/login.php" class="portal-btn">Customer Login →</a>
            </div>
            <div class="portal-card admin-portal">
                <div class="portal-icon">👨‍💼</div>
                <h2>Admin Portal</h2>
                <p>Manage accounts, process transactions, and oversee banking operations</p>
                <a href="admin/index.php" class="portal-btn">Admin Login →</a>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="testimonials-section">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-text">"SecureBank made online banking so easy! The interface is clean and transactions are instant."</div>
                <div class="testimonial-name">— John Doe</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-text">"Best banking experience I've ever had. The transfer feature is seamless and fast."</div>
                <div class="testimonial-name">— Jane Smith</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-text">"I love how I can manage everything from my phone. Very user-friendly platform!"</div>
                <div class="testimonial-name">— Bob Johnson</div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div style="margin-bottom: 20px;">
            🏦 <strong>SecureBank</strong>
        </div>
        <div style="margin-bottom: 20px;">
            <a href="#">About Us</a>
            <a href="#">Contact</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
        <div>
            <p>📞 24/7 Customer Support: 1-800-BANKING</p>
            <p>📧 Email: support@securebank.com</p>
            <p style="margin-top: 20px;">&copy; 2024 SecureBank. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>