<?php
session_start();

// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bookmytrain";

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Ensure User is Logged In
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to view your tickets.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Dynamically check which status column exists in the bookings table
$status_field = "'Paid' AS payment_status";
$columns_check = mysqli_query($conn, "SHOW COLUMNS FROM bookings");
$existing_columns = [];
if ($columns_check) {
    while ($col = mysqli_fetch_assoc($columns_check)) {
        $existing_columns[] = $col['Field'];
    }
}

if (in_array('payment_status', $existing_columns)) {
    $status_field = "b.payment_status";
} elseif (in_array('booking_status', $existing_columns)) {
    $status_field = "b.booking_status AS payment_status";
} elseif (in_array('status', $existing_columns)) {
    $status_field = "b.status AS payment_status";
}

// Fetch User Bookings using Prepared Statement
$query = "
    SELECT b.booking_id, b.train_id, t.train_name, t.source, t.destination, 
           t.departure_time, t.arrival_time, b.journey_date, b.booking_date, 
           b.total_fare, $status_field
    FROM bookings b
    JOIN train_details t ON b.train_id = t.train_id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Train Ticket - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .ticket-container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .ticket-header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #007bff;
        }
        .logo {
            width: 150px;
            margin-bottom: 10px;
        }
        .ticket-details {
            padding: 20px;
        }
        .ticket-info {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .status.paid {
            background-color: #28a745;
            color: white;
        }
        .status.pending {
            background-color: #ffc107;
            color: black;
        }
        .status.cancelled {
            background-color: #dc3545;
            color: white;
        }
        .print-btn {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="ticket-container">
            <div class="ticket-header">
                <img src="trainlogo.png" alt="BookMyTrain Logo" class="logo">
                <h2>Your Train Tickets</h2>
            </div>

            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $status_class = 'paid';
                    $raw_status = strtolower($row['payment_status'] ?? 'paid');

                    if ($raw_status === 'pending') {
                        $status_class = 'pending';
                    } elseif ($raw_status === 'cancelled') {
                        $status_class = 'cancelled';
                    }

                    echo "
                    <div class='ticket-details' id='ticket-{$row['booking_id']}'>
                        <div class='ticket-info'><strong>Train Name:</strong> <span>{$row['train_name']}</span></div>
                        <div class='ticket-info'><strong>Route:</strong> <span>{$row['source']} → {$row['destination']}</span></div>
                        <div class='ticket-info'><strong>Departure:</strong> <span>{$row['departure_time']}</span></div>
                        <div class='ticket-info'><strong>Arrival:</strong> <span>{$row['arrival_time']}</span></div>
                        <div class='ticket-info'><strong>Journey Date:</strong> <span>{$row['journey_date']}</span></div>
                        <div class='ticket-info'><strong>Booking Date:</strong> <span>{$row['booking_date']}</span></div>
                        <div class='ticket-info'><strong>Total Fare:</strong> <span>₹{$row['total_fare']}</span></div>
                        <div class='ticket-info'><strong>Payment Status:</strong> <span class='status {$status_class}'>{$row['payment_status']}</span></div>
                    </div>
                    <div class='print-btn'>
                        <button onclick='printTicket(\"ticket-{$row['booking_id']}\")' class='btn btn-primary'>Print Ticket</button>
                    </div>
                    <hr>";
                }
            } else {
                echo "<p class='text-center mt-3 text-danger'>No tickets found.</p>";
            }
            ?>

            <div class="text-center mt-3">
                <a href="booking_history.php" class="btn btn-secondary">Go to Home</a>
            </div>
        </div>
    </div>

    <script>
        function printTicket(ticketId) {
            var printElement = document.getElementById(ticketId);
            if (!printElement) return;

            var printContent = printElement.innerHTML;
            var win = window.open('', '', 'height=700,width=900');
            win.document.write('<!DOCTYPE html><html><head><title>Print Ticket</title>');
            win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
            win.document.write('<style>');
            win.document.write('body { font-family: sans-serif; padding: 20px; }');
            win.document.write('.ticket-info { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ddd; }');
            win.document.write('.status { font-weight: bold; padding: 5px 10px; border-radius: 5px; }');
            win.document.write('.status.paid { background-color: #28a745; color: white; }');
            win.document.write('.status.pending { background-color: #ffc107; color: black; }');
            win.document.write('.status.cancelled { background-color: #dc3545; color: white; }');
            win.document.write('</style>');
            win.document.write('</head><body>');
            win.document.write('<div style="max-width: 700px; margin: auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px;">');
            win.document.write('<h3 style="text-align: center; border-bottom: 2px solid #007bff; padding-bottom: 10px;">Train Booking Ticket</h3>');
            win.document.write(printContent);
            win.document.write('</div>');
            win.document.write('</body></html>');
            win.document.close();
            win.focus();
            setTimeout(function () {
                win.print();
                win.close();
            }, 300);
        }
    </script>

</body>
</html>

<?php
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>