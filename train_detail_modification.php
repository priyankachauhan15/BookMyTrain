<?php
session_start();
include 'db_connection.php';

// Restrict access to logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if train_id is provided
if (!isset($_GET['train_id']) || empty($_GET['train_id'])) {
    die("Train ID is missing.");
}

$train_id = intval($_GET['train_id']);
$update_success = false;
$error_message = "";

// Update train details in database
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $train_number    = trim($_POST['train_number'] ?? '');
    $train_name      = trim($_POST['train_name'] ?? '');
    $source          = trim($_POST['source'] ?? '');
    $destination     = trim($_POST['destination'] ?? '');
    $departure_time  = $_POST['departure_time'] ?? '';
    $arrival_time    = $_POST['arrival_time'] ?? '';
    $total_seats     = intval($_POST['total_seats'] ?? 100);
    $available_seats = intval($_POST['available_seats'] ?? 100);
    $fare            = floatval($_POST['fare'] ?? 0);

    $update_query = "UPDATE train_details 
                     SET train_number = ?, train_name = ?, source = ?, destination = ?, 
                         departure_time = ?, arrival_time = ?, total_seats = ?, available_seats = ?, fare = ? 
                     WHERE train_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("ssssssiidi", $train_number, $train_name, $source, $destination, $departure_time, $arrival_time, $total_seats, $available_seats, $fare, $train_id);
    
    if ($update_stmt->execute()) {
        $update_success = true;
    } else {
        $error_message = "Error updating train details: " . $conn->error;
    }
    $update_stmt->close();
}

// Fetch latest train details from database
$query = "SELECT * FROM train_details WHERE train_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $train_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Train not found.");
}

$train = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Train Details - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #333;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 30px 15px;
        }
        .form-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
            max-width: 650px;
            margin: auto;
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

<div class="form-card">
    <h3 class="text-center fw-bold text-dark mb-4">Modify Train Details</h3>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Train Number</label>
                <input type="text" name="train_number" class="form-control" value="<?php echo htmlspecialchars($train['train_number']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Train Name</label>
                <input type="text" name="train_name" class="form-control" value="<?php echo htmlspecialchars($train['train_name']); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Source Station</label>
                <input type="text" name="source" class="form-control" value="<?php echo htmlspecialchars($train['source']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Destination Station</label>
                <input type="text" name="destination" class="form-control" value="<?php echo htmlspecialchars($train['destination']); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Departure Time</label>
                <input type="time" name="departure_time" class="form-control" value="<?php echo htmlspecialchars($train['departure_time']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Arrival Time</label>
                <input type="time" name="arrival_time" class="form-control" value="<?php echo htmlspecialchars($train['arrival_time']); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Total Seats</label>
                <input type="number" name="total_seats" class="form-control" min="1" value="<?php echo (int)$train['total_seats']; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Available Seats</label>
                <input type="number" name="available_seats" class="form-control" min="0" value="<?php echo (int)$train['available_seats']; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Fare (₹)</label>
                <input type="number" step="0.01" name="fare" class="form-control" min="0" value="<?php echo htmlspecialchars($train['fare']); ?>" required>
            </div>
        </div>

        <button type="submit" class="btn btn-custom w-100 mt-2">Save Changes</button>
        <a href="modify_train.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>

<?php if ($update_success): ?>
<script>
    Swal.fire({
        title: "Success!",
        text: "Train details updated successfully.",
        icon: "success",
        confirmButtonText: "OK"
    }).then(() => {
        window.location.href = "modify_train.php";
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>