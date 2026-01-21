<?php
session_start();
include("../connection.php");

if ($_POST) {
    $id = $_POST["id"]; // caretaker.user_id
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $cpassword = trim($_POST["cpassword"]);

    // Validate password only if entered
    if (!empty($password) && $password !== $cpassword) {
        header("location: settings.php?msg=Passwords+do+not+match");
        exit();
    }

    // Update caretaker table
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql1 = "UPDATE caretaker SET username=?, password=? WHERE user_id=?";
        $stmt1 = $database->prepare($sql1);
        $stmt1->bind_param("ssi", $username, $hashed, $id);

        // Update webuser table: only password
        $sql2 = "UPDATE webuser SET password=? WHERE id=?";
        $stmt2 = $database->prepare($sql2);
        $stmt2->bind_param("si", $hashed, $id);
    } else {
        $sql1 = "UPDATE caretaker SET username=? WHERE user_id=?";
        $stmt1 = $database->prepare($sql1);
        $stmt1->bind_param("si", $username, $id);

        // No password change in webuser
        $stmt2 = null;
    }

    // Execute
    $success1 = $stmt1->execute();
    $success2 = $stmt2 ? $stmt2->execute() : true;

    if ($success1 && $success2) {
        header("location: settings.php?msg=Username" . (!empty($password) ? " and password" : "") . "+updated+successfully");
    } else {
        header("location: settings.php?msg=Error+updating+credentials");
    }
}
?>
