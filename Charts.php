<?php
require 'resources/PHP_Data/db.php';
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: index.html');
    exit();
}

$email = $_SESSION['email'];
$username = $_SESSION['username'];

// Get transactions data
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CashFlow - Financial Charts</title>
    <link rel="stylesheet" href="Styles/main.css">
    <style>


      .filters {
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

      .filter-select,
      .filter-input {
        padding: 8px;
        margin-right: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
      }

      .filter-select:hover,
      .filter-input:hover {
        border-color: #e79e20;
      }

      .date-range-inputs {
        display: none;
        gap: 10px;
        margin-top: 10px;
      }

      .date-range-inputs.visible {
        display: flex;
      }

      .chart-container {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin: 20px auto;
        max-width: 1200px;
      }

      .chart-title,
      .pie-title {
        font-size: 20px;
        color: #333;
        margin-bottom: 20px;
        text-align: center;
      }

      .chart-legend {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 20px 0;
      }

      .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #666;
      }

      .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
      }

      /* Bar Chart Styles */
      .bar-chart {
        min-height: 350px;
        padding: 40px 60px 0px 60px;
        position: relative;
        border-left: 2px solid #eee;
        border-bottom: 2px solid #eee;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        margin-bottom: 35px;
      }

      .bar-group {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        justify-content: center;
        min-width: 60px;
      }
      .bar {
        width: 45px;
        position: relative;
        border-radius: 4px 4px 0 0;
        animation: item-height 1s ease forwards;
      }
      @keyframes item-height {
        from {
          height: 0;
        }
      }

      .bar.income {
        background: linear-gradient(to bottom, #88c580, #6aaf61);
      }

      .bar.expense {
        background: linear-gradient(to bottom, #ff8080, #ff6666);
      }

      .bar-label {
        position: absolute;
        bottom: -15px;
        /* left: 50%; */
        transform: translateX(0%) rotate(20deg);
        font-size: 12px;
        color: #666;
        white-space: nowrap;
        transform-origin: top left;
      }

      .bar-value {
        position: absolute;
        top: -28px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 12px;
        color: #666;
        white-space: nowrap;
      }

      .y-axis {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        padding: 40px 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }

      .y-axis-label {
        transform: translateX(-50%);
        color: #666;
        font-size: 12px;
      }

      .summary-container {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin: 20px auto;
        max-width: 1200px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
      }

      .summary-card {
        padding: 20px;
        border-radius: 10px;
        background: #f8f9fa;
        text-align: center;
      }

      .summary-label {
        font-size: 14px;
        color: #666;
        margin-bottom: 8px;
      }

      .summary-value {
        font-size: 24px;
        font-weight: 600;
        color: #333;
      }

      .summary-value.positive {
        color: #6aaf61;
      }

      .summary-value.negative {
        color: #ff6666;
      }
      .pie-charts-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin: 20px auto;
        max-width: 1200px;
      }

      .pie-chart-wrapper {
        text-align: center;
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        position: relative; /* Added for legend positioning */
      }

      .pie-title {
        font-size: 1.2rem;
        margin-bottom: 1rem;
        color: #333;
      }

      .pie {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        margin: 1rem auto;
        background: gray;
      }

      .legend {
        position: absolute;
        top: 60px; /* Adjusted to align with top of pie */
        right: 20px; /* Adjusted to align with left of wrapper */
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        text-align: left;
        background: rgba(255,255,255,0.9); /* Added semi-transparent background */
        padding: 8px;
        border-radius: 4px;
        max-width: 150px; /* Added max-width for better layout */
      }

      .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        /* white-space: nowrap; Prevent text wrapping */
        overflow: hidden;
        text-overflow: ellipsis; /* Add ellipsis for long text */
      }

      .legend-color {
        min-width: 12px; /* Changed to min-width */
        height: 12px;
        border-radius: 2px;
        flex-shrink: 0; /* Prevent color square from shrinking */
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
        <li><a href = "history.php"> History </a></li>
        <li><a href="#hero">Analysis</a></li>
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

    <div class="filters">
      <div class="filter-group">
        <label class="filter-label">View Type</label>
        <select class="filter-select" id="viewType" onchange="updateChart()">
        <option value="every 3 hours">Every 3-hours</option>
          <option value="daily">Daily</option>
          <option value="weekly">Weekly</option>
          <option value="monthly">Monthly</option>
          <option value="category">By Category</option>
        </select>
      </div>

      <div class="filter-group">
        <label class="filter-label">Date Range</label>
        <select class="filter-select" id="dateRange" onchange="toggleDateInputs()">
          <option value="7">Last 7 Days</option>
          <option value="30">Last 30 Days</option>
          <option value="90">Last 3 Months</option>
          <option value="180">Last 6 Months</option>
          <option value="360">Last 1 Year</option>
          <option value="720">Last 2 Years</option>
        </select>
        
        <div class="date-range-inputs" id="customDateInputs">
          <input type="date" id="startDate" class="filter-input" onchange="updateChart()"/>
          <input type="date" id="endDate" class="filter-input" onchange="updateChart()"/>
        </div>
      </div>

      <div class="filter-group">
        <label class="filter-label">Data Type</label>
        <select class="filter-select" id="dataType" onchange="updateChart()">
          <option value="both">Income & Expenses</option>
          <option value="income">Income Only</option>
          <option value="expense">Expenses Only</option>
          <option value="net">Net Flow</option>
        </select>
      </div>
    </div>

    <div class="chart-container">
      <h2 class="chart-title">Financial Overview</h2>
      <div class="chart-legend">
        <div class="legend-item">
          <div class="legend-color" style="background: #88c580"></div>
          <span>Income</span>
        </div>
        <div class="legend-item">
          <div class="legend-color" style="background: #ff8080"></div>
          <span>Expenses</span>
        </div>
      </div>
      <div class="bar-chart" id="mainChart">
        <div class="y-axis" id="yAxis"></div>
      </div>
    </div>

    <div class="summary-container">
      <div class="summary-card">
        <div class="summary-label">Total Income</div>
        <div class="summary-value positive" id="totalIncome">$0.00</div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Total Expenses</div>
        <div class="summary-value negative" id="totalExpenses">$0.00</div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Net Balance</div>
        <div class="summary-value" id="netBalance">$0.00</div>
      </div>
    </div>
    <div class="pie-charts-container">
      <div class="pie-chart-wrapper">
        <div class="pie-title">Income by Account</div>
        <div class="pie" id="account-income-pie"></div>
        <div class="legend"></div>
      </div>
      <div class="pie-chart-wrapper">
        <div class="pie-title">Expenses by Account</div>
        <div class="pie" id="account-expenses-pie"></div>
        <div class="legend"></div>
      </div>
      <div class="pie-chart-wrapper">
        <div class="pie-title">Income by Category</div>
        <div class="pie" id="category-income-pie"></div>
        <div class="legend"></div>
      </div>
      <div class="pie-chart-wrapper">
        <div class="pie-title">Expenses by Category</div>
        <div class="pie" id="category-expenses-pie"></div>
        <div class="legend"></div>
      </div>
    </div>
    <script>
        const settingsDiv = document.querySelector('.settings-div');
const settingsButton = document.querySelector('.setting-button');
// Toggle Settings Menu Visibility
settingsButton.addEventListener('click', () => {
    settingsDiv.classList.toggle('visible');
});

document.addEventListener('click', (event) => {
  if (
      !settingsDiv.contains(event.target) && 
      !settingsButton.contains(event.target) 
  ) {

      settingsDiv.classList.remove('visible');
  }
});

      // Initialize transactions data from PHP
      const transactions = <?php echo $transactionsJson; ?>;

      function formatCurrency(amount) {
          return new Intl.NumberFormat('en-US', {
              style: 'currency',
              currency: 'EGP',
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
          }).format(amount);
      }

      function processData() {
          const viewType = document.getElementById('viewType').value;
          const dateRange = parseInt(document.getElementById('dateRange').value);
          const dataType = document.getElementById('dataType').value;
          const selectedUser = document.getElementById('userFilter').value;

          const end = new Date();
          const start = new Date();
          start.setDate(end.getDate() - dateRange);

          // Filter by date and user
          const filteredData = transactions.filter(t => {
              const date = new Date(t.date);
              return date >= start && date <= end && (selectedUser === 'all' || t.account === selectedUser);
          });

          // Group data
          const data = {};
          filteredData.forEach(transaction => {
              const date = new Date(transaction.date);
              let key;

              switch(viewType) {
                case 'every 3 hours':
        const hours = date.getHours();
        const roundedHour = Math.floor(hours / 3) * 3;
        key = `${date.toLocaleDateString()} ${roundedHour}:00 - ${roundedHour + 3}:00`;
        break;

                  case 'daily':
                      key = date.toLocaleDateString();
                      break;
                  case 'weekly':
                      const weekStart = new Date(date);
                      weekStart.setDate(date.getDate() - date.getDay());
                      key = `Week of ${weekStart.toLocaleDateString()}`;
                      break;
                  case 'monthly':
                      key = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                      break;
                  case 'category':
                      key = transaction.category;
                      break;
              }

              if (!data[key]) {
                  data[key] = { income: 0, expense: 0, net: 0 };
              }

              if (transaction.type === 'income') {
                  data[key].income += transaction.amount;
              } else {
                  data[key].expense += transaction.amount;
              }
              data[key].net = data[key].income - data[key].expense;
          });

          return data;
      }

      function renderChart(data) {
          const chart = document.getElementById('mainChart');
          const yAxis = document.getElementById('yAxis');
          const dataType = document.getElementById('dataType').value;

          // Clear chart
          chart.innerHTML = '<div class="y-axis" id="yAxis"></div>';
          yAxis.innerHTML = '';

          // Find max value
          let maxValue = 0;
          Object.values(data).forEach(value => {
              if (dataType === 'both' || dataType === 'income') {
                  maxValue = Math.max(maxValue, value.income);
              }
              if (dataType === 'both' || dataType === 'expense') {
                  maxValue = Math.max(maxValue, value.expense);
              }
              if (dataType === 'net') {
                  maxValue = Math.max(maxValue, Math.abs(value.net));
              }
          });

          maxValue = Math.ceil(maxValue / 1000) * 1000;

          // Add Y-axis labels
          for (let i = 5; i >= 0; i--) {
              const label = document.createElement('div');
              label.className = 'y-axis-label';
              label.textContent = formatCurrency(maxValue * i / 5);
              yAxis.appendChild(label);
          }

          // Create bars
          Object.entries(data).forEach(([label, value]) => {
              const barGroup = document.createElement('div');
              barGroup.className = 'bar-group';

              const labelDiv = document.createElement('div');
              labelDiv.className = 'bar-label';
              labelDiv.textContent = label;
              barGroup.appendChild(labelDiv);

              if (dataType === 'net') {
                  const bar = createBar(Math.abs(value.net), maxValue, value.net >= 0 ? 'income' : 'expense');
                  barGroup.appendChild(bar);
              } else {
                  if (dataType === 'both' || dataType === 'income') {
                      const bar = createBar(value.income, maxValue, 'income');
                      barGroup.appendChild(bar);
                  }
                  if (dataType === 'both' || dataType === 'expense') {
                      const bar = createBar(value.expense, maxValue, 'expense');
                      barGroup.appendChild(bar);
                  }
              }

              chart.appendChild(barGroup);
          });

          updateSummary(data);
      }

      function createBar(value, maxValue, type) {
          const bar = document.createElement('div');
          bar.className = `bar ${type}`;
          const height = (value / maxValue) * 300;
          bar.style.height = `${height}px`;


          const valueLabel = document.createElement('div');
          valueLabel.className = 'bar-value';
          valueLabel.textContent = formatCurrency(value);
          bar.appendChild(valueLabel);

          return bar;
      }

      function updateSummary(data) {
          let totalIncome = 0;
          let totalExpenses = 0;

          Object.values(data).forEach(value => {
              totalIncome += value.income;
              totalExpenses += value.expense;
          });

          const netBalance = totalIncome - totalExpenses;

          document.getElementById('totalIncome').textContent = formatCurrency(totalIncome);
          document.getElementById('totalExpenses').textContent = formatCurrency(totalExpenses);
          document.getElementById('netBalance').textContent = formatCurrency(netBalance);
          document.getElementById('netBalance').className =
              `summary-value ${netBalance >= 0 ? 'positive' : 'negative'}`;
      }

      function initializeUserFilter() {
          const users = <?php echo json_encode($accounts); ?>;
          const userFilter = document.createElement('select');
          userFilter.id = 'userFilter';
          userFilter.className = 'filter-select';

          userFilter.innerHTML = `
              <option value="all">All Accounts</option>
              ${users.map(user => `<option value="${user}">${user}</option>`).join('')}
          `;

          userFilter.addEventListener('change', updateChart);

          // Add to filters section
          const filterGroup = document.createElement('div');
          filterGroup.className = 'filter-group';
          filterGroup.innerHTML = '<label class="filter-label">Accounts </label>';
          filterGroup.appendChild(userFilter);

          document.querySelector('.filters').appendChild(filterGroup);
      }

      function updateChart() {
          const data = processData();
          renderChart(data);
      }

      // Initialize
      document.addEventListener('DOMContentLoaded', () => {
          initializeUserFilter();
          updateChart();

          // Add event listeners
          ['viewType', 'dateRange', 'dataType'].forEach(id => {
              document.getElementById(id).addEventListener('change', updateChart);
          });
      });
      function calculatePieData(transactions, type, groupBy) {
          const data = {};

          // Filter transactions by type (income or expense)
          const filteredTransactions = transactions.filter(t => t.type === type);

          // Group and sum transactions
          filteredTransactions.forEach(transaction => {
              const key = transaction[groupBy];
              if (!data[key]) {
                  data[key] = 0;
              }
              data[key] += Math.abs(transaction.amount);
          });

          // Calculate total
          const total = Object.values(data).reduce((sum, value) => sum + value, 0);

          // Calculate percentages and prepare final data
          return Object.entries(data).map(([key, value]) => ({
              label: key,
              value: value,
              percentage: total > 0 ? (value / total * 100) : 0
          }));
      }

      function getColorForIndex(index) {
          const colors = [
              '#0088FE', // Blue
              '#00C49F', // Green
              '#FFBB28', // Yellow
              '#FF8042', // Orange
              '#8884D8', // Purple
              '#82CA9D', // Light Green
              '#FFC658', // Light Orange
              '#A4DE6C'  // Lime
          ];
          return colors[index % colors.length];
      }

      function renderPieChart(elementId, data) {
          const pieElement = document.getElementById(elementId);
          const legendElement = pieElement.parentElement.querySelector('.legend');

          // Clear existing legend
          legendElement.innerHTML = '';

          // Generate conic gradient for pie chart
          let startPercentage = 0;
          const gradientParts = data.map((item, index) => {
              const color = getColorForIndex(index);
              const endPercentage = startPercentage + item.percentage;
              const gradientPart = `${color} ${startPercentage}% ${endPercentage}%`;
              startPercentage = endPercentage;
              return gradientPart;
          });

          // Apply gradient to pie chart
          pieElement.style.background = `conic-gradient(${gradientParts.join(', ')})`;

          // Update legend
          data.forEach((item, index) => {
              const legendItem = document.createElement('div');
              legendItem.className = 'legend-item';
              legendItem.innerHTML = `
                  <div class="legend-color" style="background: ${getColorForIndex(index)}"></div>
                  ${item.label} (${item.percentage.toFixed(1)}%)
              `;
              legendElement.appendChild(legendItem);
          });
      }

      function updatePieCharts() {
          // Get current filter values
          const dateRange = parseInt(document.getElementById('dateRange').value);
          const end = new Date();
          const start = new Date();
          start.setDate(end.getDate() - dateRange);

          // Filter transactions by date range
          const filteredTransactions = transactions.filter(t => {
              const date = new Date(t.date);
              return date >= start && date <= end;
          });

          // Generate and render all pie charts
          const charts = [
              { id: 'account-income-pie', type: 'income', groupBy: 'account' },
              { id: 'account-expenses-pie', type: 'expense', groupBy: 'account' },
              { id: 'category-income-pie', type: 'income', groupBy: 'category' },
              { id: 'category-expenses-pie', type: 'expense', groupBy: 'category' }
          ];

          charts.forEach(chart => {
              const data = calculatePieData(filteredTransactions, chart.type, chart.groupBy);
              renderPieChart(chart.id, data);
          });
      }

      // Add event listeners
      document.addEventListener('DOMContentLoaded', () => {
          // Add pie chart update to existing event listeners
          ['viewType', 'dateRange', 'dataType', 'userFilter'].forEach(id => {
              const element = document.getElementById(id);
              if (element) {
                  element.addEventListener('change', updatePieCharts);
              }
          });

          // Initial render
          updatePieCharts();
      });
    </script>
    <script src="logout.js"></script>
  </body>
</html>
