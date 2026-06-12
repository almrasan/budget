<?php
require "config.php";
session_start();

$message = "";

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if (isset($_POST['verify_otp'])) {
    $otp = trim($_POST['otp']);
    $current_time = date("Y-m-d H:i:s");

    if (empty($otp)) {
        $message = "OTP is required";
    } else {
        $query = "SELECT * FROM users WHERE email=? AND reset_otp=? AND otp_expiry >= ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "sss", $email, $otp, $current_time);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['otp_verified'] = true;
            header("Location: reset_password.php");
            exit();
        } else {
            $message = "Invalid or expired OTP";
        }
    }
}
?>

<?php require "header.php"; ?>

<div class="forgot-container">
    <div class="profile-section">
        <div class="profile-pic">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h4>Verify OTP</h4>
        <p>Enter the OTP sent to your email</p>
    </div>

    <div class="forgot-form">
        <?php if (!empty($message)) : ?>
            <p style="color:red;text-align:center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <i class="fas fa-key input-icon"></i>
                <input type="text" class="form-control" name="otp" placeholder="Enter OTP" required>
            </div>

            <button type="submit" name="verify_otp" class="forgot-btn">
                <i class="fas fa-check-circle"></i> Verify OTP
            </button>

            <div class="login-link">
                <a href="forgot_password.php">Back</a>
            </div>
        </form>
    </div>
</div>

<?php require "footer.php"; ?>