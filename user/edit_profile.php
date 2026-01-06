<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];

/* UPDATE PROFILE */
if (isset($_POST['update'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    $update = $conn->prepare(
        "UPDATE users SET full_name = ?, email = ? WHERE id = ?"
    );
    $update->bind_param("ssi", $full_name, $email, $id);
    $update->execute();

    $success = "✅ Profile Updated Successfully";
}

/* FETCH UPDATED DATA */
$stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User not found");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="card">
    <h2>Edit Profile</h2>

    <?php if (!empty($success)): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="full_name"
               value="<?php echo htmlspecialchars($user['full_name']); ?>"
               required>

        <input type="email" name="email"
               value="<?php echo htmlspecialchars($user['email']); ?>"
               required>

        <!-- ✅ FIX 1: name="update" added -->
        <button type="submit" class="btn btn-primary" name="update">
            Update
        </button>

        <!-- ✅ FIX 2: Direct link instead of history.back() -->
        <a href="dashboard.php" class="btn btn-back">
            ← Back
        </a>
    </form>
</div>

</body>
</html>
