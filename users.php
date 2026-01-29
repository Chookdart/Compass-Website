
<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Access denied. Please log in.");
}

$userId = $_SESSION['user_id'] ?? 0;


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$conn = new mysqli("localhost", "root", "", "wisdomDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user ID from query string (e.g., users.php?id=1)
$userId = intval($_GET['id'] ?? 0);
echo "User ID received: $userId<br>";


// Get user info
$userStmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows == 0) {
    echo "<h2>User not found for ID: $userId</h2>";
    exit;
}

$user = $userResult->fetch_assoc();

// Get user trips
$tripStmt = $conn->prepare("SELECT country, city, activities, info FROM trips WHERE user_id = ?");
$tripStmt->bind_param("i", $userId);
$tripStmt->execute();
$tripResult = $tripStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body {  
            margin: 0;  
            font-family: Arial, sans-serif;  
            background-image: url('pics/Background.png'); 
            background-size: cover;  
            background-repeat: no-repeat; 
        }  
        h2 { margin-top: 30px; }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 60%; /* Reduced width */
            margin: 0 auto; /* Center the container */
            border: 2px solid #03679a; /* Added border */
            margin-top: 100px; /* Added margin-top */
        }
        .trip { margin-bottom: 15px; padding: 10px; background: #f4f4f4; border-left: 4px solid #333; }
       .back-button, .logout-button {
            position: absolute;
            top: 20px;
            background-color:rgb(252, 252, 252);
            color: black;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            border: 2px solid #03679a;
            margin-top: 20px;
            font-weight: bold;
        }
        .back-button {
            left: 20px;
        }
        .logout-button {
            right: 20px;
        }
        .back-button:hover, .logout-button:hover {
            background-color: #024f7a;
        }
    </style>
</head>
<body>
    <a href="Compasshomepage.php" class="back-button">Back to Homepage</a>
     <a href="test.php" class="logout-button">Logout</a>

<div class="container">
    <h1><?= htmlspecialchars($user['username']) ?>'s Profile</h1>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>

    <h2>Travel Logs</h2>

    <?php if ($tripResult->num_rows > 0): ?>
        <?php while ($trip = $tripResult->fetch_assoc()): ?>
            <div class="trip">
                <strong>Country:</strong> <?= htmlspecialchars($trip['country']) ?><br>
                <strong>City:</strong> <?= nl2br(htmlspecialchars($trip['city'])) ?>
                <strong>Activities:</strong> <?= htmlspecialchars($trip['activities']) ?><br>
                <strong>Info:</strong> <?= nl2br(htmlspecialchars($trip['info'])) ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No travel logs found.</p>
    <?php endif; ?>
</div>

<?php
$userStmt->close();
$tripStmt->close();
$conn->close();
?>

</body>
</html>