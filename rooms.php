
<?php
require_once 'config/database.php';

$error = "";

// ADD ROOM
if (isset($_POST['add_room'])) {
    $roomNumber = trim($_POST['room_number']);
    $roomPrice = $_POST['room_price'];
    $roomStatus = $_POST['room_status'];

    $stmt = $pdo->prepare("
        INSERT INTO rooms (room_number, room_price, room_status)
        VALUES (?, ?, ?)
    ");

    try {
        $stmt->execute([$roomNumber, $roomPrice, $roomStatus]);
        header("Location: rooms.php");
        exit;
    } catch (PDOException $e) {
        $error = "Unable to add room. Check if the room number already exists.";
    }
}

// DELETE ROOM
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        $stmt = $pdo->prepare("DELETE FROM rooms WHERE room_id = ?");
        $stmt->execute([$id]);

        header("Location: rooms.php");
        exit;
    } catch (PDOException $e) {
        $error = "Cannot delete this room because it has an assignment record.";
    }
}

// FETCH ROOMS
$stmt = $pdo->query("SELECT * FROM rooms ORDER BY room_id DESC");
$rooms = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <h2>Boarding House</h2>

    <a href="dashboard.php">
        <span class="material-icons">dashboard</span> Dashboard
    </a>

    <a href="tenants.php">
        <span class="material-icons">people</span> Tenants
    </a>

    <a href="rooms.php" class="active">
        <span class="material-icons">meeting_room</span> Rooms
    </a>

    <a href="assignments.php">
        <span class="material-icons">assignment</span> Room Assignment
    </a>

    <a href="payments.php">
        <span class="material-icons">payments</span> Payments
    </a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Room Management</h2>
        <span>Admin Panel</span>
    </div>

    <h3>Add New Room</h3>

    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <div class="card">
        <form method="POST">

            <label>Room Number</label>
            <input type="text" name="room_number" required>

            <label>Monthly Room Price</label>
            <input type="number" name="room_price" min="0.01" step="0.01" required>

            <label>Room Status</label>
            <select name="room_status" required>
                <option value="Available">Available</option>
                <option value="Occupied">Occupied</option>
            </select>

            <button type="submit" name="add_room">Add Room</button>

        </form>
    </div>

    <h3 style="margin-top:30px;">Room List</h3>

    <div class="card">
        <table width="100%" cellpadding="12">

            <thead>
                <tr>
                    <th>Room ID</th>
                    <th>Room Number</th>
                    <th>Monthly Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?= htmlspecialchars($room['room_id']) ?></td>
                    <td><?= htmlspecialchars($room['room_number']) ?></td>
                    <td>₱<?= number_format($room['room_price'], 2) ?></td>
                    <td><?= htmlspecialchars($room['room_status']) ?></td>
                    <td>
                        <a href="rooms.php?delete=<?= $room['room_id'] ?>"
                           onclick="return confirm('Delete this room?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($rooms)): ?>
                <tr>
                    <td colspan="5">No rooms found.</td>
                </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

</body>
</html>
