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
    $query = "DELETE FROM budget WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($con, $query);
    header("Location: history.php");
    exit();
}

// ALL TRANSACTIONS
$query = "SELECT * FROM budget WHERE user_id='$user_id' ORDER BY id DESC";
$transactions = mysqli_query($con, $query);

require "dash_header.php";
?>

<div class="dashboard-wrapper">

      <?php  require "aside.php" ?>

    <main class="main-content history-page">
        <div class="history-wrapper">
            <div class="history-header">
                <div class="transaction-title-box">
                    <div class="transaction-mini-icon">
                        <i class="fas fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h3>Transaction History</h3>
                        <p>View all your income and expense records in one place</p>
                    </div>
                </div>
            </div>

            <div class="history-table-box">
                <div class="history-topbar">
                    <h4>All Transactions</h4>
                    <span class="history-count">
                        Total: <?php echo mysqli_num_rows($transactions); ?>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table history-table align-middle text-center mb-0">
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
                            <?php if (mysqli_num_rows($transactions) > 0) { ?>
                                <?php while ($row = mysqli_fetch_assoc($transactions)) { ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td>Rs. <?php echo number_format($row['amount'], 2); ?></td>
                                        <td>
                                            <?php if ($row['type'] === 'income') { ?>
                                                <span class="custom-badge income-badge">Income</span>
                                            <?php } else { ?>
                                                <span class="custom-badge expense-badge">Expense</span>
                                            <?php } ?>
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
                                            <a href="history.php?delete_id=<?php echo $row['id']; ?>"
                                               onclick="return confirm('Are you sure you want to delete this transaction?')"
                                               class="table-delete-btn">
                                               Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="6" class="empty-row">No transactions found</td>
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