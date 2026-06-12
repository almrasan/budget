<?php
session_start();
require "config.php";

// login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

// TODAY INCOME
$query = "SELECT SUM(amount) AS today_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income' AND DATE(created_at)=CURDATE()";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$today_income = $row['today_income'] ?? 0;

// YESTERDAY INCOME
$query = "SELECT SUM(amount) AS yesterday_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income' 
          AND DATE(created_at)=CURDATE() - INTERVAL 1 DAY";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$yesterday_income = $row['yesterday_income'] ?? 0;

// MONTH INCOME
$query = "SELECT SUM(amount) AS month_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income'
          AND MONTH(created_at)=MONTH(CURDATE()) 
          AND YEAR(created_at)=YEAR(CURDATE())";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$month_income = $row['month_income'] ?? 0;

// YEAR INCOME
$query = "SELECT SUM(amount) AS year_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income'
          AND YEAR(created_at)=YEAR(CURDATE())";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$year_income = $row['year_income'] ?? 0;

// TODAY EXPENSE
$query = "SELECT SUM(amount) AS today_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense' AND DATE(created_at)=CURDATE()";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$today_expense = $row['today_expense'] ?? 0;

// YESTERDAY EXPENSE
$query = "SELECT SUM(amount) AS yesterday_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense' 
          AND DATE(created_at)=CURDATE() - INTERVAL 1 DAY";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$yesterday_expense = $row['yesterday_expense'] ?? 0;

// MONTH EXPENSE
$query = "SELECT SUM(amount) AS month_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense'
          AND MONTH(created_at)=MONTH(CURDATE()) 
          AND YEAR(created_at)=YEAR(CURDATE())";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$month_expense = $row['month_expense'] ?? 0;

// YEAR EXPENSE
$query = "SELECT SUM(amount) AS year_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense'
          AND YEAR(created_at)=YEAR(CURDATE())";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$year_expense = $row['year_expense'] ?? 0;

// TOTAL INCOME
$query = "SELECT SUM(amount) AS total_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$total_income = $row['total_income'] ?? 0;

// TOTAL EXPENSE
$query = "SELECT SUM(amount) AS total_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$total_expense = $row['total_expense'] ?? 0;

// NET BALANCE
$net_balance = $total_income - $total_expense;
?>

<?php require "dash_header.php"; ?>

<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <?php require "aside.php"; ?>

    <!-- Main content -->
    <main class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h2>Budget Dashboard</h2>
                <p>Overview of your income and expenses</p>
            </div>

            <a href="export_pdf.php" class="btn btn-primary">
                <i class="fas fa-download"></i> Download PDF
            </a>
        </div>

        <!-- Income section -->
        <div class="content-card mb-4">
            <h4 class="section-title">Income's Data</h4>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="data-card income-card">
                        <div class="card-icon"><i class="fas fa-money-bill-trend-up"></i></div>
                        <h5>Rs. <?php echo number_format($today_income, 2); ?></h5>
                        <p>Today's Income</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card income-card">
                        <div class="card-icon"><i class="fas fa-coins"></i></div>
                        <h5>Rs. <?php echo number_format($yesterday_income, 2); ?></h5>
                        <p>Yesterday's Income</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card income-card">
                        <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                        <h5>Rs. <?php echo number_format($month_income, 2); ?></h5>
                        <p>This Month Income</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card income-card">
                        <div class="card-icon"><i class="fas fa-sack-dollar"></i></div>
                        <h5>Rs. <?php echo number_format($year_income, 2); ?></h5>
                        <p>This Year Income</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expense section -->
        <div class="content-card mb-4">
            <h4 class="section-title">Expense's Data</h4>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="data-card expense-card">
                        <div class="card-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h5>Rs. <?php echo number_format($today_expense, 2); ?></h5>
                        <p>Today's Expenses</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card expense-card">
                        <div class="card-icon"><i class="fas fa-receipt"></i></div>
                        <h5>Rs. <?php echo number_format($yesterday_expense, 2); ?></h5>
                        <p>Yesterday's Expenses</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card expense-card">
                        <div class="card-icon"><i class="fas fa-wallet"></i></div>
                        <h5>Rs. <?php echo number_format($month_expense, 2); ?></h5>
                        <p>This Month Expenses</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="data-card expense-card">
                        <div class="card-icon"><i class="fas fa-book"></i></div>
                        <h5>Rs. <?php echo number_format($year_expense, 2); ?></h5>
                        <p>This Year Expenses</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Totals -->
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="content-card">
                    <h4 class="section-title">Total Income</h4>
                    <div class="big-total-card income-card">
                        <div class="big-icon"><i class="fas fa-hand-holding-dollar"></i></div>
                        <h3>Rs. <?php echo number_format($total_income, 2); ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="content-card">
                    <h4 class="section-title">Total Expenses</h4>
                    <div class="big-total-card expense-card">
                        <div class="big-icon"><i class="fas fa-credit-card"></i></div>
                        <h3>Rs. <?php echo number_format($total_expense, 2); ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="content-card">
                    <h4 class="section-title">Net Balance</h4>
                    <div class="big-total-card <?php echo ($net_balance >= 0) ? 'income-card' : 'expense-card'; ?>">
                        <div class="big-icon">
                            <i class="fas fa-scale-balanced"></i>
                        </div>
                        <h3>Rs. <?php echo number_format($net_balance, 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<?php require "footer.php"  ?>

</body>

</html>