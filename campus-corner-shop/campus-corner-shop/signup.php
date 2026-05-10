<?php
include "includes/header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email_address = mysqli_real_escape_string($conn, $_POST['email_address']);
    $pass_word = password_hash($_POST['pass_word'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM market_members WHERE email_address='$email_address'");

    if ($check->num_rows > 0) {
        $message = "This email is already registered.";
    } else {
        $conn->query("
            INSERT INTO market_members(full_name, email_address, pass_word)
            VALUES('$full_name', '$email_address', '$pass_word')
        ");

        header("Location: login.php?joined=yes");
        exit();
    }
}
?>

<script src="js/accountCheck.js"></script>

<div class="form-card">
    <h2>Create account</h2>

    <?php if ($message != "") { ?>
        <div class="notice"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return checkRegisterForm()">
        <label>Student name</label>
        <input type="text" name="full_name" id="full_name">

        <label>Email address</label>
        <input type="text" name="email_address" id="email_address">

        <label>Password</label>
        <input type="password" name="pass_word" id="pass_word">

        <button type="submit">Register</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
