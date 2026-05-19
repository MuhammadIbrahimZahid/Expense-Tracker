<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card-box {
            width: 100%;
            max-width: 520px;
            border: none;
            border-radius: 14px;
        }

        .title {
            font-weight: 600;
            font-size: 22px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px;
        }

        .btn {
            border-radius: 10px;
            padding: 10px;
        }

        .muted-link {
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="wrapper">

    <div class="card shadow card-box">

        <div class="card-body p-4">

            <div class="text-center mb-3">
                <div class="title">Add Expense</div>
                <small class="text-muted">Track your spending easily</small>
            </div>

            <!-- MESSAGE -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-info py-2">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form method="POST">

                <!-- AMOUNT -->
                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text"
                           name="amount"
                           class="form-control"
                           placeholder="Enter amount">
                </div>

                <!-- CATEGORY -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">Select Category</option>
                        <option value="Food">Food</option>
                        <option value="Travel">Travel</option>
                        <option value="Bills">Bills</option>
                        <option value="Shopping">Shopping</option>
                        <option value="Health">Health</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- NOTE -->
                <div class="mb-3">
                    <label class="form-label">Note</label>
                    <textarea name="note"
                              class="form-control"
                              rows="3"
                              placeholder="Add a note (optional)"></textarea>
                </div>

                <!-- DATE -->
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date"
                           name="expense_date"
                           class="form-control">
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary w-100">
                    Add Expense
                </button>

                <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">
                    Back to Dashboard
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>