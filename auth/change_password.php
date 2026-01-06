<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_class = "";

// Fetch current password hash
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (isset($_POST['change_password'])) {

    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);

    if (!password_verify($old_password, $user['password'])) {
        $message = "❌ Old password incorrect";
        $message_class = "error";

    } elseif (empty($new_password)) {
        $message = "❌ Please enter a new password";
        $message_class = "error";

    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->bind_param("si", $hashed_password, $user_id);
        $update->execute();

        $message = "✅ Password changed successfully";
        $message_class = "success";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="card">
    <h2>Change Password</h2>

    <?php if ($message): ?>
        <p class="<?php echo $message_class; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="password" name="old_password"
               placeholder="Old Password" required>

        <input type="password" name="new_password"
               placeholder="New Password">

        <button type="submit" class="btn btn-primary" name="change_password">
            Change Password
        </button>

        <button type="button" class="btn btn-back"
                onclick="history.back()">
            ← Back
        </button>
    </form>
</div>

</body>
</html>
