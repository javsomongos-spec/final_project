
<?php
require_once 'config/database.php';

$error = "";

// ADD PAYMENT
if (isset($_POST['add_payment'])) {
    $tenantId = (int) $_POST['tenant_id'];
    $amount = (float) $_POST['amount'];
    $paymentDate = $_POST['payment_date'];
    $paymentStatus = $_POST['payment_status'];

    if ($tenantId <= 0 || $amount <= 0 || $paymentDate === "") {
        $error = "Please enter valid payment information.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO payments
                (tenant_id, amount, payment_date, payment_status)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $tenantId,
                $amount,
                $paymentDate,
                $paymentStatus
            ]);

            header("Location: payments.php");
            exit;
        } catch (PDOException $e) {
            $error = "Unable to add payment.";
        }
    }
}

// UPDATE PAYMENT
if (isset($_POST['update_payment'])) {
    $id = (int) $_POST['payment_id'];
    $tenantId = (int) $_POST['tenant_id'];
    $amount = (float) $_POST['amount'];
    $paymentDate = $_POST['payment_date'];
    $paymentStatus = $_POST['payment_status'];

    if ($tenantId <= 0 || $amount <= 0 || $paymentDate === "") {
        $error = "Please enter valid payment information.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE payments
                SET tenant_id = ?,
                    amount = ?,
                    payment_date = ?,
                    payment_status = ?
                WHERE payment_id = ?
            ");

            $stmt->execute([
                $tenantId,
                $amount,
                $paymentDate,
                $paymentStatus,
                $id
            ]);

            header("Location: payments.php");
            exit;
        } catch (PDOException $e) {
            $error = "Unable to update payment.";
        }
    }
}

// DELETE PAYMENT
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        $stmt = $pdo->prepare("
            DELETE FROM payments
            WHERE payment_id = ?
        ");

        $stmt->execute([$id]);

        header("Location: payments.php");
        exit;
    } catch (PDOException $e) {
        $error = "Unable to delete payment.";
    }
}

// GET PAYMENT FOR EDITING
$editPayment = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("
        SELECT * FROM payments
        WHERE payment_id = ?
    ");

    $stmt->execute([$id]);
    $editPayment = $stmt->fetch();
}

// GET ALL TENANTS
$tenants = $pdo->query("
    SELECT * FROM tenants
    ORDER BY first_name ASC
")->fetchAll();

// GET ALL PAYMENTS
$payments = $pdo->query("
    SELECT payments.*, 
           tenants.first_name,
           tenants.last_name
    FROM payments
    INNER JOIN tenants
        ON payments.tenant_id = tenants.tenant_id
    ORDER BY payments.payment_id DESC
")->fetchAll();

// TOTAL PAYMENTS RECEIVED
$totalPayments = $pdo->query("
    SELECT COALESCE(SUM(amount), 0)
    FROM payments
    WHERE payment_status = 'Paid'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Boarding House</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="tenants.php">Tenants</a>
    <a href="rooms.php">Rooms</a>
    <a href="assignments.php">Room Assignments</a>
    <a href="payments.php" class="active">Payments</a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Payment Management</h2>
    </div>

    <?php if ($error !== ""): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <!-- TOTAL PAYMENTS -->
    <div class="card">
        <h3>Total Payments Received</h3>
        <h2>₱<?= number_format((float) $totalPayments, 2) ?></h2>
    </div>

    <!-- PAYMENT FORM -->
    <div class="card">

        <h3>
            <?= $editPayment ? "Edit Payment" : "Add New Payment" ?>
        </h3>

        <form method="POST">

            <?php if ($editPayment): ?>
                <input
                    type="hidden"
                    name="payment_id"
                    value="<?= $editPayment['payment_id'] ?>"
                >
            <?php endif; ?>

            <label>Select Tenant</label>

            <select name="tenant_id" required>
                <option value="">Choose Tenant</option>

                <?php foreach ($tenants as $tenant): ?>

                    <option
                        value="<?= $tenant['tenant_id'] ?>"
                        <?= (
                            (int) ($editPayment['tenant_id'] ?? 0)
                            === (int) $tenant['tenant_id']
                        ) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars(
                            $tenant['first_name'] . ' ' . $tenant['last_name']
                        ) ?>
                    </option>

                <?php endforeach; ?>
            </select>

            <label>Payment Amount</label>

            <input
                type="number"
                name="amount"
                step="0.01"
                min="0.01"
                required
                value="<?= htmlspecialchars($editPayment['amount'] ?? '') ?>"
            >

            <label>Payment Date</label>

            <input
                type="date"
                name="payment_date"
                required
                value="<?= htmlspecialchars($editPayment['payment_date'] ?? date('Y-m-d')) ?>"
            >

            <label>Payment Status</label>

            <select name="payment_status" required>

                <option value="Paid"
                    <?= (($editPayment['payment_status'] ?? 'Paid') === 'Paid') ? 'selected' : '' ?>>
                    Paid
                </option>

                <option value="Pending"
                    <?= (($editPayment['payment_status'] ?? '') === 'Pending') ? 'selected' : '' ?>>
                    Pending
                </option>

            </select>

            <?php if ($editPayment): ?>

                <button type="submit" name="update_payment">
                    Update Payment
                </button>

                <a href="payments.php">Cancel</a>

            <?php else: ?>

                <button type="submit" name="add_payment">
                    Add Payment
                </button>

            <?php endif; ?>

        </form>

    </div>

    <!-- PAYMENT TABLE -->
    <div class="card">

        <h3>Payment Records</h3>

        <table>
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Tenant Name</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($payments) > 0): ?>

                    <?php foreach ($payments as $payment): ?>

                        <tr>
                            <td><?= $payment['payment_id'] ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $payment['first_name'] . ' ' . $payment['last_name']
                                ) ?>
                            </td>

                            <td>
                                ₱<?= number_format((float) $payment['amount'], 2) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($payment['payment_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($payment['payment_status']) ?>
                            </td>

                            <td>
                                <a
                                    href="payments.php?edit=<?= $payment['payment_id'] ?>"
                                    style="color: blue;"
                                >
                                    Edit
                                </a>

                                |

                                <a
                                    href="payments.php?delete=<?= $payment['payment_id'] ?>"
                                    style="color: red;"
                                    onclick="return confirm('Are you sure you want to delete this payment?')"
                                >
                                    Delete
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No payment records found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
