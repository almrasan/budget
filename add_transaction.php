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
$message = "";

if (isset($_POST['submit'])) {
    $title  = trim($_POST['title']);
    $amount = trim($_POST['amount']);
    $type   = trim($_POST['type']);

    if (empty($title) || empty($amount) || empty($type)) {
        $message = "All fields are required";
    } else {
        $query = "INSERT INTO budget (user_id, title, amount, type) 
                  VALUES ('$user_id', '$title', '$amount', '$type')";
        $result = mysqli_query($con, $query);

        if ($result) {
            $message = "Transaction added successfully";
        } else {
            $message = "Transaction failed";
        }
    }
}
?>



<?php  require "dash_header.php" ?>

<div class="dashboard-wrapper">

      <?php  require "aside.php" ?>

  <main class="main-content">
    <div class="transaction-wrapper">
        <div class="transaction-header">
            <div class="transaction-title-box">
                <div class="transaction-mini-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <h3>Add New Transaction</h3>
                    <p>Fill in the details to add your income or expense record</p>
                </div>
            </div>
        </div>

        <div class="transaction-form-box">
            <?php if (!empty($message)) : ?>
                <div class="alert <?php echo ($message == 'Transaction added successfully') ? 'alert-success' : 'alert-danger'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="custom-label">Transaction Title</label>
                        <div class="input-wrap">
                            <span class="input-side-icon"><i class="fas fa-pen"></i></span>
                            <input type="text" name="title" class="form-control custom-modern-input" placeholder="Enter transaction title" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="custom-label">Amount</label>
                        <div class="input-wrap">
                            <span class="input-side-icon"><i class="fas fa-money-bill-wave"></i></span>
                            <input type="number" step="0.01" name="amount" class="form-control custom-modern-input" placeholder="Enter amount" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="custom-label">Transaction Type</label>
                        <div class="input-wrap">
                            <span class="input-side-icon"><i class="fas fa-layer-group"></i></span>
                            <select name="type" class="form-select custom-modern-input" required>
                                <option value="">Select type</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" name="submit" class="modern-submit-btn">
                            <i class="fas fa-circle-plus"></i> Save Transaction
                        </button>
                    </div>
                </div>
            </form>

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