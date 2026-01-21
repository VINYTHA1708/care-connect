<?php
session_start();
include("../connection.php");

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'f') {
    header("location: ../login.php");
    exit();
}

$useremail = $_SESSION["user"];

// Fetch family user details
$sqlmain = "SELECT * FROM family WHERE email=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$userfetch = $stmt->get_result()->fetch_assoc();
$userid = $userfetch["user_id"];

// Get form data
$caretaker_id     = $_POST['caretaker_id'];
$from_date        = $_POST['from_date'];
$to_date          = $_POST['to_date'];
$no_of_days       = $_POST['no_of_days'];
$duration_service = $_POST['duration_service'];
$notes            = $_POST['notes'] ?? '';

// Get expected rate from caretaker table
$rate_query = $database->prepare("SELECT expected_rate FROM caretaker WHERE user_id=?");
$rate_query->bind_param("i", $caretaker_id);
$rate_query->execute();
$rate_result = $rate_query->get_result()->fetch_assoc();
$expected_rate = $rate_result['expected_rate'];

// Insert booking
$sql = "INSERT INTO booking 
        (fid, caretaker_id, from_date, to_date, no_of_days, duration_service, notes, expected_rate, status, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW(), NOW())";

$stmt = $database->prepare($sql);
$stmt->bind_param("iississs", $userid, $caretaker_id, $from_date, $to_date, $no_of_days, $duration_service, $notes, $expected_rate);

if ($stmt->execute()) {
    $_SESSION['booking_success'] = "Your booking has been confirmed and is pending approval.";
    header("Location: allcaretakers.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
