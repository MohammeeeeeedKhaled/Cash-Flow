<?php
require 'resources/PHP_Data/db.php';
session_start(); // Start the session
if (!isset($_SESSION['email'])) {
  header('Location: index.html');
  exit();
}
// Get the user's details from the session
$username = $_SESSION['username'];
$email = $_SESSION['email'];

// Query to fetch accounts_no for the logged-in user
$query = "SELECT accounts_no FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Default account count
$accountCount = 0;
if ($row = $result->fetch_assoc()) {
    $accountCount = $row['accounts_no']; // Fetch the accounts_no value
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ca$hFlow</title>
  <link rel="stylesheet" href="Styles/main.css">
</head>
<body>
    <nav class="navsection">
    
        <img class="logo" src="resources/logo.png" alt="logo" >
        <h3 class="WebName">Ca$hFlow</h3>
        </a>
        <ul>
            <li><a href="main.php">Home</a></li>
            <li><a href = "history.php"> History </a></li>
            <li><a href="charts.php">Analysis</a></li>
        </ul>
        <button class= "setting-button" ><img src="resources/icons/man.png" alt="Info" style="width: 40px; height: 40px;"></button>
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

    <div class="container" id="accountContainer">
        <div class="accounts" id="accounts">
          <div class="placeholder" id="placeholder">Click + to add your first account</div>
        </div>
        <span class="add-icon" id="addButton">+</span>
      </div>
    
      <div class="details" id="details">
        <div class="blue-card">
          <h2 id="accountBalance">$0.00</h2>
          <div class="card-owner" id="accountOwner">Card Owner</div>
        </div>
        <div class="white-card">
          <div>
            <h4>Your Income</h4>
            <div class="amount" id="income">$0.00</div>
            <span>Your Income Amount</span>
          </div>
          <div>
            <h4>Total Expenses</h4>
            <div class="amount" id="expenses">$0.00</div>
            <span>Your Total Spend</span>
          </div>
        </div>
      </div>


        <div class="message" id="message-box">
              <label for="message">You MUST use a valid transaction amount and choose transaction method and category</label>
          </div>


      <div class="input-container" id="inputContainer">
        <label for="accountName">Account Name:</label>
        <input type="text" id="accountName" placeholder="Enter account name">
    
        <label for="accountBalanceInput">Account Balance:</label>
        <input type="number" id="accountBalanceInput" placeholder="Enter account balance">
    
        <button id="saveAccount">Save</button>
        <button id="inputContainerbutton">close</button>
      </div>
    
      <div class="transaction-container" id="transactionContainer">
        <label for="transactionType">Transaction Type:</label>
        <select id="transactionType">
        <option value="no"  disabled selected>choose Transaction method </option>
          <option value="income">Income</option>
          <option value="expense">Expense</option>
        </select>
    
        <label for="transactionCategory">Category:</label>
        <select id="transactionCategory">
        <option value="choose" disabled selected >choose Category</option>
          <option value="salary" disabled>Salary</option>
          <option value="food" disabled>Food</option>
          <option value="entertainment" disabled>Entertainment</option>
          <option value="shopping" disabled>Shopping</option>
          <option value="investment" disabled>investment</option>
        </select>
    
        <label for="transactionAmount">Amount:</label>
        <input type="number" id="transactionAmount" placeholder="Enter transaction amount">
    
        <button id="addTransaction">Add Transaction</button>
      </div>

      




      <div class="card-container" id="cards">
        <!-- Card 1 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/add.png" alt="Add Account Icon" class="card-icon">
                    <div class="card-title">Adding an Account</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>How to Start:</strong> Click the <code>+</code> button in the account container.<br>
                        <strong>Steps:</strong>
                        - Enter the account name.<br>
                        - Enter the balance.<br>
                        - Click <code>Save</code>.<br><br>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/search.png" alt="View Details Icon" class="card-icon">
                    <div class="card-title">Viewing Account Details</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>How to Start:</strong> Click on any account.<br>
                        <strong>What Happens:</strong> The details of the selected account, including balance, income, and expenses, will appear with smooth transitions.
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/wallet.png" alt="Add Transaction Icon" class="card-icon">
                    <div class="card-title">Adding a Transaction</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>How to Start:</strong> Select an account to view its details.<br>
                        <strong>Steps:</strong>
                        - Choose transaction type (income/expense).<br>
                        - Select the category.<br>
                        - Enter the amount and click <code>Add Transaction</code>.<br><br>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/people.png" alt="Manage Accounts Icon" class="card-icon">
                    <div class="card-title">Managing Multiple Accounts</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>How to Switch:</strong> Click on a different account.<br>
                        <strong>What Happens:</strong> Data updates dynamically, showing transactions specific to each account.
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/time.png" alt="Feedback Icon" class="card-icon">
                    <div class="card-title">Real-Time Feedback</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>Validation Checks:</strong> Alerts appear for empty fields, invalid amounts, or if max account limit is reached.<br>
                        <strong>Features:</strong> Real-time updates for all inputs.
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="card">
            <div class="card-inner">
                <div class="card-front">
                    <img src="resources/icons/like.png" alt="User-Friendly UI Icon" class="card-icon">
                    <div class="card-title">User-Friendly UI</div>
                </div>
                <div class="card-back">
                    <div class="card-description">
                        <strong>Dynamic Behavior:</strong> Buttons and forms adapt to user actions.<br>
                        <strong>Features:</strong> Smooth transitions and clear feedback enhance the overall experience.
                    </div>
                </div>
            </div>
        </div>
    </div>
  <script>

const accounts = [];
let accountCount = <?php echo json_encode($accountCount);?>;
console.log(accountCount);
const maxAccounts = 3;
const addButton = document.getElementById('addButton');
const accountsContainer = document.getElementById('accounts');
const accountContainer = document.getElementById('accountContainer');
const placeholder = document.getElementById('placeholder');
const details = document.getElementById('details');
const accountBalance = document.getElementById('accountBalance');
const accountOwner = document.getElementById('accountOwner');
const income = document.getElementById('income');
const expenses = document.getElementById('expenses');
const inputContainer = document.getElementById('inputContainer');
const accountNameInput = document.getElementById('accountName');
const accountBalanceInput = document.getElementById('accountBalanceInput');
const transactionContainer = document.getElementById('transactionContainer');
const saveAccountButton = document.getElementById('saveAccount');
const transactionType = document.getElementById('transactionType');
const transactionCategory = document.getElementById('transactionCategory');
const transactionAmount = document.getElementById('transactionAmount');
const addTransactionButton = document.getElementById('addTransaction');
const cards = document.getElementById('cards');
const messageBox = document.getElementById('message-box');

const inputContainerButton = document.getElementById('inputContainerbutton');
const input_Container = document.querySelector('.input-container');
const settingsDiv = document.querySelector('.settings-div');
const settingsButton = document.querySelector('.setting-button');
// Toggle Settings Menu Visibility
settingsButton.addEventListener('click', () => {
    settingsDiv.classList.toggle('visible');
});

addButton.addEventListener('click', () => {
  inputContainer.style.zIndex = '1';
  input_Container.classList.add('visiblee');
});

inputContainerButton.addEventListener('click', () => {
  input_Container.classList.remove('visiblee');
  inputContainer.style.zIndex = '0';
});


document.addEventListener('click', (event) => {
  if (
      !settingsDiv.contains(event.target) && 
      !settingsButton.contains(event.target) 
  ) {

      settingsDiv.classList.remove('visible');
  }
});

document.addEventListener('click', (event) => {
  if (
      !input_Container.contains(event.target) && 
      !addButton.contains(event.target)
  ) {

    input_Container.classList.remove('visiblee');
    inputContainer.style.zIndex = '0';
  }
});



// load accounts on loading
document.addEventListener('DOMContentLoaded', () => {
    fetch('resources/PHP_Data/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
               
                data.accounts.forEach(account => {
                    accounts.push({
                        name: account.account_name,
                        balance: parseFloat(account.balance),
                        income: parseFloat(account.income),
                        expenses: parseFloat(account.expenses),
                    });
                });

            
                accounts.forEach(account => {
                    const accountDiv = document.createElement('div');
                    accountDiv.classList.add('account');
                    accountDiv.textContent = account.name;
                    accountDiv.addEventListener('click', () => showAccountDetails(account.name));
                    accountsContainer.appendChild(accountDiv);
                });

                if (accounts.length >= maxAccounts) {
                    addButton.style.display = 'none';
                } else {
                    accountContainer.style.width = `${accountsContainer.scrollWidth + 50}px`;
                }
            }
        });
});

if(accountCount >= 1){
  placeholder.style.display = 'none';
}

addButton.addEventListener('click', () => {
  inputContainer.style.display = 'block';
});


saveAccountButton.addEventListener('click', () => {
  const name = accountNameInput.value;
  const balance = parseFloat(accountBalanceInput.value) || 0;

  if (name && !isNaN(balance) && accountCount < maxAccounts) {
    accountCount++;
    accounts.push({ name, balance, income: balance * 0, expenses: balance * 0});
    fetch('resources/PHP_Data/update_account_count.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `accountCount=${accountCount}&accountName=${accounts[accountCount-1].name}&balance=${accounts[accountCount-1].balance}&income=${accounts[accountCount-1].income}&expenses=${accounts[accountCount-1].expenses}`
    })
    .then(response => response.json());

    if (placeholder) {
      placeholder.remove();
    }

    const newAccount = document.createElement('div');
    newAccount.classList.add('account');
    newAccount.textContent = name;
    newAccount.addEventListener('click', () => showAccountDetails(name));
    accountsContainer.appendChild(newAccount);

    if (accountCount === 1) {
      showAccountDetails(name);
    }

    if (accountCount === maxAccounts) {
      addButton.style.display = 'none';
      accountContainer.style.width = `${accountsContainer.scrollWidth+20}px`;
    } else {
      accountContainer.style.width = `${accountsContainer.scrollWidth + 50}px`;
    }

    input_Container.classList.remove('visiblee');
    accountNameInput.value = '';
    accountBalanceInput.value = '';
  } else {
    alert('Please enter valid account details or ensure maximum accounts are not exceeded.');
  }
});

function showAccountDetails(name) {
  const account = accounts.find(acc => acc.name === name);
  if (account) {
    details.classList.remove('active');
      transactionContainer.style.display = 'none';
      cards.style.marginTop='350px';
    setTimeout(() => {

      accountBalance.textContent = `$${account.balance.toFixed(2)}`;
      accountOwner.textContent = name;
      income.textContent = `$${account.income.toFixed(2)}`;
      expenses.textContent = `$${account.expenses.toFixed(2)}`;

      details.classList.add('active');
      transactionContainer.style.display = 'block';
      cards.style.marginTop='100px';
      
    }, 300);

//new

transactionType.addEventListener('change', () => {
  const selectedType = transactionType.value;
  const category = transactionCategory.value;

  Array.from(transactionCategory.options).forEach(option => {
    option.disabled = false;
  });

  

  if (selectedType === 'income') {
    transactionCategory.querySelector('option[value="choose"]').selected = true;
    transactionCategory.querySelector('option[value="food"]').disabled = true;
    transactionCategory.querySelector('option[value="entertainment"]').disabled = true;
    transactionCategory.querySelector('option[value="shopping"]').disabled = true;
    transactionCategory.querySelector('option[value="choose"]').disabled = true;
  } else if (selectedType === 'expense') {
    transactionCategory.querySelector('option[value="choose"]').selected = true;
    transactionCategory.querySelector('option[value="salary"]').disabled = true;
    transactionCategory.querySelector('option[value="choose"]').disabled = true;
  }
});

// Disable all options initially when the page loads
document.addEventListener('DOMContentLoaded', () => {
  Array.from(transactionCategory.options).forEach(option => {
    transactionCategory.querySelector('option[value="food"]').disabled = true;
    transactionCategory.querySelector('option[value="entertainment"]').disabled = true;
    transactionCategory.querySelector('option[value="shopping"]').disabled = true;
    transactionCategory.querySelector('option[value="salary"]').disabled = true;
  });
});


addTransactionButton.onclick = () => {
  const type = transactionType.value;
  const category = transactionCategory.value;
  const amount = parseFloat(transactionAmount.value) || 0;

  if (amount > 0 && type!=='no' && category !=="choose") {
    if (type === 'income') {
      account.income += amount;
      account.balance += amount;
      income.classList.add('fade-out-up', 'income-color');
      accountBalance.classList.add('fade-out-up');

    } else if (type === 'expense') {
      account.expenses += amount;
      account.balance -= amount;
      expenses.classList.add('fade-out-up', 'expense-color');
      accountBalance.classList.add('fade-out-up');
    }

    setTimeout(() => {
      if (type === 'income') {
        income.textContent = `$${account.income.toFixed(2)}`;
        accountBalance.textContent = `$${account.balance.toFixed(2)}`;
        income.classList.remove('fade-out-up');
        accountBalance.classList.remove('fade-out-up');
        income.classList.add('fade-in-down');
        accountBalance.classList.add('fade-in-down');
      } else if (type === 'expense') {
        expenses.textContent = `$${account.expenses.toFixed(2)}`;
        accountBalance.textContent = `$${account.balance.toFixed(2)}`;
        expenses.classList.remove('fade-out-up');
        accountBalance.classList.remove('fade-out-up');
        expenses.classList.add('fade-in-down');
        accountBalance.classList.add('fade-in-down');
      }
    }, 300); 

    setTimeout(() => {
      if (type === 'income') {
        income.classList.remove('fade-in-down', 'income-color');
        accountBalance.classList.remove('fade-in-down');
      } else if (type === 'expense') {
        expenses.classList.remove('fade-in-down', 'expense-color');
        accountBalance.classList.remove('fade-in-down');
      }
    }, 600);

    transactionAmount.value = '';
    fetch('resources/PHP_Data/update_income_expenses.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `accountName=${account.name}&balance=${account.balance}&income=${account.income}&expenses=${account.expenses}&amount=${amount}&type=${type}&category=${category}`
    })
      .then(response => response.json());
  } else {
      messageBox.classList.add('error');
      setTimeout(() => {
                messageBox.classList.remove('error');
      } , 3000);
  }
};

  }
}
  </script>
  <script src="logout.js"></script>
</body>
</html>

