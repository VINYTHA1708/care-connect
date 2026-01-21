<?php
session_start();
include("../connection.php");

if (!isset($_SESSION["user"])) {
    header("location: ../login_caretaker.php");
    exit;
}

$email = $_SESSION["user"];

$sql = "SELECT id, user_id FROM caretaker WHERE email=? LIMIT 1";
$stmt = $database->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $cid = $row['id'];
    $uid = $row['user_id'];

    $del1 = $database->prepare("DELETE FROM caretaker WHERE id=?");
    $del1->bind_param("i", $cid);
    $del1->execute();

    $del2 = $database->prepare("DELETE FROM webuser WHERE id=?");
    $del2->bind_param("i", $uid);
    $del2->execute();

    session_destroy();
    header("Location: ../login_caretaker.php?msg=Account+deleted+successfully");
    exit;
} else {
    echo "⚠️ No caretaker account found.";
}
?>
