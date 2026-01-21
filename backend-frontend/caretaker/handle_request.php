<?php
session_start();
include("../connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = intval($_POST["booking_id"]);
    $action = $_POST["action"];

    if ($action === "accept") {
        $status = "Accepted";
    } elseif ($action === "reject") {
        $status = "Rejected";
    } else {
        header("Location: requests.php");
        exit();
    }

    // Update booking status
    $sql = "UPDATE booking SET status=? WHERE booking_id=?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();

    // Redirect back
    header("Location: requests.php");
    exit();
}
?>
