<?php
require 'resources/PHP_Data/db.php';
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: index.html');
    exit();
}
$username = $_SESSION['username'];
$email = $_SESSION['email'];

// Updated query with correct column name transDate
$query = "SELECT account_name as account, category, val as amount, typeTransaction as type, transTime FROM transactions WHERE email = ? ORDER BY transTime DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Convert to JSON for JavaScript use
$transactions = array();
while ($row = $result->fetch_assoc()) {
    $transactions[] = array(
        'date' => $row['transTime'],
        'category' => $row['category'],
        'amount' => floatval($row['amount']),
        'account' => $row['account'],
        'type' => $row['type']
    );
}
$transactionsJson = json_encode($transactions);

// Fetch distinct account names for the account filter
$accountQuery = "SELECT DISTINCT account_name FROM accounts WHERE email = ?";
$accountStmt = $conn->prepare($accountQuery);
$accountStmt->bind_param("s", $email);
$accountStmt->execute();
$accountResult = $accountStmt->get_result();

$accounts = array();
while ($row = $accountResult->fetch_assoc()) {
    $accounts[] = $row['account_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="Styles/main.css">
    <style>
        

        /* Filter Styles */
        .filter-container {
            width: 90%;
            max-width: 1200px;
            margin: 100px auto auto auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-container select,
        .filter-container input {
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .filter-button {
            background-color: #3e8825;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filter-button:hover {
            background-color: #2c3e50;
        }

        /* Records Table Styles */
        .records-container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
        }

        .records-table th,
        .records-table td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: left;
        }

        .records-table th {
            background-color: #99E2B4;
            color: white;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
        }

        .records-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .records-table tr:hover {
            background-color: #f0f0f0;
        }

        /* Expense and Income Coloring */
        .expense {
            color: red;
        }

        .income {
            color: green;
        }

        /* Sorting Arrow Styles */
        .sort-arrow {
            display: inline-block;
            margin-left: 5px;
            font-size: 12px;
        }

        .sort-arrow.asc::after {
            content: ' ▲';
            color: #333;
        }

        .sort-arrow.desc::after {
            content: ' ▼';
            color: #333;
        }
    </style>
</head>

<body>
<nav class="navsection">
    
    <img class="logo" src="resources/logo.png" alt="logo" >
    <h3 class="WebName">CashFlow</h3>
    </a>
    <ul>
        <li><a href="main.php">Home</a></li>
        <li><a href = "#hero"> History </a></li>
        <li><a href="charts.php">Analysis</a></li>
    </ul>
    <button class="setting-button" ><img src="resources/icons/man.png" alt="Info" style="width: 40px; height: 40px;"></button>
</nav>
<hr>

<div class="settings-div">
        <div class="about">
          <h1>About</h1>
          <br>
        <p>Username: <span><?php echo htmlspecialchars($username); ?></span></p>
        <p>Your email: <span><?php echo htmlspecialchars($email); ?></span></p>
        </div>
        <button class="setting-item" id="logout">Logout</button>  
</div>

    <div class="filter-container">
        <div>
            <label for="dateFrom">From:</label>
            <input type="datetime-local" id="dateFrom">

            <label for="dateTo">To:</label>
            <input type="datetime-local" id="dateTo">
        </div>

        <div>
            <select id="categoryFilter">
                <option value="">All Categories</option>
                <option value="salary">Salary</option>
                <option value="food">Food</option>
                <option value="entertainment">Entertainment</option>
                <option value="transfer">Transfer</option>
            </select>

            <select id="accountFilter">
                <option value="">All Accounts</option>
            </select>

            <select id="typeFilter">
                <option value="">All Types</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>

            <button class="filter-button" onclick="applyFilters()">Apply Filters</button>
        </div>
    </div>

    <div class="records-container">
        <table class="records-table" id="recordsTable">
            <thead>
                <tr>
                    <th>#<span class="sort-arrow"></span></th>
                    <th onclick="sortTable('date')">Date<span class="sort-arrow"></span></th>
                    <th onclick="sortTable('category')">Category<span class="sort-arrow"></span></th>
                    <th onclick="sortTable('account')">Account<span class="sort-arrow"></span></th>
                    <th onclick="sortTable('amount')">Amount<span class="sort-arrow"></span></th>
                </tr>
            </thead>
            <tbody id="recordsTableBody">
            </tbody>
        </table>
    </div>

    <script>
        
        const settingsDiv = document.querySelector('.settings-div');
const settingsButton = document.querySelector('.setting-button');
// Toggle Settings Menu Visibility
settingsButton.addEventListener('click', () => {
    settingsDiv.classList.toggle('visible');

    document.addEventListener('click', (event) => {
  if (
      !settingsDiv.contains(event.target) && 
      !settingsButton.contains(event.target) 
  ) {

      settingsDiv.classList.remove('visible');
  }
});



});
        // Load transactions from PHP
        let transactions = <?php echo $transactionsJson; ?>;
        

        function formatDateTime(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString();
        }

        function populateFilters() {
            const accountFilter = document.getElementById('accountFilter');
            const accounts = <?php echo json_encode($accounts); ?>;

            // Populate account filter
            accounts.forEach(account => {
                const option = document.createElement('option');
                option.value = account;
                option.textContent = account;
                accountFilter.appendChild(option);
            });
        }

        let currentSort = {
            column: null,
            direction: 'asc'
        };

        function loadRecords(filteredTransactions = null) {
            const recordsTableBody = document.getElementById('recordsTableBody');
            recordsTableBody.innerHTML = '';

            const displayTransactions = filteredTransactions || transactions;

            displayTransactions.forEach((transaction, index) => {
                const row = document.createElement('tr');
                const amountClass = transaction.type === 'expense' ? 'expense' : 'income';

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${formatDateTime(transaction.date)}</td>
                    <td>${transaction.category}</td>
                    <td>${transaction.account}</td>
                    <td class="${amountClass}">$${transaction.amount.toFixed(2)}</td>
                `;
                recordsTableBody.appendChild(row);
            });
        }

        function sortTable(column) {
            document.querySelectorAll('.sort-arrow').forEach(arrow => {
                arrow.classList.remove('asc', 'desc');
            });

            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.column = column;
                currentSort.direction = 'asc';
            }

            const currentColumnHeader = document.querySelector(`th:nth-child(${getColumnIndex(column) + 1}) .sort-arrow`);
            currentColumnHeader.classList.add(currentSort.direction);

            const sortedTransactions = [...transactions].sort((a, b) => {
                let valueA, valueB;

                if (column === 'date') {
                    valueA = new Date(a.date);
                    valueB = new Date(b.date);
                } else if (column === 'amount') {
                    valueA = a.amount;
                    valueB = b.amount;
                } else {
                    valueA = String(a[column]).toLowerCase();
                    valueB = String(b[column]).toLowerCase();
                }

                if (valueA < valueB) return currentSort.direction === 'asc' ? -1 : 1;
                if (valueA > valueB) return currentSort.direction === 'asc' ? 1 : -1;
                return 0;
            });

            loadRecords(sortedTransactions);
        }

        function getColumnIndex(column) {
            const columns = ['index', 'date', 'category', 'account', 'amount'];
            return columns.indexOf(column);
        }

        function applyFilters() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const categoryFilter = document.getElementById('categoryFilter').value;
            const accountFilter = document.getElementById('accountFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;

            const filteredTransactions = transactions.filter(transaction => {
                const transDate = new Date(transaction.date);
                const isDateInRange = (!dateFrom || transDate >= new Date(dateFrom)) &&
                    (!dateTo || transDate <= new Date(dateTo));
                const isCategoryMatch = !categoryFilter || transaction.category === categoryFilter;
                const isAccountMatch = !accountFilter || transaction.account === accountFilter;
                const isTypeMatch = !typeFilter || transaction.type === typeFilter;

                return isDateInRange && isCategoryMatch && isAccountMatch && isTypeMatch;
            });

            loadRecords(filteredTransactions);
        }

        document.addEventListener('DOMContentLoaded', () => {
            populateFilters();
            loadRecords();
        });
    </script>
    <script src="logout.js"></script>
</body>
</html>
