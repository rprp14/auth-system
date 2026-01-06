<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="card">
    <h2>Dashboard</h2>

    <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>

    <a href="../auth/change_password.php" class="btn btn-primary">
        Change Password
    </a>

    <a href="../auth/logout.php" class="btn btn-danger">
        Logout
    </a>

    <button type="button" class="btn btn-back" onclick="history.back()">
        ← Back
    </button>
</div>

</body>
</html>
