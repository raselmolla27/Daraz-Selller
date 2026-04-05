<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
<h2>Welcome <?php echo $_SESSION['name']; ?></h2>
<a href="logout.php">Logout</a>
</div>

</body>
</html>