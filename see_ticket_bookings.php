<?php
session_start();
include('db_connection.php');

// Optional: restrict access to logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all bookings joining users, trains, and payments
$sql = "SELECT b.booking_id, 
               u.name AS user_name, 
               t.train_name, 
               t.total_seats, 
               b.seats_booked, 
               t.available_seats,
               b.booking_status, 
               COALESCE(p.payment_status, 'Unpaid') AS payment_status, 
               b.journey_date, 
               b.booking_date, 
               b.total_fare
        FROM bookings b
        JOIN user_register u ON b.user_id = u.id
        JOIN train_details t ON b.train_id = t.train_id
        LEFT JOIN payments p ON b.booking_id = p.booking_id
        ORDER BY b.booking_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>See Ticket Bookings - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .container {
            margin-top: 40px;
            margin-bottom: 50px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15);
        }
        .table th {
            background-color: #1e3a5f !important;
            color: white !important;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<div class="container-fluid px-4">
    <h2 class="text-center mb-4 fw-bold text-dark">See Ticket Bookings</h2>
    
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="text-center">
                    <tr>
                        <th>Booking ID</th>
                        <th>User Name</th>
                        <th>Train Name</th>
                        <th>Total Seats</th>
                        <th>Booked Seats</th>
                        <th>Available Seats</th>
                        <th>Booking Status</th>
                        <th>Payment Status</th>
                        <th>Journey Date</th>
                        <th>Booking Date</th>
                        <th>Total Fare (₹)</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($row['booking_id']); ?></td>
                                <td class="fw-semibold text-start"><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td class="text-start"><?php echo htmlspecialchars($row['train_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['total_seats']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['seats_booked']); ?></span></td>
                                <td><strong class="text-primary"><?php echo max(0, $row['available_seats']); ?></strong></td>
                                <td>
                                    <?php if ($row['booking_status'] == 'Confirmed'): ?>
                                        <span class="badge bg-success">Confirmed</span>
                                    <?php elseif ($row['booking_status'] == 'Pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?php echo htmlspecialchars($row['booking_status']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['payment_status'] == 'Completed' || $row['payment_status'] == 'Paid'): ?>
                                        <span class="badge bg-success">Paid</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d-M-Y', strtotime($row['journey_date'])); ?></td>
                                <td><?php echo date('d-M-Y H:i', strtotime($row['booking_date'])); ?></td>
                                <td class="fw-bold">₹<?php echo number_format($row['total_fare'], 2); ?></td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-muted py-4">No bookings found in the database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-primary px-4">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>