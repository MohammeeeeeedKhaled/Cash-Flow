<?php
require "db.php";
session_start();

$email = $_SESSION['email'];

// Fetch accounts for the user
$query = "SELECT account_name, balance, income, expenses FROM accounts WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$accounts = [];
while ($row = $result->fetch_assoc()) {
    $accounts[] = $row; // Add each account to the array
}
echo json_encode(["success" => true, "accounts" => $accounts]);
?>
