<?php

include 'auth-check.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {

    $expense_id = $_GET['id'];

    // Delete only user's own expense
    $stmt = $conn->prepare("
        DELETE FROM expenses
        WHERE id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $expense_id, $user_id);

    $stmt->execute();

    $stmt->close();
}

header("Location: expenses.php");
exit;
?>