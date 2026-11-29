<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search_result = [];

// Fetch distinct station names for dropdown
$stations = [];
$station_query = "SELECT DISTINCT source FROM train_details UNION SELECT DISTINCT destination FROM train_details";
$station_result = mysqli_query($conn, $station_query);

if ($station_result) {
    while ($row = mysqli_fetch_assoc($station_result)) {
        $stations[] = $row['source'];
    }
}

// Handle train search
if (isset($_POST['search'])) {
    $from = mysqli_real_escape_string($conn, $_POST['from']);
    $to = mysqli_real_escape_string($conn, $_POST['to']);

    $query = "SELECT * FROM train_details WHERE source = '$from' AND destination = '$to'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_result[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Train</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #343a40;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center">BookMyTrain</h4>
    <hr>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="booking.php"><i class="fas fa-ticket-alt"></i> Book Ticket</a>
    <a href="search_train.php" class="active"><i class="fas fa-search"></i> Search Train</a>
    <a href="booking_history.php"><i class="fas fa-history"></i> Booking History</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand">Search Train</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3"><i class="fas fa-train"></i> Find Your Train</h4>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">From</label>
                            <select name="from" class="form-select" required>
                                <option value="" disabled selected>Select Station</option>
                                <?php foreach ($stations as $station): ?>
                                    <option value="<?= htmlspecialchars($station) ?>"><?= htmlspecialchars($station) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">To</label>
                            <select name="to" class="form-select" required>
                                <option value="" disabled selected>Select Station</option>
                                <?php foreach ($stations as $station): ?>
                                    <option value="<?= htmlspecialchars($station) ?>"><?= htmlspecialchars($station) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" name="search" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Results -->
        <?php if (isset($_POST['search'])): ?>
            <div class="card shadow mt-4">
                <div class="card-body">
                    <h4 class="mb-3"><i class="fas fa-list"></i> Available Trains</h4>
                    <?php if (empty($search_result)): ?>
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-exclamation-triangle"></i> No trains available for the selected route.
                        </div>
                    <?php else: ?>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Train Name</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Departure Time</th>
                                    <th>Arrival Time</th>
                                    <th>Seats Available</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($search_result as $train): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($train['train_name']) ?></td>
                                        <td><?= htmlspecialchars($train['source']) ?></td>
                                        <td><?= htmlspecialchars($train['destination']) ?></td>
                                        <td><?= htmlspecialchars($train['departure_time']) ?></td>
                                        <td><?= htmlspecialchars($train['arrival_time']) ?></td>
                                        <td><?= htmlspecialchars($train['available_seats']) ?></td>
                                        <td>
                                            <a href="booking.php?train_id=<?= $train['train_id'] ?>" class="btn btn-success btn-sm">
                                                <i class="fas fa-ticket-alt"></i> Book Now
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
