<?php
session_start();
include('db_connection.php');
$error = "";
$success = "";

if (isset($_GET['registration']) && $_GET['registration'] === 'success') {
    $success = "Admin registered successfully! Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone_number = trim($_POST['phone_number']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT admin_id, admin_name, password FROM admin WHERE phone_number = ?");
    $stmt->bind_param("s", $phone_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['admin_name'];

            // Redirected to Admin Dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid phone number or password.";
        }
    } else {
        $error = "Invalid phone number or password.";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
            width: 400px;
            text-align: center;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.7);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
        }
        .btn-custom {
            border: none;
            padding: 12px;
            font-size: 1.2rem;
            border-radius: 25px;
            transition: 0.3s;
            color: white;
            width: 100%;
            display: block;
            margin-top: 10px;
            background-color: #ff5e62;
        }
        .btn-custom:hover {
            background-color: #ff9966;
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
    <div class="login-container">
        <h2 class="mb-3">Admin Login</h2>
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
        <form action="admin_login.php" method="POST">
            <div class="mb-3">
                <input type="text" name="phone_number" class="form-control" placeholder="📱 Phone Number" required maxlength="10" pattern="[0-9]{10}">
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="🔒 Password" required>
            </div>
            <button type="submit" class="btn btn-custom">Login</button>
        </form>
        <div class="extra-links">
             <a href="admin_register.php">Register Admin</a>
        </div>
    </div>
</body>
</html>