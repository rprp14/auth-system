<?php
include("../config/db.php");

$message = "";
$message_class = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare(
        "SELECT id, password FROM users WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: ../user/dashboard.php");
            exit;
        } else {
            $message = "❌ Invalid password";
            $message_class = "error";
        }
    } else {
        $message = "❌ User not found";
        $message_class = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="card">
    <h2>User Login</h2>

    <?php if ($message): ?>
        <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="btn btn-primary" name="login">
            Login
        </button>
    </form>

    <a href="register.php" class="btn btn-back">New User? Register</a>
</div>

</body>
</html>
