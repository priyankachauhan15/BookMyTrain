<?php
session_start();
include('db_connection.php');

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $admin_name   = trim($_POST['admin_name'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     =$_POST['password'] ?? '';

    // Validation
    if (!preg_match('/^[0-9]{10}$/', $phone_number)) {$error = "Phone number must be exactly 10 digits.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {$error = "Please provide a valid email address.";
    } elseif (strlen($password) < 6) {$error = "Password must be at least 6 characters long.";
    } else {
        // Check if phone number or email is already registered
        $check_stmt =$conn->prepare("SELECT admin_id FROM admin WHERE phone_number = ? OR email = ? LIMIT 1");
        $check_stmt->bind_param("ss", $phone_number, $email);$check_stmt->execute();
        $check_result =$check_stmt->get_result();

        if ($check_result->num_rows > 0) {$error = "An admin with this phone number or email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert directly into the admin table
            $insert_stmt =$conn->prepare("INSERT INTO admin (admin_name, phone_number, email, password) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("ssss", $admin_name,$phone_number, $email,$hashed_password);

            if ($insert_stmt->execute()) {
                header("Location: admin_login.php?registration=success");
                exit();
            } else {
                $error = "Registration failed: " . $conn->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-family: 'Poppins', sans-serif;
            padding: 20px 0;
        }
        .register-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            padding: 35px 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.35);
            width: 420px;
            text-align: center;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.85);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 15px;
            color: #333;
        }
        .form-control:focus {
            background: #ffffff;
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.8);
        }
        .btn-custom {
            border: none;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 25px;
            transition: 0.3s;
            color: white;
            width: 100%;
            display: block;
            margin-top: 15px;
            background-color: #ff5e62;
            font-weight: 600;
        }
        .btn-custom:hover {
            background-color: #ff9966;
            color: white;
        }
        .extra-links {
            margin-top: 15px;
        }
        .extra-links a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }
        .extra-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2 class="mb-3 fw-bold">Admin Register</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-start py-2" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="admin_register.php" method="POST">
            <div class="mb-3">
                <input type="text" name="admin_name" class="form-control" placeholder="👤 Full Name" required>
            </div>
            <div class="mb-3">
                <input type="text" name="phone_number" class="form-control" placeholder="📱 Phone Number (10 digits)" required maxlength="10" pattern="[0-9]{10}">
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="✉️ Email Address" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="🔒 Password (min 6 characters)" required minlength="6">
            </div>
            <button type="submit" name="register" class="btn btn-custom">Register Admin</button>
        </form>

        <div class="extra-links">
            <span class="small">Already registered? </span>
            <a href="admin_login.php">Login Here</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>