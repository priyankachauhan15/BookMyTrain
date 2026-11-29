<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            font-family: 'Poppins', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #1e3a5f;
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: #f8c146 !important;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .navbar-nav .nav-link {
            font-size: 1.2rem;
            color: #f8f9fa !important;
        }

        .navbar-nav .nav-link:hover {
            color: #f8c146 !important;
        }

        .dashboard-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px 20px;
        }

        .dashboard-title {
            font-size: 3rem;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 15px;
        }

        .dashboard-subtitle {
            font-size: 1.4rem;
            color: #555;
            margin-bottom: 30px;
        }

        .card-custom {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            width: 300px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
        }

        .card-custom i {
            font-size: 3rem;
            color: #1e3a5f;
            margin-bottom: 15px;
        }

        .card-custom h4 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .btn-custom {
            background-color: #f8c146;
            color: #1e3a5f;
            font-size: 1.2rem;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #d9a031;
            color: #fff;
        }

        footer {
            background: #1e3a5f;
            padding: 15px 0;
            font-size: 1rem;
            color: white;
            text-align: center;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">
                <img src="trainlogo.png" alt="Train Logo">
                Admin Dashboard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <h1 class="dashboard-title">Welcome, Admin</h1>
        <p class="dashboard-subtitle">Manage Train Bookings and Routes with Ease</p>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card-custom p-4">
                    <i class="fa-solid fa-ticket"></i>
                    <h4>See Ticket Bookings</h4>
                    <p>View and manage all booked tickets.</p>
                    <a href="see_ticket_bookings.php" class="btn btn-custom">View Tickets</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-custom p-4">
                    <i class="fa-solid fa-edit"></i>
                    <h4>Modify Train Details</h4>
                    <p>Edit train schedules and details.</p>
                    <a href="modify_train.php" class="btn btn-custom">Modify Details</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-custom p-4">
                    <i class="fa-solid fa-train"></i>
                    <h4>Add New Train Routes</h4>
                    <p>Add new routes to the system.</p>
                    <a href="add_train.php" class="btn btn-custom">Add Routes</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 BookMyTrain. All Rights Reserved.</p>
        <div class="contact-details">
            <p>Contact Us: <br> 
                Phone: <a href="tel:+1234567890">+123 456 7890</a><br> 
                Email: <a href="mailto:bookmytrainn@gmail.com">bookmytrainn@gmail.com</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
