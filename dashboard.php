<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");  
    exit();
}

$user_name = $_SESSION['user_name']; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookMyTrain - User Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background-color: #1e3a5f;
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }

        .nav-item a {
            color: white;
            font-size: 1.2rem;
            padding: 10px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .nav-item a:hover {
            background-color: #ff5e62;
        }

        /* Dashboard Section */
        .dashboard {
            padding: 40px 20px;
            text-align: center;
            flex-grow: 1;
        }

        .dashboard h1 {
            font-size: 2.8rem;
            font-weight: 500;
            color: #1e3a5f;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.2);
        }

        .dashboard-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 45%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h2 {
            color: #1e3a5f;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .btn-custom {
            background-color: #f8c146;
            border: none;
            padding: 12px 20px;
            font-size: 1.2rem;
            border-radius: 10px;
            transition: 0.3s;
            color: #1e3a5f;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }

        .btn-custom:hover {
            background-color: #d9a031;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                width: 90%;
                margin-bottom: 20px;
            }
            .dashboard h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">BookMyTrain</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Dashboard Section -->
<section class="dashboard">
    <h1>Welcome to Your Dashboard</h1>
    <p class="lead">Hello, <?= htmlspecialchars($user_name); ?>! Manage your bookings with ease.</p>
    
    <div class="dashboard-container">
       
        <div class="card">
            <h2>Book Tickets</h2>
            <p>Select your train and book tickets in just a few clicks.</p>
            <a href="booking.php" class="btn btn-custom">Book Now</a>
        </div>

        <div class="card">
            <h2>Your Booking History</h2>
            <p>View all your previous bookings and details.</p>
            <a href="booking_history.php" class="btn btn-custom">View History</a>
        </div>

        <div class="card">
            <h2>Train Schedules</h2>
            <p>Check the train schedules before booking.</p>
            <a href="train_schedule.php" class="btn btn-custom">View Schedule</a>
        </div>

        <div class="card">
            <h2>famous places</h2>
            <p>explore india's top famous places with us </p>
            <a href="famous_places.php" class="btn btn-custom">explore</a>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
