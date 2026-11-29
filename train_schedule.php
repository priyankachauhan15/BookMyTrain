<?php
session_start();
include('db_connection.php');

$sql = "SELECT * FROM train_details ORDER BY departure_time ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Schedule - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            font-family: 'Poppins', sans-serif;
            color: #333;
            min-height: 100vh;
        }
        .navbar {
            background-color: #1e3a5f;
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .nav-link:hover {
            color: #f8c146 !important;
        }
        .container-content {
            margin-top: 40px;
            margin-bottom: 50px;
        }
        .table-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 20px;
        }
        .table th {
            background-color: #f8c146 !important;
            color: #1e3a5f;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">BookMyTrain</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking.php">Book Ticket</a></li>
                    <li class="nav-item"><a class="nav-link active" href="train_schedule.php">Train Schedule</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking_history.php">Booking History</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container container-content">
        <h2 class="text-center mb-4 fw-bold text-dark">Train Schedule</h2>
        
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Train No</th>
                            <th>Train Name</th>
                            <th>Source</th>
                            <th>Destination</th>
                            <th>Departure Time</th>
                            <th>Arrival Time</th>
                            <th>Available Seats</th>
                            <th>Fare (₹)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['train_number']); ?></span></td>
                                    <td class="fw-semibold text-start"><?php echo htmlspecialchars($row['train_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['source']); ?></td>
                                    <td><?php echo htmlspecialchars($row['destination']); ?></td>
                                    <td><?php echo date('h:i A', strtotime($row['departure_time'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($row['arrival_time'])); ?></td>
                                    <td>
                                        <?php if ($row['available_seats'] > 20): ?>
                                            <span class="text-success fw-bold"><?php echo htmlspecialchars($row['available_seats']); ?></span>
                                        <?php elseif ($row['available_seats'] > 0): ?>
                                            <span class="text-warning fw-bold"><?php echo htmlspecialchars($row['available_seats']); ?></span>
                                        <?php else: ?>
                                            <span class="text-danger fw-bold">Full</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold">₹<?php echo number_format($row['fare'], 2); ?></td>
                                    <td>
                                        <a href="booking.php?train_id=<?php echo $row['train_id']; ?>" class="btn btn-sm btn-primary">Book</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-muted py-4">No train schedules available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>