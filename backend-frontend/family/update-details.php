<?php
session_start();
include("../connection.php");

if($_POST){
    $id = $_POST["id"];
    $full_name = trim($_POST["full_name"]);
    $relation = trim($_POST["relation"]);
    $contact = trim($_POST["contact"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $patient_name = trim($_POST["patient_name"]);
    $patient_age = trim($_POST["patient_age"]);
    $patient_gender = trim($_POST["patient_gender"]);
    $health_condition = trim($_POST["health_condition"]);
    $assistance_required = trim($_POST["assistance_required"]);
    $preferred_caretaker = trim($_POST["preferred_caretaker"]);
    $duration_service = trim($_POST["duration_service"]);
    $budget_range = trim($_POST["budget_range"]);
    $username = trim($_POST["username"]);
    $status = trim($_POST["status"]);
    $password = trim($_POST["password"]);

    // If password entered, hash it
    if(!empty($password)){
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Update family table
    $sql = "UPDATE family SET full_name=?, relation=?, contact=?, email=?, address=?, patient_name=?, patient_age=?, patient_gender=?, health_condition=?, assistance_required=?, preferred_caretaker=?, duration_service=?, budget_range=?, username=?, password=?, status=? WHERE user_id=?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("ssssssisssssssssi", $full_name, $relation, $contact, $email, $address, $patient_name, $patient_age, $patient_gender, $health_condition, $assistance_required, $preferred_caretaker, $duration_service, $budget_range, $username, $hashed_password, $status, $id);

    // Update webuser table (email + password)
    $websql = "UPDATE webuser SET email=?, password=? WHERE id=?";
    $webstmt = $database->prepare($websql);
    $webstmt->bind_param("ssi", $email, $hashed_password, $id);
    $webstmt->execute();

} else {
    // Update family table without password
    $sql = "UPDATE family SET full_name=?, relation=?, contact=?, email=?, address=?, patient_name=?, patient_age=?, patient_gender=?, health_condition=?, assistance_required=?, preferred_caretaker=?, duration_service=?, budget_range=?, username=?, status=? WHERE user_id=?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("ssssssissssssssi", $full_name, $relation, $contact, $email, $address, $patient_name, $patient_age, $patient_gender, $health_condition, $assistance_required, $preferred_caretaker, $duration_service, $budget_range, $username, $status, $id);

    // Update webuser table (only email)
    $websql = "UPDATE webuser SET email=? WHERE id=?";
    $webstmt = $database->prepare($websql);
    $webstmt->bind_param("si", $email, $id);
    $webstmt->execute();
}


    if($stmt->execute()){
        header("location: settings.php?msg=".urlencode("Account details updated successfully"));
    } else {
        header("location: settings.php?msg=".urlencode("Error updating account details"));
    }
}
?>
