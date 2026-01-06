<?php
include("../config/db.php");

$message = "";
$message_class = "";
$show_login_button = false;

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $message = "❌ Email already registered";
        $message_class = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $full_name, $email, $password);
        $stmt->execute();

        $message = "✅ Registration successful!";
        $message_class = "success";
        $show_login_button = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="card">
    <h2>User Registration</h2>

    <?php if ($message): ?>
        <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if (!$show_login_button): ?>
        <form method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="btn btn-primary" name="register">
                Register
            </button>

            <a href="login.php" class="btn btn-back">← Back to Login</a>
        </form>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login Now</a>
    <?php endif; ?>
</div>

</body>
</html>
