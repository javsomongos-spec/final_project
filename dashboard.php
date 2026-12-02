
<?php
require_once 'config/database.php';

// DASHBOARD COUNTS
$totalTenants = $pdo->query("
    SELECT COUNT(*) FROM tenants
")->fetchColumn();

$totalRooms = $pdo->query("
    SELECT COUNT(*) FROM rooms
")->fetchColumn();

$occupiedRooms = $pdo->query("
    SELECT COUNT(*) FROM rooms
    WHERE room_status = 'Occupied'
")->fetchColumn();

$availableRooms = $pdo->query("
    SELECT COUNT(*) FROM rooms
    WHERE room_status = 'Available'
")->fetchColumn();

$totalPayments = $pdo->query("
    SELECT COALESCE(SUM(amount), 0)
    FROM payments
    WHERE payment_status = 'Paid'
")->fetchColumn();

// RECENT PAYMENTS
$recentPayments = $pdo->query("
    SELECT
        p.payment_id,
        t.first_name,
        t.last_name,
        p.amount,
        p.payment_date,
        p.payment_status
    FROM payments p
    INNER JOIN tenants t
        ON p.tenant_id = t.tenant_id
    ORDER BY p.payment_id DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Boarding House Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

<!-- SIDEBAR -->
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

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="topbar">
        <h2>Dashboard</h2>
        <span>Admin Panel</span>
    </div>

    <h3>Welcome to Boarding House Management System!</h3>

    <p>Here's an overview of your boarding house.</p>

    <!-- STATISTICS CARDS -->
    <div class="cards">

        <div class="card">
            <span class="material-icons">people</span>
            <h3>Total Tenants</h3>
            <h1><?= $totalTenants ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">meeting_room</span>
            <h3>Total Rooms</h3>
            <h1><?= $totalRooms ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">bed</span>
            <h3>Occupied Rooms</h3>
            <h1><?= $occupiedRooms ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">check_circle</span>
            <h3>Available Rooms</h3>
            <h1><?= $availableRooms ?></h1>
        </div>

        <div class="card">
            <span class="material-icons">payments</span>
            <h3>Total Payments Received</h3>
            <h1 style="font-size:25px;">
                ₱<?= number_format($totalPayments, 2) ?>
            </h1>
        </div>

    </div>

    <!-- RECENT PAYMENTS -->
    <h3 style="margin-top:35px; margin-bottom:15px;">
        Recent Payments
    </h3>

    <div class="card">

        <table width="100%" cellpadding="12">

            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Tenant Name</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($recentPayments as $payment): ?>

                <tr>
                    <td><?= $payment['payment_id'] ?></td>

                    <td>
                        <?= htmlspecialchars(
                            $payment['first_name'] . ' ' .
                            $payment['last_name']
                        ) ?>
                    </td>

                    <td>
                        ₱<?= number_format($payment['amount'], 2) ?>
                    </td>

                    <td><?= htmlspecialchars($payment['payment_date']) ?></td>

                    <td><?= htmlspecialchars($payment['payment_status']) ?></td>
                </tr>

                <?php endforeach; ?>

                <?php if (empty($recentPayments)): ?>
                    <tr>
                        <td colspan="5">No payment records available.</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
