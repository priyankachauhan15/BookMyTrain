<?php
session_start();
include('db_connection.php');

// Restrict access to logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $train_number   = trim($_POST['train_number'] ?? '');
    $train_name     = trim($_POST['train_name'] ?? '');
    $source         = trim($_POST['source'] ?? '');
    $destination    = trim($_POST['destination'] ?? '');
    $departure_time = $_POST['departure_time'] ?? '';
    $arrival_time   = $_POST['arrival_time'] ?? '';
    $total_seats    = intval($_POST['total_seats'] ?? 100);
    $fare           = floatval($_POST['fare'] ?? 0);

    // Available seats start equal to total seats on new train creation
    $available_seats = $total_seats;

    // Check if train number already exists
    $check_stmt = $conn->prepare("SELECT train_id FROM train_details WHERE train_number = ? LIMIT 1");
    $check_stmt->bind_param("s", $train_number);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        $error_message = "A train with number $train_number already exists.";
        $check_stmt->close();
    } else {
        $check_stmt->close();

        // Insert into train_details matching the database schema
        $sql = "INSERT INTO train_details (train_number, train_name, source, destination, departure_time, arrival_time, total_seats, available_seats, fare) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssiid", $train_number, $train_name, $source, $destination, $departure_time, $arrival_time, $total_seats, $available_seats, $fare);
        
        if ($stmt->execute()) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    showSuccessMessage('Train added successfully!', 'admin_dashboard.php');
                });
            </script>";
        } else {
            $error_message = "Error adding train: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Train - BookMyTrain Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #333;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background-color: #1e3a5f;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
        .navbar-brand, .nav-link {
            color: white !important;
            font-size: 1.05rem;
        }
        .nav-link:hover {
            color: #f8c146 !important;
        }
        .btn-logout {
            background-color: #ff4d4d;
            color: white !important;
            font-weight: bold;
            border-radius: 20px;
            padding: 6px 16px;
            transition: 0.3s;
        }
        .btn-logout:hover {
            background-color: #ff1a1a;
        }
        .form-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
        }
        .btn-custom {
            background-color: #ff5e62;
            border: none;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 10px;
            transition: 0.3s;
            color: white;
            font-weight: 600;
        }
        .btn-custom:hover {
            background-color: #ff9966;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="admin_dashboard.php">BookMyTrain Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="adminNavbar">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="add_train.php">Add Train</a></li>
                <li class="nav-item"><a class="nav-link" href="modify_train.php">Modify Train</a></li>
                <li class="nav-item"><a class="nav-link" href="see_ticket_bookings.php">Bookings</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-logout" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <h3 class="text-center fw-bold text-dark mb-4">Add New Train</h3>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form method="POST" action="add_train.php">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Train Number</label>
                    <input type="text" name="train_number" class="form-control" placeholder="e.g. 12951" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Train Name</label>
                    <input type="text" name="train_name" class="form-control" placeholder="e.g. Rajdhani Express" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Source Station</label>
                    <input type="text" name="source" class="form-control" placeholder="e.g. Mumbai Central" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Destination Station</label>
                    <input type="text" name="destination" class="form-control" placeholder="e.g. New Delhi" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Departure Time</label>
                    <input type="time" name="departure_time" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Arrival Time</label>
                    <input type="time" name="arrival_time" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Total Seats</label>
                    <input type="number" name="total_seats" class="form-control" min="1" max="1000" value="120" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Fare (₹)</label>
                    <input type="number" step="0.01" name="fare" class="form-control" min="0" placeholder="e.g. 850.00" required>
                </div>
            </div>

            <button type="submit" class="btn btn-custom w-100 mt-2">Add Train</button>
        </form>
    </div>
</div>

<!-- Bootstrap Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">Success</h5>
            </div>
            <div class="modal-body text-center py-4">
                <p id="successMessageText" class="mb-0 fs-5"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success px-4" onclick="redirectToAdmin()">OK</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showSuccessMessage(message, redirectUrl) {
        document.getElementById("successMessageText").innerHTML = message;
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        window.redirectUrl = redirectUrl;
    }

    function redirectToAdmin() {
        window.location.href = window.redirectUrl;
    }
</script>

</body>
</html>