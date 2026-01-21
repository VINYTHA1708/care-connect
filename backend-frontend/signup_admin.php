<?php
session_start();
include("connection.php");

$error = '<label class="form-label">&nbsp;</label>';

if($_POST){

    // Personal / Employee Details
    $full_name = $_POST['full_name'] ?? '';
    $employee_id = $_POST['employee_id'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $email = $_POST['email'] ?? '';

    // Account Details
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if($password !== $confirm_password){
        $error = "<label class='form-label' style='color:red;text-align:center;'>Passwords do not match</label>";
    } else {
        // Check for duplicate email
        $check = $database->prepare("SELECT * FROM webuser WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check_result = $check->get_result();

        if($check_result->num_rows > 0){
            $error = "<label class='form-label' style='color:red;text-align:center;'>Email already registered</label>";
        } else {
            // Insert into webuser
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $database->prepare("INSERT INTO webuser(email,password,usertype) VALUES(?,?,?)");
            $usertype = 'a'; // admin
            $stmt->bind_param("sss",$email,$password_hashed,$usertype);

            if($stmt->execute()){
                $user_id = $stmt->insert_id;

                // Insert into admin
                $status = 'Active';
                $stmt2 = $database->prepare("INSERT INTO admin(user_id,full_name,employee_id,contact,email,username,password,status) VALUES(?,?,?,?,?,?,?,?)");
                $stmt2->bind_param("isssssss",$user_id,$full_name,$employee_id,$contact,$email,$username,$password_hashed,$status);
                $stmt2->execute();

                // Redirect to admin login
                header("Location: login_admin.php");
                exit();
            } else {
                $error = "<label class='form-label' style='color:red;text-align:center;'>Error: ".$database->error."</label>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Registration</title>
<link rel="stylesheet" href="css/animations.css">  
<link rel="stylesheet" href="css/main.css">  
<link rel="stylesheet" href="css/login.css">
<style>
/* Matching CSS from caretaker signup */
body {
    background-color: #f7f9fc;
    font-family: Arial, sans-serif;
}
.container {
    background-color: #ffffff;
    padding: 30px 40px;
    margin-top: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 50%;
}
.header-text {
    font-size: 36px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
}
.sub-text {
    font-size: 16px;
    color: #555;
    margin-bottom: 20px;
}
.input-text {
    width: 95%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    font-size: 14px;
}
.login-btn {
    width: 50%;
    padding: 12px;
    font-size: 16px;
    border-radius: 8px;
    border: none;
    background-color: #007bff;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s;
}
.login-btn:hover {
    background-color: #0056b3;
}
.label-td {
    text-align: left;
    margin-bottom: 10px;
}
h3 {
    color: #444;
    margin-bottom: 10px;
}
.hover-link1 {
    color: #007bff;
    text-decoration: none;
}
.hover-link1:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<center>
<div class="container">
    <table border="0" style="margin:0; padding:0; width:100%;">
        <tr><td><p class="header-text">Admin Registration</p></td></tr>
        <tr><td><p class="sub-text">Fill in your details to create an admin account</p></td></tr>
        <form method="POST" autocomplete="off">
            <tr><td class="label-td"><h3>Personal / Employee Details</h3></td></tr>
            <tr><td class="label-td"><input type="text" name="full_name" class="input-text" placeholder="Full Name" required value=""></td></tr>
            <tr><td class="label-td"><input type="text" name="employee_id" class="input-text" placeholder="Employee ID" required value=""></td></tr>
            <tr><td class="label-td"><input type="text" name="contact" class="input-text" placeholder="Contact Number" required value=""></td></tr>
            <tr><td class="label-td"><input type="email" name="email" class="input-text" placeholder="Email ID" required value=""></td></tr>

            <tr><td class="label-td"><h3>Account Details</h3></td></tr>
            <tr><td class="label-td"><input type="text" name="username" class="input-text" placeholder="Username" required value=""></td></tr>
            <tr><td class="label-td"><input type="password" name="password" class="input-text" placeholder="Password" required autocomplete="new-password"></td></tr>
            <tr><td class="label-td"><input type="password" name="confirm_password" class="input-text" placeholder="Confirm Password" required value=""></td></tr>

            <tr><td><br><?php echo $error; ?></td></tr>
            <tr><td><input type="submit" value="Register" class="login-btn btn-primary btn"></td></tr>
            <tr><td><br><label class="sub-text">Already have an account? </label><a href="login_admin.php" class="hover-link1 non-style-link">Login</a></td></tr>
        </form>
    </table>
</div>
</center>
</body>
</html>
