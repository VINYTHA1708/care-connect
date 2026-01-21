<?php
session_start();
include("connection.php");

$error = '<label class="form-label">&nbsp;</label>';

if ($_POST) {
    // Personal Details
    $full_name = $_POST['full_name'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';

    // Professional Details
    $qualifications = $_POST['qualifications'] ?? '';
    $experience_years = $_POST['experience'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $languages = $_POST['languages'] ?? '';
    $availability = $_POST['availability'] ?? '';

    // Services & Pricing
    $services_offered = isset($_POST['services']) ? implode(',', $_POST['services']) : '';
    $expected_rate = $_POST['expected_rate'] ?? '';

    // Account Details
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // File Upload Handling
    $aadhar_file = "";
    $course_file = "";

    $targetDir = __DIR__ . "/uploads/"; // uploads folder inside project root

    // Ensure uploads folder exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Aadhaar Upload
    if (isset($_FILES['aadhar_file']) && $_FILES['aadhar_file']['error'] == 0) {
        $aadhar_filename = time() . "_aadhaar_" . basename($_FILES['aadhar_file']['name']);
        $targetFile = $targetDir . $aadhar_filename;
        if (move_uploaded_file($_FILES['aadhar_file']['tmp_name'], $targetFile)) {
            $aadhar_file = "uploads/" . $aadhar_filename; // relative path stored in DB
        }
    }

    // Course Upload
    if (isset($_FILES['course_file']) && $_FILES['course_file']['error'] == 0) {
        $course_filename = time() . "_course_" . basename($_FILES['course_file']['name']);
        $targetFile = $targetDir . $course_filename;
        if (move_uploaded_file($_FILES['course_file']['tmp_name'], $targetFile)) {
            $course_file = "uploads/" . $course_filename;
        }
    }

    if ($password !== $confirm_password) {
        $error = "<label class='form-label' style='color:red;text-align:center;'>Passwords do not match</label>";
    } else {
        // Check duplicate email
        $check = $database->prepare("SELECT * FROM webuser WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $error = "<label class='form-label' style='color:red;text-align:center;'>Email already registered</label>";
        } else {
            // Insert into webuser
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $database->prepare("INSERT INTO webuser(email,password,usertype) VALUES(?,?,?)");
            $usertype = 'c';
            $stmt->bind_param("sss", $email, $password_hashed, $usertype);

            if ($stmt->execute()) {
                $user_id = $stmt->insert_id;

                // Insert into caretaker
                $status = 'Pending';
                $stmt2 = $database->prepare("INSERT INTO caretaker(
    user_id, full_name, email, username, password, gender, dob, contact, address,
    qualifications, experience_years, specialization, languages, availability,
    services_offered, expected_rate, status, aadhar_file, course_file
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
               $stmt2->bind_param(
    "isssssssssssissdsss",
    $user_id, $full_name, $email, $username, $password_hashed, $gender, $dob, $contact, $address,
    $qualifications, $experience_years, $specialization, $languages, $availability,
    $services_offered, $expected_rate, $status, $aadhar_file, $course_file
);

                $stmt2->execute();

                header("Location: login_caretaker.php");
                exit();
            } else {
                $error = "<label class='form-label' style='color:red;text-align:center;'>Error: " . $database->error . "</label>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Caretaker Registration</title>
<link rel="stylesheet" href="css/animations.css">  
<link rel="stylesheet" href="css/main.css">  
<link rel="stylesheet" href="css/login.css">
<style>
/* Additional CSS for better signup appearance */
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
    width: 60%;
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
        <tr><td><p class="header-text">Caretaker / Nurse Registration</p></td></tr>
        <tr><td><p class="sub-text">Fill in your details to create an account</p></td></tr>
        <form method="POST" enctype="multipart/form-data" autocomplete="off">
            <tr><td class="label-td"><h3>Personal Details</h3></td></tr>
            <tr><td class="label-td"><input type="text" name="full_name" class="input-text" placeholder="Full Name" required></td></tr>
            <tr><td class="label-td">
                Gender:
                <select name="gender" class="input-text" required>
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </td></tr>
            <tr><td class="label-td"><input type="date" name="dob" class="input-text" required></td></tr>
            <tr><td class="label-td"><input type="text" name="contact" class="input-text" placeholder="Contact Number" required></td></tr>
            <tr><td class="label-td"><input type="email" name="email" class="input-text" placeholder="Email ID" required></td></tr>
            <tr><td class="label-td"><input type="text" name="address" class="input-text" placeholder="Address" required></td></tr>

            <tr><td class="label-td"><h3>Professional Details</h3></td></tr>
<tr><td class="label-td"><input type="text" name="qualifications" class="input-text" placeholder="Qualification" required></td></tr>
<tr><td class="label-td"><input type="number" name="experience" class="input-text" placeholder="Years of Experience" required></td></tr>

<tr><td class="label-td">
    <label for="specialization">Specialization:</label>
    <select name="specialization" class="input-text" required>
        <option value="">--Select--</option>
        <option value="Nurse">Nurse</option>
        <option value="Helper">Helper</option>
        <option value="Physiotherapist">Physiotherapist</option>
        <option value="Attendant">Attendant</option>
        <option value="Child Care">Child Care</option>
        <option value="Elderly Support">Elderly Support</option>
    </select>
</td></tr>

<tr><td class="label-td"><input type="text" name="languages" class="input-text" placeholder="Languages Known" required></td></tr>
<tr><td class="label-td">
    Availability:
    <select name="availability" class="input-text" required>
        <option value="">Select</option>
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Hourly">Hourly</option>
        <option value="Night Shift">Night Shift</option>
        <option value="Live-in">Live-in</option>
    </select>
</td></tr>


            <tr><td class="label-td"><h3>Services & Pricing</h3></td></tr>
            <tr><td class="label-td">
                Services Offered:<br><br>
                <input type="checkbox" name="services[]" value="Nursing"> Nursing
                <input type="checkbox" name="services[]" value="Mobility Help"> Mobility Help
                <input type="checkbox" name="services[]" value="Bathing Assistance"> Bathing Assistance
                <input type="checkbox" name="services[]" value="Medicine Management"> Medicine Management
            </td></tr><br>
            <tr><td class="label-td">
                <br>Expected Rate (per hour in Rs): 
                <input type="number" name="expected_rate" class="input-text" placeholder="e.g. 200" min="50" required>
            </td></tr>
            <tr><td class="label-td"><h3>Upload Documents</h3></td></tr>
            <tr><td class="label-td">
                <label for="aadhar_file">Upload Aadhaar:</label>
                <input type="file" name="aadhar_file" accept="image/*,.pdf" class="input-text">
            </td></tr>
            <tr><td class="label-td">
                <label for="course_file">Upload Course Certificate (if any):</label>
                <input type="file" name="course_file" accept="image/*,.pdf" class="input-text">
            </td></tr>

            <tr><td class="label-td"><h3>Account Details</h3></td></tr>
            <tr><td class="label-td"><input type="text" name="username" class="input-text" placeholder="Username" required></td></tr>
            <tr><td class="label-td"><input type="password" name="password" class="input-text" placeholder="Password" required autocomplete="new-password"></td></tr>
            <tr><td class="label-td"><input type="password" name="confirm_password" class="input-text" placeholder="Confirm Password" required></td></tr>

            <tr><td><br><?php echo $error; ?></td></tr>
            <tr><td><input type="submit" value="Register" class="login-btn btn-primary btn"></td></tr>
            <tr><td><br><label class="sub-text">Already have an account? </label><a href="login_caretaker.php" class="hover-link1 non-style-link">Login</a></td></tr>
        </form>
    </table>
</div>
</center>
</body>
</html>
