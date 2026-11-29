<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Famous Places - BookMyTrain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .offcanvas-backdrop.show {
            opacity: 0;
        }
        .card img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <div class="container d-flex justify-content-between align-items-center">
         
            <a class="navbar-brand" href="index.php">BookMyTrain</a>
            <a href="dashboard.php" class="btn btn-warning">Dashboard</a> <!-- Dashboard Button -->
        </div>
    </nav>
    
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Dashboard</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="list-group">
                <li class="list-group-item"><a href="#">Home</a></li>
                <li class="list-group-item"><a href="#">Bookings</a></li>
                <li class="list-group-item"><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Explore Famous Places in India</h2>
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="tajmahel.webp" class="card-img-top" alt="Taj Mahal">
                    <div class="card-body">
                        <h5 class="card-title">Taj Mahal, Agra</h5>
                        <p class="card-text">Visit one of the Seven Wonders of the World with our exclusive tour package.</p>
                        <a href="mumbaitotajmaha.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="jaipur.webp" class="card-img-top" alt="Jaipur">
                    <div class="card-body">
                        <h5 class="card-title">Jaipur, Rajasthan</h5>
                        <p class="card-text">Explore the royal heritage of Rajasthan with our Jaipur tour.</p>
                        <a href="RAJSTHANTOUR.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="kerla.webp" class="card-img-top" alt="Kerala">
                    <div class="card-body">
                        <h5 class="card-title">Kerala Backwaters</h5>
                        <p class="card-text">Enjoy a serene boat ride through Kerala's lush backwaters.</p>
                        <a href="kerlatrip.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="goa.webp" class="card-img-top" alt="Goa">
                    <div class="card-body">
                        <h5 class="card-title">Goa Beaches</h5>
                        <p class="card-text">Relax on the golden sands and enjoy vibrant nightlife in Goa.</p>
                        <a href="goatrip.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="varanasi.webp" class="card-img-top" alt="Varanasi">
                    <div class="card-body">
                        <h5 class="card-title">Varanasi, Uttar Pradesh</h5>
                        <p class="card-text">Experience the spiritual essence of India in Varanasi.</p>
                        <a href="varanasitrip.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card">
                    <img src="himachal_pradesh.webp" class="card-img-top" alt="Himachal Pradesh">
                    <div class="card-body">
                        <h5 class="card-title">Himachal Pradesh</h5>
                        <p class="card-text">Discover breathtaking landscapes and adventure sports in Himachal.</p>
                        <a href="himachal.php" class="btn btn-primary">View Package</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
