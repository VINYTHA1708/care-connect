<?php
session_start();
include("../connection.php");

if($_POST){
    $id = $_POST["id"];
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $gender = trim($_POST["gender"]);
    $dob = trim($_POST["dob"]);
    $contact = trim($_POST["contact"]);
    $address = trim($_POST["address"]);
    $qualifications = trim($_POST["qualifications"]);
    $experience_years = intval($_POST["experience_years"]);
    $specialization = trim($_POST["specialization"]);
    $languages = trim($_POST["languages"]);
    $availability = trim($_POST["availability"]);
    $services_offered = trim($_POST["services_offered"]);
    $expected_rate = intval($_POST["expected_rate"]);

    // Update caretaker
    $sql = "UPDATE caretaker SET 
                full_name=?, 
                email=?, 
                gender=?, 
                dob=?, 
                contact=?, 
                address=?, 
                qualifications=?, 
                experience_years=?, 
                specialization=?, 
                languages=?, 
                availability=?, 
                services_offered=?, 
                expected_rate=? 
            WHERE user_id=?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param(
        "sssssssisssssi", 
        $full_name, $email, $gender, $dob, $contact, $address, 
        $qualifications, $experience_years, $specialization, 
        $languages, $availability, $services_offered, $expected_rate, $id
    );

    // Update webuser email
    $websql = "UPDATE webuser SET email=? WHERE id=?";
    $webstmt = $database->prepare($websql);
    $webstmt->bind_param("si", $email, $id);

    $success1 = $stmt->execute();
    $success2 = $webstmt->execute();

    if($success1 && $success2){
        header("location: settings.php?msg=Account+updated+successfully");
    } else {
        // For debugging
        echo "Caretaker error: " . $stmt->error . "<br>";
        echo "Webuser error: " . $webstmt->error;
        exit();
    }
}
?>
