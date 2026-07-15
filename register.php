<?php
session_start();
include 'includes/config.php';

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($email) || empty($password)){
        $error = "Please fill all fields!";
    }

    elseif(!preg_match("/^[a-zA-Z ]+$/", $username)){
        $error = "Username should contain only letters!";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    }

    elseif(strlen($password) < 4){
        $error = "Password must be at least 4 characters!";
    }

    else {

        $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check_result = $check->get_result();

        if($check_result->num_rows > 0){
            $error = "Username or Email already exists!";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if($stmt->execute()){
                $success = "Registration successful! Please login.";
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="auth-container">
    <div class="auth-form">

        <h2>Register</h2>

        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">

            <input 
                type="text" 
                name="username" 
                placeholder="Username"
                pattern="[A-Za-z ]+"
                title="Only letters allowed"
                required
            >

            <input 
                type="email" 
                name="email" 
                placeholder="Email"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password"
                minlength="4"
                required
            >

            <button type="submit" class="btn">Register</button>
        </form>

        <p>Already have account? <a href="login.php">Login</a></p>

    </div>
</div>

</body>
</html>