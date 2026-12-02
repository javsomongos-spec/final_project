
<?php
require_once 'config/database.php';

$error = "";

// ADD ROOM
if (isset($_POST['add_room'])) {
    $roomNumber = trim($_POST['room_number']);
    $roomPrice = (float) $_POST['room_price'];
    $roomStatus = $_POST['room_status'];

    if ($roomNumber === "" || $roomPrice <= 0) {
        $error = "Please enter a valid room number and price.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO rooms (room_number, room_price, room_status)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$roomNumber, $roomPrice, $roomStatus]);

            header("Location: rooms.php");
            exit;
        } catch (PDOException $e) {
            $error = "Unable to add room. Please check the information.";
        }
    }
}

// UPDATE ROOM
if (isset($_POST['update_room'])) {
    $id = (int) $_POST['room_id'];
    $roomNumber = trim($_POST['room_number']);
    $roomPrice = (float) $_POST['room_price'];
    $roomStatus = $_POST['room_status'];

    if ($roomNumber === "" || $roomPrice <= 0) {
        $error = "Please enter a valid room number and price.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE rooms
                SET room_number = ?,
                    room_price = ?,
                    room_status = ?
                WHERE room_id = ?
            ");
            $stmt->execute([
                $roomNumber,
                $roomPrice,
                $roomStatus,
                $id
            ]);

            header("Location: rooms.php");
            exit;
        } catch (PDOException $e) {
            $error = "Unable to update room.";
        }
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
        $error = "Cannot delete this room because it has assignment records.";
    }
}

// GET ROOM FOR EDITING
$editRoom = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ?");
    $stmt->execute([$id]);

    $editRoom = $stmt->fetch();
}

// GET ALL ROOMS
$rooms = $pdo->query("
    SELECT * FROM rooms
    ORDER BY room_id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Boarding House</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="tenants.php">Tenants</a>
    <a href="rooms.php" class="active">Rooms</a>
    <a href="assignments.php">Room Assignments</a>
    <a href="payments.php">Payments</a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Room Management</h2>
    </div>

    <?php if ($error !== ""): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <!-- ROOM FORM -->
    <div class="card">

        <h3>
            <?= $editRoom ? "Edit Room" : "Add New Room" ?>
        </h3>

        <form method="POST">

            <?php if ($editRoom): ?>
                <input
                    type="hidden"
                    name="room_id"
                    value="<?= $editRoom['room_id'] ?>"
                >
            <?php endif; ?>

            <label>Room Number</label>
            <input
                type="text"
                name="room_number"
                required
                value="<?= htmlspecialchars($editRoom['room_number'] ?? '') ?>"
            >

            <label>Monthly Rental Price</label>
            <input
                type="number"
                name="room_price"
                step="0.01"
                min="0.01"
                required
                value="<?= htmlspecialchars($editRoom['room_price'] ?? '') ?>"
            >

            <label>Room Status</label>
            <select name="room_status" required>
                <option value="Available"
                    <?= (($editRoom['room_status'] ?? 'Available') === 'Available') ? 'selected' : '' ?>>
                    Available
                </option>

                <option value="Occupied"
                    <?= (($editRoom['room_status'] ?? '') === 'Occupied') ? 'selected' : '' ?>>
                    Occupied
                </option>
            </select>

            <?php if ($editRoom): ?>

                <button type="submit" name="update_room">
                    Update Room
                </button>

                <a href="rooms.php">Cancel</a>

            <?php else: ?>

                <button type="submit" name="add_room">
                    Add Room
                </button>

            <?php endif; ?>

        </form>

    </div>

    <!-- ROOM TABLE -->
    <div class="card">

        <h3>Room List</h3>

        <table>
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

                <?php if (count($rooms) > 0): ?>

                    <?php foreach ($rooms as $room): ?>

                        <tr>
                            <td><?= $room['room_id'] ?></td>

                            <td>
                                <?= htmlspecialchars($room['room_number']) ?>
                            </td>

                            <td>
                                ₱<?= number_format((float) $room['room_price'], 2) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($room['room_status']) ?>
                            </td>

                            <td>
                                <a
                                    href="rooms.php?edit=<?= $room['room_id'] ?>"
                                    style="color: blue;"
                                >
                                    Edit
                                </a>

                                |

                                <a
                                    href="rooms.php?delete=<?= $room['room_id'] ?>"
                                    style="color: red;"
                                    onclick="return confirm('Are you sure you want to delete this room?')"
                                >
                                    Delete
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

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
