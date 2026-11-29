<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_picture"])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES["profile_picture"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = ["jpg", "jpeg", "png", "gif"];
    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $update_query = "UPDATE user_register SET profile_picture = '$target_file' WHERE id = '$user_id'";
            mysqli_query($conn, $update_query);
        }
    }
}

$user_query = "SELECT * FROM user_register WHERE id = '$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - BookMyTrain</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #f5f7fa, #c3cfe2);
            font-family: 'Roboto', sans-serif;
            color: #333;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .navbar {
            background-color: #1e3a5f;
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }

        .nav-item a {
            color: white;
            font-size: 1.2rem;
            padding: 10px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .nav-item a:hover {
            background-color: #ff5e62;
        }

        .profile-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .profile-container:hover {
            transform: scale(1.03);
        }

        .profile-picture {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1e3a5f;
            transition: all 0.3s ease-in-out;
        }

        .profile-picture:hover {
            box-shadow: 0px 0px 20px #f8c146;
            transform: scale(1.1);
        }

        .upload-btn {
            background: #f8c146;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
            color: white;
        }

        .upload-btn:hover {
            background: #d9a031;
            transform: scale(1.05);
        }

        .info-box {
            text-align: left;
            padding: 12px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.8);
            margin: 10px 0;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
            color: #1e3a5f;
            font-weight: bold;
        }

        .info-box i {
            margin-right: 10px;
            color: #f8c146;
        }

        .back-btn {
            background: #1e3a5f;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #163152;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .profile-container {
                max-width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">BookMyTrain</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Section -->
<div class="container">
    <div class="profile-container">
        <h2 class="mb-3" style="color: #1e3a5f;">User Profile</h2>
        <form action="profile.php" method="POST" enctype="multipart/form-data">
            <img src="<?= !empty($user['profile_picture']) ? $user['profile_picture'] : 'uploads/default_profile.png'; ?>" class="profile-picture mb-3" alt="Profile Picture">
            <input type="file" name="profile_picture" class="form-control mb-3" required>
            <button type="submit" class="btn upload-btn">Upload Profile Picture</button>
        </form>
        
        <h4 class="mt-4 text-primary"><?= $user['name']; ?></h4>
        
        <div class="info-box"><i class="fas fa-user"></i> <strong>Username:</strong> <?= $user['username']; ?></div>
        <div class="info-box"><i class="fas fa-envelope"></i> <strong>Email:</strong> <?= $user['email']; ?></div>
        <div class="info-box"><i class="fas fa-phone"></i> <strong>Phone:</strong> <?= $user['phone_number']; ?></div>
        
        <a href="dashboard.php" class="btn back-btn mt-4">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
