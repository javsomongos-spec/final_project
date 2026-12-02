
<?php
require_once 'config/database.php';

$error = "";

// ASSIGN TENANT TO ROOM
if (isset($_POST['assign_room'])) {

    $tenantId = (int) $_POST['tenant_id'];
    $roomId = (int) $_POST['room_id'];
    $moveInDate = $_POST['move_in_date'];

    try {
        $pdo->beginTransaction();

        // Check if room is available
        $checkRoom = $pdo->prepare("
            SELECT room_status
            FROM rooms
            WHERE room_id = ?
            FOR UPDATE
        ");
        $checkRoom->execute([$roomId]);
        $room = $checkRoom->fetch();

        if (!$room || $room['room_status'] !== 'Available') {
            throw new Exception("Selected room is not available.");
        }

        // Insert assignment
        $stmt = $pdo->prepare("
            INSERT INTO room_assignments
            (tenant_id, room_id, move_in_date)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$tenantId, $roomId, $moveInDate]);

        // Update room status
        $updateRoom = $pdo->prepare("
            UPDATE rooms
            SET room_status = 'Occupied'
            WHERE room_id = ?
        ");

        $updateRoom->execute([$roomId]);

        $pdo->commit();

        header("Location: assignments.php");
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = $e->getMessage();
    }
}

// MOVE OUT TENANT
if (isset($_GET['moveout'])) {

    $assignmentId = (int) $_GET['moveout'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            SELECT room_id
            FROM room_assignments
            WHERE assignment_id = ?
              AND move_out_date IS NULL
            FOR UPDATE
        ");

        $stmt->execute([$assignmentId]);
        $assignment = $stmt->fetch();

        if ($assignment) {
            // Set move-out date
            $update = $pdo->prepare("
                UPDATE room_assignments
                SET move_out_date = CURDATE()
                WHERE assignment_id = ?
            ");
            $update->execute([$assignmentId]);

            // Set room as available
            $updateRoom = $pdo->prepare("
                UPDATE rooms
                SET room_status = 'Available'
                WHERE room_id = ?
            ");
            $updateRoom->execute([$assignment['room_id']]);
        }

        $pdo->commit();

        header("Location: assignments.php");
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = "Unable to process move-out.";
    }
}

// GET TENANTS
$tenants = $pdo->query("
    SELECT * FROM tenants
    ORDER BY first_name ASC
")->fetchAll();

// GET AVAILABLE ROOMS
$rooms = $pdo->query("
    SELECT * FROM rooms
    WHERE room_status = 'Available'
    ORDER BY room_number ASC
")->fetchAll();

// GET ASSIGNMENTS
$assignments = $pdo->query("
    SELECT
        ra.assignment_id,
        t.first_name,
        t.last_name,
        r.room_number,
        ra.move_in_date,
        ra.move_out_date
    FROM room_assignments ra
    INNER JOIN tenants t ON ra.tenant_id = t.tenant_id
    INNER JOIN rooms r ON ra.room_id = r.room_id
    ORDER BY ra.assignment_id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Assignment</title>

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

    <a href="rooms.php">
        <span class="material-icons">meeting_room</span> Rooms
    </a>

    <a href="assignments.php" class="active">
        <span class="material-icons">assignment</span> Room Assignment
    </a>

    <a href="payments.php">
        <span class="material-icons">payments</span> Payments
    </a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Room Assignment</h2>
        <span>Admin Panel</span>
    </div>

    <h3>Assign Tenant to Room</h3>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <div class="card">

        <form method="POST">

            <label>Select Tenant</label>

            <select name="tenant_id" required>
                <option value="">Choose Tenant</option>

                <?php foreach ($tenants as $tenant): ?>
                    <option value="<?= $tenant['tenant_id'] ?>">
                        <?= htmlspecialchars($tenant['first_name'] . ' ' . $tenant['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Select Available Room</label>

            <select name="room_id" required>
                <option value="">Choose Room</option>

                <?php foreach ($rooms as $room): ?>
                    <option value="<?= $room['room_id'] ?>">
                        <?= htmlspecialchars($room['room_number']) ?>
                        - ₱<?= number_format($room['room_price'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Move-in Date</label>

            <input type="date" name="move_in_date"
                   value="<?= date('Y-m-d') ?>" required>

            <button type="submit" name="assign_room">
                Assign Room
            </button>

        </form>

    </div>

    <h3 style="margin-top:30px;">Room Assignment List</h3>

    <div class="card">

        <table width="100%" cellpadding="12">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tenant Name</th>
                    <th>Room Number</th>
                    <th>Move-in Date</th>
                    <th>Move-out Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($assignments as $assignment): ?>

                <tr>
                    <td><?= $assignment['assignment_id'] ?></td>

                    <td>
                        <?= htmlspecialchars(
                            $assignment['first_name'] . ' ' .
                            $assignment['last_name']
                        ) ?>
                    </td>

                    <td><?= htmlspecialchars($assignment['room_number']) ?></td>

                    <td><?= htmlspecialchars($assignment['move_in_date']) ?></td>

                    <td>
                        <?= $assignment['move_out_date'] ?: '---' ?>
                    </td>

                    <td>
                        <?= $assignment['move_out_date'] ? 'Moved Out' : 'Occupied' ?>
                    </td>

                    <td>
                        <?php if (!$assignment['move_out_date']): ?>
                            <a href="assignments.php?moveout=<?= $assignment['assignment_id'] ?>"
                               onclick="return confirm('Are you sure this tenant is moving out?')">
                                Move Out
                            </a>
                        <?php else: ?>
                            ---
                        <?php endif; ?>
                    </td>
                </tr>

                <?php endforeach; ?>

                <?php if (empty($assignments)): ?>
                    <tr>
                        <td colspan="7">No room assignments found.</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
