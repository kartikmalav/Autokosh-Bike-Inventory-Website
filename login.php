<?php
session_start();
include 'includes/config.php';

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Please fill all fields!";
    }

    elseif(!filter_var($username, FILTER_VALIDATE_EMAIL) && !preg_match("/^[a-zA-Z ]+$/", $username)){
        $error = "Enter valid Username or Email!";
    }

    else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result && $result->num_rows > 0){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password']) || $password == $user['password']){

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if($user['role'] === 'admin'){
                    header("Location: admin_orders.php");
                } else {
                    header("Location: index.php");
                }
                exit();

            } else {
                $error = "Wrong password!";
            }

        } else {
            $error = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container">
    <div class="auth-form">

        <h2>Login</h2>

        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <input 
                type="text" 
                name="username" 
                placeholder="Username or Email"
                pattern="^[a-zA-Z ]+$|^[^\s@]+@[^\s@]+\.[^\s@]+$"
                title="Enter valid name or email"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password" 
                minlength="4"
                required
            >

            <button type="submit" class="btn">Login</button>
        </form>

        <p>Don't have account? <a href="register.php">Register</a></p>
        <p><a href="index.php">Back to Home</a></p>

    </div>
</div>

</body>
</html>