<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
        }

        .container-box {
            max-width: 600px;
            margin-top: 60px;
        }

        .card {
            border: none;
            border-radius: 14px;
        }
    </style>
</head>

<body>

<div class="container container-box">

    <div class="card shadow">

        <div class="card-body p-4">

            <h3 class="mb-3">Edit Expense</h3>

            <?php if (!empty($message)): ?>
                <div class="alert alert-warning py-2">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" name="amount"
                           value="<?php echo $expense['amount']; ?>"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">

                        <option value="Food" <?php if($expense['category']=="Food") echo "selected"; ?>>Food</option>
                        <option value="Travel" <?php if($expense['category']=="Travel") echo "selected"; ?>>Travel</option>
                        <option value="Bills" <?php if($expense['category']=="Bills") echo "selected"; ?>>Bills</option>
                        <option value="Shopping" <?php if($expense['category']=="Shopping") echo "selected"; ?>>Shopping</option>
                        <option value="Health" <?php if($expense['category']=="Health") echo "selected"; ?>>Health</option>
                        <option value="Other" <?php if($expense['category']=="Other") echo "selected"; ?>>Other</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Note</label>
                    <textarea name="note" class="form-control" rows="3"><?php echo $expense['note']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date"
                           name="expense_date"
                           value="<?php echo $expense['expense_date']; ?>"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Update Expense
                </button>

                <a href="expenses.php" class="btn btn-outline-secondary w-100 mt-2">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>