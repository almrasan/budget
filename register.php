<?php require "config.php"; ?>

<?php

$message = "";

if (isset($_POST['register_btn'])) {

    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (empty($username) || empty($email) || empty($password) || empty($cpassword)) {
        $message = "All fields are required";
    } 
    elseif ($password != $cpassword) {
        $message = "Password does not match";
    } 
    else {

        $check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
        $check_result = mysqli_query($con, $check_query);

        if (!$check_result) {
            die("Check Query Failed");
        }

        if (mysqli_num_rows($check_result) > 0) {

            $row = mysqli_fetch_assoc($check_result);

            if ($row['username'] == $username) {
                $message = "Username already exists";
            } 
            elseif ($row['email'] == $email) {
                $message = "Email already exists";
            }

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (username, email, password) 
                      VALUES ('$username', '$email', '$hashed_password')";

            $result = mysqli_query($con, $query);

            if (!$result) {
                die("Insert Query Failed");
            } else {
                header("Location:login.php?msg=Register Successfully");
                exit();
            }
        }
    }
}
?>

<?php require "header.php"; ?>

<div class="register-container">
    <div class="profile-section">
        <div class="profile-pic">
            <i class="fas fa-user-plus"></i>
        </div>
        <h4 id="displayUsername">Create Account</h4>
        <p id="displayName">Join our budget management family</p>
    </div>

    <div class="register-form">

        <?php if (!empty($message)) : ?>
            <div style="color:red; margin-bottom:10px; text-align:center;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" action="" method="post">

            <div class="form-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
            </div>

            <div class="form-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" name="password" placeholder="Create password" required>
                 <!-- <button type="button" class="password-toggle" id="togglePassword">
                    <i class="far fa-eye"></i>
                </button> -->
            </div>

            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" name="cpassword" placeholder="Confirm password" required>
                 <!-- <button type="button" class="password-toggle" id="togglePassword">
                    <i class="far fa-eye"></i>
                </button> -->
            </div>

            <button type="submit" class="register-btn" name="register_btn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>

            <div class="login-link">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>

        </form>
    </div>
</div>

   <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="register-script.js"></script>

</body>
</html>