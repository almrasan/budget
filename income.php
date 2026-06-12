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

// DELETE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM budget WHERE id='$id' AND user_id='$user_id' AND type='income'";
    mysqli_query($con, $query);
    header("Location: income.php");
    exit();
}

// TOTAL INCOME
$query = "SELECT SUM(amount) AS total_income FROM budget WHERE user_id='$user_id' AND type='income'";
$result_total = mysqli_query($con, $query);
$row_total = mysqli_fetch_assoc($result_total);
$total_income = $row_total['total_income'] ?? 0;

// TODAY INCOME
$query = "SELECT SUM(amount) AS today_income 
          FROM budget 
          WHERE user_id='$user_id' 
          AND type='income' 
          AND DATE(created_at)=CURDATE()";
$result_today = mysqli_query($con, $query);
$row_today = mysqli_fetch_assoc($result_today);
$today_income = $row_today['today_income'] ?? 0;

// MONTH INCOME
$query = "SELECT SUM(amount) AS month_income 
          FROM budget 
          WHERE user_id='$user_id' 
          AND type='income'
          AND MONTH(created_at)=MONTH(CURDATE()) 
          AND YEAR(created_at)=YEAR(CURDATE())";
$result_month = mysqli_query($con, $query);
$row_month = mysqli_fetch_assoc($result_month);
$month_income = $row_month['month_income'] ?? 0;

// ALL INCOME TRANSACTIONS
$query = "SELECT * FROM budget WHERE user_id='$user_id' AND type='income' ORDER BY id DESC";
$income_result = mysqli_query($con, $query);

require "dash_header.php";
?>

<div class="dashboard-wrapper">

     <?php  require "aside.php" ?>

    <main class="main-content income-page">
        <div class="income-wrapper">

            <div class="income-header">
                <div class="transaction-title-box">
                    <div class="transaction-mini-icon">
                        <i class="fas fa-arrow-trend-up"></i>
                    </div>
                    <div>
                        <h3>Income Overview</h3>
                        <p>Track and manage all your income records</p>
                    </div>
                </div>
            </div>

            <div class="income-summary-grid">
                <div class="mini-summary-card income-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-coins"></i></div>
                    <h4>Rs. <?php echo number_format($today_income, 2); ?></h4>
                    <p>Today's Income</p>
                </div>

                <div class="mini-summary-card income-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-calendar-check"></i></div>
                    <h4>Rs. <?php echo number_format($month_income, 2); ?></h4>
                    <p>This Month Income</p>
                </div>

                <div class="mini-summary-card income-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-sack-dollar"></i></div>
                    <h4>Rs. <?php echo number_format($total_income, 2); ?></h4>
                    <p>Total Income</p>
                </div>
            </div>

            <div class="income-table-box">
                <div class="income-topbar">
                    <h4>Income Transactions</h4>
                    <span class="income-count">
                        Total: <?php echo mysqli_num_rows($income_result); ?>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table income-table align-middle text-center mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($income_result) > 0) { ?>
                                <?php while ($row = mysqli_fetch_assoc($income_result)) { ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td>Rs. <?php echo number_format($row['amount'], 2); ?></td>
                                        <td>
                                            <span class="custom-badge income-badge">Income</span>
                                        </td>
                                        <td>
                                            <?php
                                            if (!empty($row['created_at'])) {
                                                echo date("Y-m-d", strtotime($row['created_at']));
                                            } else {
                                                echo "-";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="income.php?delete_id=<?php echo $row['id']; ?>"
                                               onclick="return confirm('Are you sure you want to delete this income record?')"
                                               class="table-delete-btn">
                                               Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="6" class="empty-row">No income records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="back-link">
                    <a href="dashboard.php">Back to Dashboard</a>
                </div>
            </div>

        </div>
    </main>

</div>

<?php require "footer.php"  ?>

</body>
</html>