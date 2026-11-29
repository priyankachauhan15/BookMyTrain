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
    <title>Mumbai to Agra - 5 Days Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            font-family: 'Roboto', sans-serif;
        }
        .carousel img {
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
        }
        .tour-container {
            padding: 40px 20px;
            text-align: center;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .btn-custom {
            background-color: #ff5e62;
            border: none;
            padding: 12px 20px;
            font-size: 1.2rem;
            border-radius: 10px;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: #e04e50;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">BookMyTrain</a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2 class="text-center">Mumbai to Agra - 5 Days Tour</h2>
        <p class="text-center">Experience the beauty of the Taj Mahal with this exclusive package.</p>
        <div id="tajCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="taj1.jpg" class="d-block w-100" alt="Taj Mahal 1">
                </div>
                <div class="carousel-item">
                    <img src="taj2.webp" class="d-block w-100" alt="Taj Mahal 2">
                </div>
                <div class="carousel-item">
                    <img src="taj3.jpg" class="d-block w-100" alt="Taj Mahal 3">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#tajCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#tajCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
        <div class="tour-container">
            <h3>Tour Itinerary</h3>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <h4>Day 1: Departure</h4>
                        <p>Board the train from Mumbai to Agra, overnight journey.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <h4>Day 2: Arrival & Taj Mahal</h4>
                        <p>Explore the Taj Mahal, Agra Fort, and local markets.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <h4>Day 3: Fatehpur Sikri</h4>
                        <p>Visit the historic city of Fatehpur Sikri.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <h4>Day 4: Local Sightseeing</h4>
                        <p>Enjoy Mughal gardens and the Yamuna riverfront.</p>
                    </div>
                </div>
                <div class="col-md-6 mx-auto">
                    <div class="card">
                        <h4>Day 5: Return Journey</h4>
                        <p>Board the train back to Mumbai.</p>
                    </div>
                </div>
            </div>
            <a href="booking.php" class="btn btn-custom mt-4">Book Now</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>