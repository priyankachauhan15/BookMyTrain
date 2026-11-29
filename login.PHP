<?php
include('db_connection.php');
session_start();

$error = '';
$success = '';

if (isset($_GET['registration']) && $_GET['registration'] === 'success') {
    $success = "Registration successful! You can now log in.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone_number = trim($_POST['phone_number']);
    $password = trim($_POST['password']);

    if (!empty($phone_number) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM user_register WHERE phone_number = ?");
        $stmt->bind_param("s", $phone_number);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid phone number or password.";
            }
        } else {
            $error = "You are not registered. Please register first.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
        .btn-custom {
            background-color: #f8c146;
            border: none;
            padding: 10px;
            font-size: 1.2rem;
            border-radius: 30px;
            color: #1e3a5f;
            width: 100%;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #d9a031;
            color: white;
        }
        .text-dark a {
            color: #1e3a5f;
            font-weight: bold;
            text-decoration: none;
        }
        .text-dark a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        User Login
    </div>
    <div class="card-body">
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
        <form action="login.PHP" method="POST">
            <div class="mb-3">
                <input type="text" name="phone_number" class="form-control" placeholder="Phone Number" required maxlength="10">
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-custom">Login</button>
        </form>
        <div class="mt-3 text-dark">
            <p>Not registered? <a href="register.PHP">Register Here</a></p>
            <p></p>
        </div>
    </div>
</div>
</body>
</html>