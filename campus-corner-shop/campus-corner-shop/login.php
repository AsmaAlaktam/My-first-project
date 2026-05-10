<?php
include "includes/header.php";

$message = "";

if (isset($_GET['joined'])) {
    $message = "Account created. You can login now.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_address = mysqli_real_escape_string($conn, $_POST['email_address']);
    $pass_word = $_POST['pass_word'];

    $result = $conn->query("SELECT * FROM market_members WHERE email_address='$email_address'");

    if ($result->num_rows == 1) {
        $member = $result->fetch_assoc();

        if (password_verify($pass_word, $member['pass_word'])) {
            $_SESSION['member_id'] = $member['member_id'];
            $_SESSION['full_name'] = $member['full_name'];
            header("Location: shop.php");
            exit();
        } else {
            $message = "Wrong password.";
        }
    } else {
        $message = "No account found with this email.";
    }
}
?>

<script src="js/accountCheck.js"></script>

<div class="form-card">
    <h2>Login</h2>

    <?php if ($message != "") { ?>
        <div class="notice"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return checkLoginForm()">
        <label>Email address</label>
        <input type="text" name="email_address" id="email_address">

        <label>Password</label>
        <input type="password" name="pass_word" id="pass_word">

        <button type="submit">Login</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
