<?php
session_start();
require "config.php";
require "vendor/autoload.php";

use Dompdf\Dompdf;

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

// TOTAL INCOME
$query = "SELECT SUM(amount) AS total_income 
          FROM budget 
          WHERE user_id='$user_id' AND type='income'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$total_income = $row['total_income'] ?? 0;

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

// TOTAL EXPENSE
$query = "SELECT SUM(amount) AS total_expense 
          FROM budget 
          WHERE user_id='$user_id' AND type='expense'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$total_expense = $row['total_expense'] ?? 0;

// NET BALANCE
$net_balance = $total_income - $total_expense;

// RECENT TRANSACTIONS
$query = "SELECT title, amount, type, created_at 
          FROM budget 
          WHERE user_id='$user_id' 
          ORDER BY id DESC 
          LIMIT 10";
$recent_result = mysqli_query($con, $query);

$transaction_rows = "";
if (mysqli_num_rows($recent_result) > 0) {
    while ($tx = mysqli_fetch_assoc($recent_result)) {
        $transaction_rows .= "
            <tr>
                <td>" . htmlspecialchars($tx['title']) . "</td>
                <td>Rs. " . number_format($tx['amount'], 2) . "</td>
                <td>" . ucfirst($tx['type']) . "</td>
                <td>" . date("Y-m-d", strtotime($tx['created_at'])) . "</td>
            </tr>
        ";
    }
} else {
    $transaction_rows = "
        <tr>
            <td colspan='4'>No transactions found</td>
        </tr>
    ";
}

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Budget Summary Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 14px;
        }
        h1, h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .sub {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }
        .section-title {
            background: #667eea;
            color: white;
            padding: 10px;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table, th, td {
            border: 1px solid #dcdcdc;
        }
        th {
            background: #f3f5ff;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .summary-box {
            margin-top: 15px;
        }
        .footer-note {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            text-align: right;
        }
    </style>
</head>
<body>

    <h1>Budget Buddy</h1>
    <div class="sub">Full Income & Expense Summary Report</div>

    <div class="section-title">User Details</div>
    <table>
        <tr>
            <th>User</th>
            <th>Generated Date</th>
        </tr>
        <tr>
            <td>' . htmlspecialchars($username) . '</td>
            <td>' . date("Y-m-d H:i:s") . '</td>
        </tr>
    </table>

    <div class="section-title">Income Summary</div>
    <table>
        <tr>
            <th>Today Income</th>
            <th>Yesterday Income</th>
            <th>This Month Income</th>
            <th>This Year Income</th>
            <th>Total Income</th>
        </tr>
        <tr>
            <td>Rs. ' . number_format($today_income, 2) . '</td>
            <td>Rs. ' . number_format($yesterday_income, 2) . '</td>
            <td>Rs. ' . number_format($month_income, 2) . '</td>
            <td>Rs. ' . number_format($year_income, 2) . '</td>
            <td>Rs. ' . number_format($total_income, 2) . '</td>
        </tr>
    </table>

    <div class="section-title">Expense Summary</div>
    <table>
        <tr>
            <th>Today Expense</th>
            <th>Yesterday Expense</th>
            <th>This Month Expense</th>
            <th>This Year Expense</th>
            <th>Total Expense</th>
        </tr>
        <tr>
            <td>Rs. ' . number_format($today_expense, 2) . '</td>
            <td>Rs. ' . number_format($yesterday_expense, 2) . '</td>
            <td>Rs. ' . number_format($month_expense, 2) . '</td>
            <td>Rs. ' . number_format($year_expense, 2) . '</td>
            <td>Rs. ' . number_format($total_expense, 2) . '</td>
        </tr>
    </table>

    <div class="section-title">Final Summary</div>
    <table>
        <tr>
            <th>Total Income</th>
            <th>Total Expense</th>
            <th>Net Balance</th>
        </tr>
        <tr>
            <td>Rs. ' . number_format($total_income, 2) . '</td>
            <td>Rs. ' . number_format($total_expense, 2) . '</td>
            <td>Rs. ' . number_format($net_balance, 2) . '</td>
        </tr>
    </table>

    <div class="section-title">Recent Transactions</div>
    <table>
        <tr>
            <th>Title</th>
            <th>Amount</th>
            <th>Type</th>
            <th>Date</th>
        </tr>
        ' . $transaction_rows . '
    </table>

    <div class="footer-note">
        Report generated from Budget Buddy
    </div>

</body>
</html>
';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("budget_full_summary_report.pdf", ["Attachment" => true]);
exit;
?>