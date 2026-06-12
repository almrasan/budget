<?php
require "config.php";
session_start();

$message = "";

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['otp_verified'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        $message = "All fields are required";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $query = "UPDATE users SET password=?, reset_otp=NULL, otp_expiry=NULL WHERE email=?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $email);

        if (mysqli_stmt_execute($stmt)) {
            unset($_SESSION['reset_email']);
            unset($_SESSION['otp_verified']);

            header("Location: login.php?msg=Password Reset Successful");
            exit();
        } else {
            $message = "Password reset failed";
        }
    }
}
?>

<?php require "header.php"; ?>

<div class="forgot-container">
    <div class="profile-section">
        <div class="profile-pic">
            <i class="fas fa-lock"></i>
        </div>
        <h4>Reset Password</h4>
        <p>Set your new password</p>
    </div>

    <div class="forgot-form">
        <?php if (!empty($message)) : ?>
            <p style="color:red;text-align:center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" name="new_password" placeholder="New Password" required>
            </div>

            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
            </div>

            <button type="submit" name="reset_password" class="forgot-btn">
                <i class="fas fa-save"></i> Reset Password
            </button>
        </form>
    </div>
</div>

<?php require "footer.php"; ?>