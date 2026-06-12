<?php
require "config.php";
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "vendor/autoload.php";

$message = "";

if (isset($_POST['send_otp'])) {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $message = "Email is required";
    } else {
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        $query = "SELECT * FROM users WHERE email=?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            $update = "UPDATE users SET reset_otp=?, otp_expiry=? WHERE email=?";
            $stmt2 = mysqli_prepare($con, $update);
            mysqli_stmt_bind_param($stmt2, "sss", $otp, $expiry, $email);
            mysqli_stmt_execute($stmt2);

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'ibnuahamedfi46@gmail.com'; // your gmail
                $mail->Password   = 'gfaa vlcf yfjg buzt'; // gmail app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('yourgmail@gmail.com', 'Budget Manager');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Your Password Reset OTP';
                $mail->Body    = "
                    <h3>Password Reset OTP</h3>
                    <p>Your OTP is: <b>$otp</b></p>
                    <p>This OTP will expire in 5 minutes.</p>
                ";

                $mail->send();

                $_SESSION['reset_email'] = $email;
                $message = "OTP sent successfully to your email";
                header("Refresh:1; url=verify_otp.php");
                exit();

            } catch (Exception $e) {
               echo "$e";  //  $message = "OTP email sending failed";
            }

        } else {
            $message = "Email not found";
        }
    }
}
?>

<?php require "header.php"; ?>

<div class="forgot-container">
    <div class="profile-section">
        <div class="profile-pic">
            <i class="fas fa-key"></i>
        </div>
        <h4>Forgot Password</h4>
        <p>Enter your email to receive OTP</p>
    </div>

    <div class="forgot-form">
        <?php if (!empty($message)) : ?>
            <p style="color:red;text-align:center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>

            <button type="submit" name="send_otp" class="forgot-btn">
                <i class="fas fa-paper-plane"></i> Send OTP
            </button>

            <div class="login-link">
                <a href="login.php">Back to Login</a>
            </div>
        </form>
    </div>
</div>

<?php require "footer.php"; ?>