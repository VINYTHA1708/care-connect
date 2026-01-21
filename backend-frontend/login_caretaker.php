<?php
session_start();
include("connection.php");

$error = '<label class="form-label">&nbsp;</label>';

if($_POST){
    $email = $_POST['useremail'] ?? '';
    $password = $_POST['userpassword'] ?? '';

    // Get user from webuser table
    $res = $database->query("SELECT * FROM webuser WHERE email='$email' AND usertype='c'");

    if($res->num_rows == 1){
        $user = $res->fetch_assoc();
        $user_id = $user['id'];
        $hashed_password = $user['password'];

        // Verify password
        if(password_verify($password, $hashed_password)){
            // Check if caretaker is verified
            $check = $database->query("SELECT * FROM caretaker WHERE user_id='$user_id' AND status='Approved'");
            if($check->num_rows == 1){
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'c';
                header('Location: caretaker/index.php');
                exit();
            } else {
                $error = '<label class="form-label" style="color:red;text-align:center;">Account not verified by admin yet</label>';
            }
        } else {
            $error = '<label class="form-label" style="color:red;text-align:center;">Incorrect password</label>';
        }
    } else {
        $error = '<label class="form-label" style="color:red;text-align:center;">No account found with this email</label>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Caretaker Login</title>
<link rel="stylesheet" href="css/animations.css">  
<link rel="stylesheet" href="css/main.css">  
<link rel="stylesheet" href="css/login.css">
</head>
<body>
<center>
<div class="container">
    <table border="0" style="margin:0; padding:0; width:60%;">
        <tr><td><p class="header-text">Caretaker Login</p></td></tr>
        <tr><td><p class="sub-text">Enter your credentials to continue</p></td></tr>
        <form method="POST">
        <tr><td class="label-td"><label>Email:</label></td></tr>
        <tr><td class="label-td"><input type="email" name="useremail" class="input-text" required></td></tr>
        <tr><td class="label-td"><label>Password:</label></td></tr>
        <tr><td class="label-td"><input type="password" name="userpassword" class="input-text" required></td></tr>
        <tr><td><br><?php echo $error; ?></td></tr>
        <tr><td><input type="submit" value="Login" class="login-btn btn-primary btn"></td></tr>
        <tr><td><br><label class="sub-text">Don't have an account? </label><a href="signup_caretaker.php" class="hover-link1 non-style-link">Sign Up</a></td></tr>
        </form>
    </table>
</div>
</center>
</body>
</html>
