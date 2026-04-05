<?php
session_start();
include 'db.php';

$msg = "";
$saved = "";

if (isset($_COOKIE['email'])) {
    $saved = $_COOKIE['email'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = $conn->prepare("SELECT * FROM sellers WHERE email=?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $res = $sql->get_result();

    if ($res->num_rows == 1) {
        $data = $res->fetch_assoc();

        if ($pass == $data['password']) {

            $_SESSION['id'] = $data['id'];
            $_SESSION['name'] = $data['full_name'];

            if (isset($_POST['remember'])) {
                setcookie("email", $email, time()+86400*30, "/");
            }

            header("Location: dashboard.php");
        } else {
            $msg = "Wrong password";
        }
    } else {
        $msg = "No user";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<?php echo $msg; ?>

<form method="POST">
<input type="email" name="email" value="<?php echo $saved; ?>" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<input type="checkbox" name="remember"> Remember Me
<button type="submit">Login</button>
</form>

<p><a href="signup.php">Sign Up</a></p>
</div>

</body>
</html>