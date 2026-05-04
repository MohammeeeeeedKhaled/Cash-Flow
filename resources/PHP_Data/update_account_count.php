<?php
require "db.php";
session_start();

$email = $_SESSION['email'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure the user is logged in
    if (!isset($_SESSION['email'])) {
        echo json_encode(["success" => false, "error" => "User not logged in."]);
        exit;
    }
    // Retrieve data from the POST request
    $newAccountCount = intval($_POST['accountCount']);
    $account_name = $_POST['accountName'];
    $balance = floatval($_POST['balance']);
    $income = floatval($_POST['income']);
    $expenses = floatval($_POST['expenses']);

    // Update the accounts_no column in the users table
    $queryUpdate = "UPDATE users SET accounts_no = ? WHERE email = ?";
    $stmtUpdate = $conn->prepare($queryUpdate);
    $stmtUpdate->bind_param("is", $newAccountCount, $email);

    if ($stmtUpdate->execute()) {
        // Insert a new account into the accounts table
        $queryInsert = "INSERT INTO accounts (email, account_name, balance, income, expenses) VALUES (?, ?, ?, ?, ?)";
        $stmtInsert = $conn->prepare($queryInsert);
        $stmtInsert->bind_param("ssddd", $email, $account_name, $balance, $income, $expenses);

        if ($stmtInsert->execute()) {
            echo json_encode(["success" => true]);
        }
    }
}
?>

