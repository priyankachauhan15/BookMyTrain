<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    die("Invalid request!");
}

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

// Fetch booking details
$query = "SELECT total_fare FROM bookings WHERE booking_id = '$booking_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Booking not found!");
}

$row = mysqli_fetch_assoc($result);
$total_fare = $row['total_fare'];
$message = "";
$payment_success = false;

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_now'])) {
    $card_name = $_POST['card_name'];
    $card_number = $_POST['card_number'];
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];

    if (empty($card_name) || empty($card_number) || empty($expiry_date) || empty($cvv)) {
        $message = "All fields are required!";
    } elseif (strlen($card_number) != 16 || !ctype_digit($card_number)) {
        $message = "Invalid card number!";
    } elseif (strlen($cvv) != 3 || !ctype_digit($cvv)) {
        $message = "Invalid CVV!";
    } else {
        $transaction_id = "TXN" . rand(100000, 999999);

        // Update payment_status and booking_status
        $update_query = "UPDATE bookings SET payment_status = 'Paid', booking_status = 'Paid' WHERE booking_id = '$booking_id'";

        if (mysqli_query($conn, $update_query)) {
            $insert_payment = "INSERT INTO payments (booking_id, amount, payment_status, payment_method, transaction_id) 
                               VALUES ('$booking_id', '$total_fare', 'Completed', 'Credit Card', '$transaction_id')";
            mysqli_query($conn, $insert_payment);
            $payment_success = true;
        } else {
            $message = "Error processing payment: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function fillFakeCardDetails() {
            document.getElementById("card_name").value = "John Doe";
            document.getElementById("card_number").value = "4111111111111111";
            document.getElementById("expiry_date").value = "12/26";
            document.getElementById("cvv").value = "123";
        }
        function redirectToBooking() {
            window.location.href = "booking_history.php";
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Complete Your Payment</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Fare:</strong> ₹<?php echo number_format($total_fare, 2); ?></p>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Cardholder Name</label>
                                <input type="text" name="card_name" id="card_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Card Number</label>
                                <input type="text" name="card_number" id="card_number" class="form-control" maxlength="16" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expiry Date (MM/YY)</label>
                                    <input type="text" name="expiry_date" id="expiry_date" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">CVV</label>
                                    <input type="text" name="cvv" id="cvv" class="form-control" maxlength="3" required>
                                </div>
                            </div>
                            <button type="submit" name="pay_now" class="btn btn-success w-100">Pay Now</button>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($payment_success): ?>
    <div class="modal fade show" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Payment Successful</h5>
                </div>
                <div class="modal-body">
                    <p>Your payment has been successfully processed!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="redirectToBooking()">OK</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
