
<?php
require_once 'config/database.php';

// ADD TENANT
if (isset($_POST['add_tenant'])) {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $contact = trim($_POST['contact_number']);
    $address = trim($_POST['address']);

    $stmt = $pdo->prepare("
        INSERT INTO tenants (first_name, last_name, contact_number, address)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$firstName, $lastName, $contact, $address]);

    header("Location: tenants.php");
    exit;
}

// DELETE TENANT
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        $stmt = $pdo->prepare("DELETE FROM tenants WHERE tenant_id = ?");
        $stmt->execute([$id]);

        header("Location: tenants.php");
        exit;
    } catch (PDOException $e) {
        $error = "Cannot delete this tenant because they have related records.";
    }
}

// FETCH TENANTS
$stmt = $pdo->query("SELECT * FROM tenants ORDER BY tenant_id DESC");
$tenants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <h2>Boarding House</h2>

    <a href="dashboard.php">
        <span class="material-icons">dashboard</span> Dashboard
    </a>

    <a href="tenants.php" class="active">
        <span class="material-icons">people</span> Tenants
    </a>

    <a href="rooms.php">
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
        <h2>Tenant Management</h2>
        <span>Admin Panel</span>
    </div>

    <h3>Add New Tenant</h3>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <label>First Name</label>
            <input type="text" name="first_name" required>

            <label>Last Name</label>
            <input type="text" name="last_name" required>

            <label>Contact Number</label>
            <input type="text" name="contact_number">

            <label>Address</label>
            <textarea name="address"></textarea>

            <button type="submit" name="add_tenant">Add Tenant</button>
        </form>
    </div>

    <h3 style="margin-top:30px;">Tenant List</h3>

    <div class="card">
        <table width="100%" cellpadding="12">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tenants as $tenant): ?>
                <tr>
                    <td><?= htmlspecialchars($tenant['tenant_id']) ?></td>
                    <td><?= htmlspecialchars($tenant['first_name']) ?></td>
                    <td><?= htmlspecialchars($tenant['last_name']) ?></td>
                    <td><?= htmlspecialchars($tenant['contact_number'] ?? '') ?></td>
                    <td><?= htmlspecialchars($tenant['address'] ?? '') ?></td>
                    <td>
                        <a href="tenants.php?delete=<?= $tenant['tenant_id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this tenant?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($tenants)): ?>
                <tr>
                    <td colspan="6">No tenants found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
