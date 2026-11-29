<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookMyTrain - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .navbar {
            background-color: #1e3a5f;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            color: #f8c146 !important;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .navbar-nav .nav-link {
            font-size: 1.2rem;
            color: #f8f9fa !important;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #f8c146 !important;
        }

        .container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        h1 {
            font-size: 4rem;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 20px;
            animation: fadeIn 2s ease-out;
        }

        p.lead {
            font-size: 1.5rem;
            color: #555;
            margin-bottom: 30px;
            font-weight: 400;
            animation: fadeIn 3s ease-out;
        }

        .btn-custom {
            background-color: #f8c146;
            color: #1e3a5f;
            border: none;
            padding: 12px 30px;
            font-size: 1.4rem;
            border-radius: 50px;
            transition: 0.3s;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-custom:hover {
            background-color: #d9a031;
            color: #fff;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 50px;
        }

        .feature-box {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            width: 250px;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);
        }

        .feature-box i {
            font-size: 3rem;
            margin-bottom: 10px;
            color: #1e3a5f;
        }

        .feature-box h4 {
            font-size: 1.3rem;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }

        footer {
            background: #1e3a5f;
            padding: 20px 0;
            font-size: 1rem;
            color: white;
        }

        footer p {
            margin: 0;
        }

        .contact-details {
            font-size: 1.1rem;
            color: #f8f9fa;
            margin-top: 15px;
        }

        .contact-details a {
            color: #f8c146;
            text-decoration: none;
        }

        .contact-details a:hover {
            text-decoration: underline;
        }

        /* Animation for fade-in effect */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .features {
                flex-direction: column;
                align-items: center;
            }

            .btn-custom {
                width: 100%;
                font-size: 1.2rem;
                padding: 14px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="trainlogo.png" alt="Train Logo">
                BookMyTrain
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">User Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container text-center">
        <h1 class="display-4">Welcome to BookMyTrain</h1>
        <p class="lead">Book your train tickets easily with BookMyTrain. Fast, secure, and reliable.</p>
        <a href="login.php" class="btn btn-custom mt-3">Get Started</a>
        <div class="features">
            <div class="feature-box">
                <i class="fa-solid fa-train"></i>
                <h4>Easy Booking</h4>
                <p>Book your tickets in just a few clicks.</p>
            </div>
            <div class="feature-box">
                <i class="fa-solid fa-shield-alt"></i>
                <h4>Secure Payments</h4>
                <p>Safe and hassle-free transactions.</p>
            </div>
            <div class="feature-box">
                <i class="fa-solid fa-clock"></i>
                <h4>Train-Time Updates</h4>
                <p>Stay informed about train schedules.</p>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <p>&copy; 2026 BookMyTrain. All Rights Reserved.</p>
        <div class="contact-details">
            <p>Contact Us: <br> 
                Phone: <a href="tel:+1234567890">+123 456 7890</a><br> 
                Email: <a href="mailto:support@bookmytrain.com">bookmytrainn@gmail.com</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
