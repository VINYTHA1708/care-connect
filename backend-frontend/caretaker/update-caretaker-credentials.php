<?php
session_start();
include("../connection.php");

if ($_POST) {
    $id = $_POST["id"]; // caretaker.user_id
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $cpassword = trim($_POST["cpassword"]);

    // Validation
    if ($password !== $cpassword) {
        header("location: settings.php?msg=Passwords+do+not+match");
        exit();
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // 1. Update caretaker table
    $sql1 = "UPDATE caretaker SET username=?, password=? WHERE user_id=?";
    $stmt1 = $database->prepare($sql1);
    $stmt1->bind_param("ssi", $username, $hashed, $id);

    // 2. Update webuser table
    // Assuming webuser.id = caretaker.user_id
    $sql2 = "UPDATE webuser SET email=?, password=? WHERE id=?";
    $stmt2 = $database->prepare($sql2);
    $stmt2->bind_param("ssi", $username, $hashed, $id);

    if ($stmt1->execute() && $stmt2->execute()) {
        header("location: settings.php?msg=Username+and+password+updated+successfully+in+both+tables");
    } else {
        header("location: settings.php?msg=Error+updating+credentials+in+one+or+both+tables");
    }
}
?>
