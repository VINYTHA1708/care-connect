<?php
session_start();
include("connection.php");

$error = '<label class="form-label">&nbsp;</label>';

if ($_POST) {
    $email = trim($_POST['useremail'] ?? '');
    $password = trim($_POST['userpassword'] ?? '');

    // Fetch user from webuser table with usertype='f'
    $stmt = $database->prepare("SELECT * FROM webuser WHERE email=? AND usertype='f' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $user_id = $user['id'];
        $hashed_password = $user['password'];

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Fetch linked family row
            $family_stmt = $database->prepare("SELECT * FROM family WHERE user_id=? LIMIT 1");
            $family_stmt->bind_param("i", $user_id);
            $family_stmt->execute();
            $family_res = $family_stmt->get_result();

            if ($family_res->num_rows === 1) {
                $family = $family_res->fetch_assoc();

                // ✅ Login successful
                $_SESSION['family_id'] = $family['id'];
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'f';
                header("Location: family/index.php");
                exit();
            } else {
                $error = '<label class="form-label" style="color:red;text-align:center;">This account no longer exists</label>';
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
<title>User Login</title>
<link rel="stylesheet" href="css/animations.css">  
<link rel="stylesheet" href="css/main.css">  
<link rel="stylesheet" href="css/login.css">
</head>
<body>
<center>
<div class="container">
    <table border="0" style="margin:0; padding:0; width:60%;">
        <tr><td><p class="header-text">User Login</p></td></tr>
        <tr><td><p class="sub-text">Enter your credentials to continue</p></td></tr>
        <form method="POST">
            <tr><td class="label-td"><label>Email:</label></td></tr>
            <tr><td class="label-td"><input type="email" name="useremail" class="input-text" required></td></tr>
            <tr><td class="label-td"><label>Password:</label></td></tr>
            <tr><td class="label-td"><input type="password" name="userpassword" class="input-text" required></td></tr>
            <tr><td><br><?php echo $error; ?></td></tr>
            <tr><td><input type="submit" value="Login" class="login-btn btn-primary btn"></td></tr>
            <tr><td><br><label class="sub-text">Don't have an account? </label><a href="signup_family.php" class="hover-link1 non-style-link">Sign Up</a></td></tr>
        </form>
    </table>
</div>
</center>
</body>
</html>
