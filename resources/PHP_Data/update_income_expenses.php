<?php
require "db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure the user is logged in
    if (!isset($_SESSION['email'])) {
        echo json_encode(["success" => false, "error" => "User not logged in."]);
        exit;
    }

    $email = $_SESSION['email'];
    $accountName = $_POST['accountName'];
    $balance = floatval($_POST['balance']);
    $income = floatval($_POST['income']);
    $expenses = floatval($_POST['expenses']);
    $category = $_POST['category'];
    $value = floatval($_POST['amount']);
    $type = $_POST['type'];

    if ($accountName) {
        // Update the account's data in the database
        $query = "UPDATE accounts 
                SET balance = ?, income = ?, expenses = ? 
                WHERE email = ? AND account_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ddsss", $balance, $income, $expenses, $email, $accountName);

        if ($stmt->execute()) {
            // Insert into transactions table
            $queryInsert = "INSERT INTO transactions (email, account_name, category, val, typeTransaction) VALUES (?, ?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($queryInsert);
            $stmtInsert->bind_param("sssds", $email, $accountName, $category, $value, $type);

            if ($stmtInsert->execute()) {
                echo json_encode(["success" => true]);
            }
        }
    }
}
?>

