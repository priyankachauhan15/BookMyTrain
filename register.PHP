<?php
include('db_connection.php');

session_start();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $age = intval($_POST['age'] ?? 0);

    // Validation checks
    if (!preg_match('/^[0-9]{10}$/', $phone_number)) {
        $error = "Phone number must be exactly 10 digits.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $error = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    } else {
        // Check if username, email, or phone number already exists
        $check_query = "SELECT id FROM user_register WHERE username = ? OR email = ? OR phone_number = ? LIMIT 1";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("sss", $username, $email, $phone_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username, Email, or Phone Number is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $is_verified = 1;

            // Direct user registration with active verification status
            $insert_query = "INSERT INTO user_register (name, username, email, phone_number, password, gender, address, age, is_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);

            // Fallback in case table doesn't have is_verified column
            if (!$insert_stmt) {
                $insert_query = "INSERT INTO user_register (name, username, email, phone_number, password, gender, address, age) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("sssssssi", $name, $username, $email, $phone_number, $hashed_password, $gender, $address, $age);
            } else {
                $insert_stmt->bind_param("sssssssii", $name, $username, $email, $phone_number, $hashed_password, $gender, $address, $age, $is_verified);
            }

            if ($insert_stmt->execute()) {
                header("Location: login.PHP?registration=success");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
            $insert_stmt->close();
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
    <title>User Registration - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding: 20px 0;
        }
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 420px;
            text-align: center;
        }
        .btn-custom {
            background-color: #f8c146;
            border: none;
            padding: 10px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: 0.3s;
            color: #1e3a5f;
            width: 100%;
            font-weight: 600;
        }
        .btn-custom:hover {
            background-color: #d9a031;
            color: #fff;
        }
        .btn-exit {
            background-color: #ff4d4d;
            border: none;
            padding: 10px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: 0.3s;
            color: white;
            width: 100%;
            margin-top: 10px;
        }
        .btn-exit:hover {
            background-color: #cc0000;
        }
        .password-requirements {
            font-size: 0.85rem;
            color: red;
            text-align: left;
            display: block;
            margin-bottom: 10px;
        }
    </style>
    <script>
        function validatePassword() {
            let password = document.getElementById('password').value;
            let error = document.getElementById('password-error');
            let regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

            if (!regex.test(password)) {
                error.innerHTML = "Password must be 8+ characters, include an uppercase letter, a lowercase letter, a number, and a special character.";
                return false;
            } else {
                error.innerHTML = "";
                return true;
            }
        }

        function validateForm(event) {
            let phone = document.getElementById('phone_number').value;
            if (!/^[0-9]{10}$/.test(phone)) {
                alert("Phone number must be exactly 10 digits.");
                event.preventDefault();
                return false;
            }
            if (!validatePassword()) {
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="card">
        <h4 class="mb-3 text-dark fw-bold">User Registration</h4>
        <div class="card-body p-0">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-start py-2"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form action="register.PHP" method="POST" onsubmit="validateForm(event)">
                <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="text" name="phone_number" id="phone_number" class="form-control mb-3" placeholder="Phone Number" required maxlength="10">
                <input type="number" name="age" class="form-control mb-3" placeholder="Age" required min="1" max="120">
                
                <div class="text-start mb-3">
                    <label class="form-label d-block text-secondary small fw-semibold">Gender</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Male" required>
                        <label class="form-check-label">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Female" required>
                        <label class="form-check-label">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Other" required>
                        <label class="form-check-label">Other</label>
                    </div>
                </div>

                <textarea name="address" class="form-control mb-3" placeholder="Address" rows="2" required></textarea>
                <input type="password" name="password" id="password" class="form-control mb-1" placeholder="Password" required oninput="validatePassword()">
                <small id="password-error" class="password-requirements"></small>
                
                <button type="submit" name="register" class="btn btn-custom mt-2">Register</button>
            </form>
            <button class="btn btn-exit" onclick="window.location.href='index.php'">Exit</button>
            <div class="mt-3">
                <small>Already registered? <a href="login.PHP" class="text-decoration-none fw-bold">Login Here</a></small>
            </div>
        </div>
    </div>
</body>
</html>