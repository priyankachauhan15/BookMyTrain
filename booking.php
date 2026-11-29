<?php
session_start();
include("db_connection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.PHP");
    exit();
}

$train_query = "SELECT * FROM train_details";  
$train_result = mysqli_query($conn, $train_query);
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_ticket'])) {
    $user_id = $_SESSION['user_id']; 
    $train_id = intval($_POST['train_id']);
    $num_seats = intval($_POST['num_seats']); 
    $journey_date = $_POST['journey_date'];

    // Fetch train fare and check available seats
    $stmt = $conn->prepare("SELECT fare, available_seats FROM train_details WHERE train_id = ?");
    $stmt->bind_param("i", $train_id);
    $stmt->execute();
    $train_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($train_data) {
        if ($train_data['available_seats'] < $num_seats) {
            $error_message = "Only " . $train_data['available_seats'] . " seats available!";
        } else {
            $total_fare = $train_data['fare'] * $num_seats;
            $booking_status = 'Confirmed';

            // Insert into bookings table matching your exact schema
            $insert_stmt = $conn->prepare("INSERT INTO bookings (user_id, train_id, journey_date, seats_booked, total_fare, booking_status) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("iisids", $user_id, $train_id, $journey_date, $num_seats, $total_fare, $booking_status);

            if ($insert_stmt->execute()) {
                // Deduct booked seats from train
                $update_stmt = $conn->prepare("UPDATE train_details SET available_seats = available_seats - ? WHERE train_id = ?");
                $update_stmt->bind_param("ii", $num_seats, $train_id);
                $update_stmt->execute();
                $update_stmt->close();

                header("Location: booking_history.php");
                exit();
            } else {
                $error_message = "Error booking ticket: " . $conn->error;
            }
            $insert_stmt->close();
        }
    } else {
        $error_message = "Invalid train selected.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookMyTrain - Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: -250px;
            background: #343a40;
            color: white;
            padding-top: 20px;
            transition: left 0.3s ease;
            z-index: 1000;
        }
        .sidebar a { color: white; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover { background: #495057; }
        .hamburger {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #343a40;
        }
        .content {
            margin-left: 20px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }
        .sidebar.active {
            left: 0;
        }
        .content.active {
            margin-left: 270px;
        }
    </style>
    <script>
    function toggleDashboard() {
        const sidebar = document.getElementById("dashboard-sidebar");
        const content = document.getElementById("content");
        sidebar.classList.toggle("active");
        content.classList.toggle("active");
    }

    function updateTotalFare() {
        const trainSelect = document.getElementById("train_id");
        const numSeats = document.getElementById("num_seats").value;
        const totalFareInput = document.getElementById("total_fare");

        const selectedTrain = trainSelect.options[trainSelect.selectedIndex];
        const farePerSeat = selectedTrain.getAttribute("data-fare");

        if (farePerSeat && numSeats && numSeats > 0) {
            totalFareInput.value = (parseFloat(farePerSeat) * parseInt(numSeats)).toFixed(2);
        } else {
            totalFareInput.value = "";
        }
    }
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
        <button class="hamburger" onclick="toggleDashboard()">&#9776;</button>
        <span class="navbar-brand ms-2">Train Ticket Booking</span>
    </div>
</nav>

<div class="sidebar" id="dashboard-sidebar">
    <h4 class="text-center">BookMyTrain</h4>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="booking.php" class="active">Book Ticket</a>
    <a href="booking_history.php">Booking History</a>
    <a href="search_train.php">Search Train</a> 
    <a href="logout.php">Logout</a>
</div>

<div class="content" id="content">
    <div class="container mt-4" style="max-width: 600px;">
        <h4 class="mb-3">Book a Train Ticket</h4>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form method="POST" action="booking.php"> 
            <div class="mb-3">
                <label for="train_id" class="form-label">Select Train</label>
                <select class="form-select" name="train_id" id="train_id" onchange="updateTotalFare()" required>
                    <option value="">Select a Train</option>
                    <?php while ($train = mysqli_fetch_assoc($train_result)) { ?>
                        <option value="<?php echo $train['train_id']; ?>" data-fare="<?php echo $train['fare']; ?>">
                            <?php echo htmlspecialchars($train['train_name'] . " (" . $train['source'] . " to " . $train['destination'] . ") - ₹" . $train['fare']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="num_seats" class="form-label">Number of Seats</label>
                <input type="number" class="form-control" name="num_seats" id="num_seats" min="1" max="10" oninput="updateTotalFare()" required>
            </div>

            <div class="mb-3">
                <label for="journey_date" class="form-label">Journey Date</label>
                <input type="date" class="form-control" name="journey_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3">
                <label for="total_fare" class="form-label">Total Fare (₹)</label>
                <input type="text" class="form-control bg-light" name="total_fare" id="total_fare" readonly placeholder="0.00">
            </div>

            <button type="submit" name="book_ticket" class="btn btn-primary w-100">Book Now</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>