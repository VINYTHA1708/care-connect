<?php
session_start();
include("../connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fid = $_POST['fid'];
    $fname = $_POST['fname'];
    $femail = $_POST['femail'];
    $fcontact = $_POST['fcontact'];
    $faddress = $_POST['faddress'];
    $fdob = $_POST['fdob'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // If password fields are filled
    if (!empty($password) && $password === $cpassword) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE family SET fname=?, femail=?, fcontact=?, faddress=?, fdob=?, fpassword=? WHERE fid=?";
        $stmt = $database->prepare($sql);
        $stmt->bind_param("ssssssi", $fname, $femail, $fcontact, $faddress, $fdob, $hashed, $fid);
    } else {
        // No password update
        $sql = "UPDATE family SET fname=?, femail=?, fcontact=?, faddress=?, fdob=? WHERE fid=?";
        $stmt = $database->prepare($sql);
        $stmt->bind_param("sssssi", $fname, $femail, $fcontact, $faddress, $fdob, $fid);
    }

    if ($stmt->execute()) {
        header("Location: settings.php?msg=Account updated successfully");
        exit;
    } else {
        echo "Error updating account.";
    }
}
