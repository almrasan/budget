<?php
require "config.php";
session_start();

$message = "";

if (isset($_POST['login_btn'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "All fields are required";
    } else {

        $query = "SELECT * FROM users WHERE username=?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (!$result) {
            die("Login Query Failed");
        }

        if (mysqli_num_rows($result) > 0) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                header("Location: dashboard.php?msg=Login Successfully");
                exit();
            } else {
                $message = "Password is incorrect";
            }
        } else {
            $message = "Username not found";
        }
    }
}
?>

<?php require "header.php"; ?>

<div class="login-container">
    <div class="profile-section">
        <div class="profile-pic">
            <i class="fas fa-user"></i>
        </div>
        <h4 id="displayUsername">Welcome User</h4>
        <p id="displayName">Please login to continue</p>
    </div>

    <div class="login-form">

        <?php if (!empty($message)) : ?>
            <div style="color:red; margin-bottom:10px; text-align:center;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" action="" method="post">

            <div class="form-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
<!-- 
                <button type="button" class="password-toggle" id="togglePassword">
                    <i class="far fa-eye"></i>
                </button> -->
            </div>

            <div class="links">
                <a href="forgot_password.php">Forgot Password?</a>
                <a href="register.php" id="registerLink">Create Account</a>
            </div>

            <button type="submit" class="login-btn" name="login_btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="login-script.js"></script>

</body>

</html>