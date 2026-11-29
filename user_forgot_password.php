<?php
session_start();
include('db_connection.php');

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_password'])) {
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $new_password)) {
        $error = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    } else {
        // Authenticate user using registered email and phone number
        $stmt = $conn->prepare("SELECT id FROM user_register WHERE email = ? AND phone_number = ?");
        $stmt->bind_param("ss", $email, $phone_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update user password directly
            $update_stmt = $conn->prepare("UPDATE user_register SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user['id']);

            if ($update_stmt->execute()) {
                $success = "Password reset successfully! Redirecting to login...";
                header("refresh:2;url=login.PHP");
            } else {
                $error = "Database error. Failed to update password.";
            }
            $update_stmt->close();
        } else {
            $error = "No user account found matching that email and phone number.";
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
    <title>User Forgot Password - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #002147, #004080);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            padding: 20px 0;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 420px;
            text-align: center;
            color: #333;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
        .btn-custom {
            background-color: #B8860B;
            border: none;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: 0.3s;
            color: #fff;
            width: 100%;
        }
        .btn-custom:hover {
            background-color: #8B6508;
        }
        .back-link {
            text-decoration: none;
            color: #004080;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h3 class="mb-3">Reset Password</h3>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <?php if (!empty($success)) { ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php } ?>

        <form action="user_forgot_password.php" method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Registered Email" required>
            <input type="text" name="phone_number" class="form-control mb-3" placeholder="Registered Phone Number" required maxlength="10">
            <input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>
            <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>
            <button type="submit" name="reset_password" class="btn btn-custom">Reset Password</button>
        </form>
        <p class="mt-3 mb-0"><a href="login.PHP" class="back-link">Back to Login</a></p>
    </div>
</body>
</html>