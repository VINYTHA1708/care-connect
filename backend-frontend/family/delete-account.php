<?php
session_start();
include("../connection.php");

if (!isset($_SESSION["user"])) {
    header("location: ../login_family.php");
    exit;
}

// get logged-in user's email
$email = $_SESSION["user"];

// Step 1: Fetch family.id and user_id using the email
$sql = "SELECT id, user_id FROM family WHERE email=? LIMIT 1";
$stmt = $database->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $fid = $row['id'];       // family.id
    $uid = $row['user_id'];  // webuser.id

    // Step 2: Delete from family table
    $del_family = $database->prepare("DELETE FROM family WHERE id=?");
    $del_family->bind_param("i", $fid);
    $del_family->execute();

    // Step 3: Delete from webuser table
    $del_webuser = $database->prepare("DELETE FROM webuser WHERE id=?");
    $del_webuser->bind_param("i", $uid);
    $del_webuser->execute();

    // Step 4: Logout and redirect
    session_destroy();
    header("Location: ../login_family.php?msg=Account deleted successfully");
    exit;
} else {
    echo "⚠️ No account found for this user.";
}
?>
