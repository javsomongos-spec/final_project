
<?php
require_once 'config/database.php';

// Dashboard counts
$totalTenants = $pdo->query("SELECT COUNT(*) FROM tenants")->fetchColumn();

$totalRooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();

$occupiedRooms = $pdo->query("
    SELECT COUNT(*) FROM rooms
    WHERE room_status = 'Occupied'
")->fetchColumn();

$availableRooms = $pdo->query("
    SELECT COUNT(*) FROM rooms
    WHERE room_status = 'Available'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boarding House | Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <h2>Boarding House</h2>

    <a href="dashboard.php" class="active">
        <span class="material-icons">dashboard</span>
        Dashboard
    </a>

    <a href="tenants.php">
        <span class="material-icons">people</span>
        Tenants
    </a>

    <a href="rooms.php">
        <span class="material-icons">meeting_room</span>
        Rooms
    </a>

    <a href="assignments.php">
        <span class="material-icons">assignment</span>
        Room Assignment
    </a>

    <a href="payments.php">
        <span class="material-icons">payments</span>
        Payments
    </a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Dashboard</h2>
        <span>Admin Panel</span>
    </div>

    <h3>Welcome to Boarding House Management System!</h3>
    <p>Here's an overview of your boarding house.</p>

    <div class="cards">

        <div class="card">
            <span class="material-icons">people</span>
            <h3>Total Tenants</h3>
            <h1><?php echo $totalTenants; ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">meeting_room</span>
            <h3>Total Rooms</h3>
            <h1><?php echo $totalRooms; ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">bed</span>
            <h3>Occupied Rooms</h3>
            <h1><?php echo $occupiedRooms; ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">check_circle</span>
            <h3>Available Rooms</h3>
            <h1><?php echo $availableRooms; ?></h1>
        </div>

    </div>

</div>

</body>
</html>
