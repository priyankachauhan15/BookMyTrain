<?php
session_start();
include('db_connection.php'); 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); 
    exit();
}


$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, phone_number, email, address FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}


$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - BookMyTrain</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            color: #333;
        }

        .card {
            width: 50%;
            margin-top: 50px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .card-header {
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .profile-details {
            margin-top: 20px;
        }

        .profile-details p {
            font-size: 1.2rem;
        }

        .btn-custom {
            background-color: #ff5e62;
            border: none;
            padding: 12px;
            font-size: 1.2rem;
            border-radius: 25px;
            color: white;
            width: 100%;
        }
        .btn-custom:hover {
            background-color: #ff9966;
        }
    </style>
</head>
<body>


<div class="card">
    <div class="card-header">
        User Profile
    </div>
    <div class="card-body">
        <div class="profile-details">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
            <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user['phone_number']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        </div>

       
        <a href="edit_profile.php" class="btn btn-custom">Edit Profile</a>
    </div>
</div>

</body>
</html>
