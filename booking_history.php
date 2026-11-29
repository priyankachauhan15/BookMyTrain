<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.PHP");
    exit();
}

$user_id = $_SESSION['user_id'];
$current_date = date('Y-m-d');
$message = "";

// Cancel Booking & restore seats
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);

    // Retrieve train_id and seats_booked before deleting
    $info_stmt = $conn->prepare("SELECT train_id, seats_booked FROM bookings WHERE booking_id = ? AND user_id = ?");
    $info_stmt->bind_param("ii", $booking_id, $user_id);
    $info_stmt->execute();
    $booking_info = $info_stmt->get_result()->fetch_assoc();
    $info_stmt->close();

    if ($booking_info) {
        $train_id = $booking_info['train_id'];
        $seats_to_restore = $booking_info['seats_booked'];

        // Delete booking
        $delete_stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = ? AND user_id = ?");
        $delete_stmt->bind_param("ii", $booking_id, $user_id);

        if ($delete_stmt->execute()) {
            // Restore seats back to train_details
            $restore_stmt = $conn->prepare("UPDATE train_details SET available_seats = available_seats + ? WHERE train_id = ?");
            $restore_stmt->bind_param("ii", $seats_to_restore, $train_id);
            $restore_stmt->execute();
            $restore_stmt->close();

            $message = "Ticket booking canceled successfully!";
        } else {
            $message = "Error canceling booking: " . $conn->error;
        }
        $delete_stmt->close();
    }
}

// Fetch booking records matching the database schema
$query = "SELECT b.booking_id, t.train_name, t.source, t.destination, b.seats_booked, 
                 b.booking_status, b.total_fare, b.journey_date, b.booking_date 
          FROM bookings b
          JOIN train_details t ON b.train_id = t.train_id
          WHERE b.user_id = ?
          ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History - BookMyTrain</title>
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
        .sidebar a:hover, .sidebar a.active {
            background: #495057;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center">BookMyTrain</h4>
    <hr>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="booking.php"><i class="fas fa-ticket-alt"></i> Book Ticket</a>
    <a href="search_train.php"><i class="fas fa-search"></i> Search Train</a>
    <a href="booking_history.php" class="active"><i class="fas fa-history"></i> Booking History</a>
    <a href="ticket.php"><i class="fas fa-receipt"></i> My Ticket</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand">Booking History</span>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (!empty($message)): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3"><i class="fas fa-list"></i> Your Bookings</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Train Name</th>
                                <th>Route</th>
                                <th>Seats</th>
                                <th>Total Fare</th>
                                <th>Journey Date</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['train_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['source'] . " → " . $row['destination']); ?></td>
                                        <td><?php echo htmlspecialchars($row['seats_booked']); ?></td>
                                        <td>₹<?php echo number_format($row['total_fare'], 2); ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($row['journey_date'])); ?></td>
                                        <td><?php echo date('d-M-Y H:i', strtotime($row['booking_date'])); ?></td>
                                        <td>
                                            <?php if ($row['booking_status'] == 'Confirmed'): ?>
                                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Confirmed</span>
                                            <?php elseif ($row['booking_status'] == 'Pending'): ?>
                                                <span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['booking_status']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['journey_date'] >= $current_date): ?>
                                                <form method="POST" action="booking_history.php" onsubmit="return confirm('Are you sure you want to cancel this booking?');" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                                    <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-times"></i> Cancel
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted small">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No bookings found. <a href="booking.php">Book your first ticket</a>.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>