<?php

include 'auth-check.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

// Total expenses
$total = 0;

$stmt = $conn->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['total']) {
    $total = $row['total'];
}

// Recent expenses
$recent = $conn->prepare("
    SELECT * FROM expenses
    WHERE user_id = ?
    ORDER BY expense_date DESC
    LIMIT 5
");
$recent->bind_param("i", $user_id);
$recent->execute();
$recent_result = $recent->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card-box {
            border: none;
            border-radius: 12px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <!-- Header -->
    <h3 class="mb-1">Dashboard</h3>
    <p class="text-muted">Welcome, <?php echo $_SESSION['user_name']; ?></p>

    <!-- Stats -->
    <div class="row mb-4">

        <div class="col-md-6">
            <div class="stat-card">
                <h6>Total Expenses</h6>
                <h3>$<?php echo number_format($total, 2); ?></h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <h6>Quick Actions</h6>

                <a href="add-expense.php" class="btn btn-primary btn-sm mt-2">Add Expense</a>
                <a href="expenses.php" class="btn btn-outline-primary btn-sm mt-2">View All</a>

            </div>
        </div>

    </div>

    <!-- Recent Expenses -->
    <div class="card card-box shadow-sm p-3">

        <h5 class="mb-3">Recent Expenses</h5>

        <table class="table table-striped">

            <tr>
                <th>Amount</th>
                <th>Category</th>
                <th>Note</th>
                <th>Date</th>
            </tr>

            <?php while ($r = $recent_result->fetch_assoc()): ?>
                <tr>
                    <td>$<?php echo $r['amount']; ?></td>
                    <td><?php echo $r['category']; ?></td>
                    <td><?php echo $r['note']; ?></td>
                    <td><?php echo $r['expense_date']; ?></td>
                </tr>
            <?php endwhile; ?>

        </table>

    </div>

    <!-- Logout -->
    <div class="mt-3">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

</div>

</body>
</html>