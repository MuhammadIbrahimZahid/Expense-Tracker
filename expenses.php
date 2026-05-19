<?php

include 'auth-check.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT * FROM expenses
    WHERE user_id = ?
    ORDER BY expense_date DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Expenses</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card-box {
            border: none;
            border-radius: 12px;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>My Expenses</h3>

        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="add-expense.php" class="btn btn-primary btn-sm">+ Add Expense</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>

    <!-- Table Card -->
    <div class="card card-box shadow-sm">

        <div class="card-body">

            <?php if ($result->num_rows > 0): ?>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Amount</th>
                            <th>Category</th>
                            <th>Note</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($expense = $result->fetch_assoc()) : ?>

                        <tr>

                            <td><?php echo $expense['id']; ?></td>

                            <td>
                                <span class="fw-bold text-success">
                                    $<?php echo $expense['amount']; ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo $expense['category']; ?>
                                </span>
                            </td>

                            <td><?php echo $expense['note']; ?></td>

                            <td><?php echo $expense['expense_date']; ?></td>

                            <td>

                                <a href="edit-expense.php?id=<?php echo $expense['id']; ?>"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a href="delete-expense.php?id=<?php echo $expense['id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this expense?');">
                                    Delete
                                </a>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <h5 class="text-muted">No expenses found</h5>

                    <a href="add-expense.php" class="btn btn-primary mt-2">
                        Add Your First Expense
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>