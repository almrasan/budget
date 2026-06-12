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
    $query = "DELETE FROM budget WHERE id='$id' AND user_id='$user_id' AND type='expense'";
    mysqli_query($con, $query);
    header("Location: expense.php");
    exit();
}

// TOTAL EXPENSE
$query = "SELECT SUM(amount) AS total_expense FROM budget WHERE user_id='$user_id' AND type='expense'";
$result_total = mysqli_query($con, $query);
$row_total = mysqli_fetch_assoc($result_total);
$total_expense = $row_total['total_expense'] ?? 0;

// TODAY EXPENSE
$query = "SELECT SUM(amount) AS today_expense
          FROM budget
          WHERE user_id='$user_id'
          AND type='expense'
          AND DATE(created_at)=CURDATE()";
$result_today = mysqli_query($con, $query);
$row_today = mysqli_fetch_assoc($result_today);
$today_expense = $row_today['today_expense'] ?? 0;

// MONTH EXPENSE
$query = "SELECT SUM(amount) AS month_expense
          FROM budget
          WHERE user_id='$user_id'
          AND type='expense'
          AND MONTH(created_at)=MONTH(CURDATE())
          AND YEAR(created_at)=YEAR(CURDATE())";
$result_month = mysqli_query($con, $query);
$row_month = mysqli_fetch_assoc($result_month);
$month_expense = $row_month['month_expense'] ?? 0;

// ALL EXPENSE TRANSACTIONS
$query = "SELECT * FROM budget WHERE user_id='$user_id' AND type='expense' ORDER BY id DESC";
$expense_result = mysqli_query($con, $query);

require "dash_header.php";
?>

<div class="dashboard-wrapper">

    <?php  require "aside.php" ?>

    <main class="main-content expense-page">
        <div class="expense-wrapper">

            <div class="expense-header">
                <div class="transaction-title-box">
                    <div class="transaction-mini-icon">
                        <i class="fas fa-arrow-trend-down"></i>
                    </div>
                    <div>
                        <h3>Expense Overview</h3>
                        <p>Track and manage all your expense records</p>
                    </div>
                </div>
            </div>

            <div class="expense-summary-grid">
                <div class="mini-summary-card expense-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h4>Rs. <?php echo number_format($today_expense, 2); ?></h4>
                    <p>Today's Expense</p>
                </div>

                <div class="mini-summary-card expense-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-calendar-check"></i></div>
                    <h4>Rs. <?php echo number_format($month_expense, 2); ?></h4>
                    <p>This Month Expense</p>
                </div>

                <div class="mini-summary-card expense-gradient">
                    <div class="mini-summary-icon"><i class="fas fa-credit-card"></i></div>
                    <h4>Rs. <?php echo number_format($total_expense, 2); ?></h4>
                    <p>Total Expense</p>
                </div>
            </div>

            <div class="expense-table-box">
                <div class="expense-topbar">
                    <h4>Expense Transactions</h4>
                    <span class="expense-count">
                        Total: <?php echo mysqli_num_rows($expense_result); ?>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table expense-table align-middle text-center mb-0">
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
                            <?php if (mysqli_num_rows($expense_result) > 0) { ?>
                                <?php while ($row = mysqli_fetch_assoc($expense_result)) { ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td>Rs. <?php echo number_format($row['amount'], 2); ?></td>
                                        <td>
                                            <span class="custom-badge expense-badge">Expense</span>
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
                                            <a href="expense.php?delete_id=<?php echo $row['id']; ?>"
                                               onclick="return confirm('Are you sure you want to delete this expense record?')"
                                               class="table-delete-btn">
                                               Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="6" class="empty-row">No expense records found</td>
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