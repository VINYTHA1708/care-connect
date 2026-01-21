<?php
session_start();

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION["user"];

// Fetch admin details
$sqlmain = "SELECT * FROM admin WHERE email=? LIMIT 1";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch = $result->fetch_assoc();

$userid   = $userfetch["id"];
$username = $userfetch["username"];

// Delete caretaker if remove button clicked
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Fetch caretaker's user_id first
    $stmt_email = $database->prepare("SELECT user_id FROM caretaker WHERE id=? LIMIT 1");
    $stmt_email->bind_param("i", $delete_id);
    $stmt_email->execute();
    $result_email = $stmt_email->get_result();
    if ($result_email->num_rows > 0) {
        $caretaker_data = $result_email->fetch_assoc();
        $user_id = $caretaker_data['user_id'];

        // Delete from caretakers
        $stmt_del_caretaker = $database->prepare("DELETE FROM caretaker WHERE id=?");
        $stmt_del_caretaker->bind_param("i", $delete_id);
        $stmt_del_caretaker->execute();

        // Delete from webuser
        $stmt_del_webuser = $database->prepare("DELETE FROM webuser WHERE id=?");
        $stmt_del_webuser->bind_param("i", $user_id);
        $stmt_del_webuser->execute();
    }

    header("Location: manage_caretakers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Caretakers</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        body { margin:0; font-family: Arial, sans-serif; }
        .container { display:flex; min-height:100vh; }
        .menu { width:250px; flex-shrink:0; background:#f7f7f7; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .dash-body { flex:1; padding:20px; background:#f0f2f5; }

        .abc.scroll { height:500px; overflow-y:auto; }
        .sub-table { border-collapse: collapse; width:100%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); background:#fff; }
        .sub-table th, .sub-table td { padding: 10px; text-align: center; border: 1px solid #ddd; }
        .sub-table th { background-color: #0A76D8; color: white; font-weight:600; position: sticky; top:0; z-index:1; }
        .sub-table tr:nth-child(even) { background-color: #f9f9f9; }
        .remove-btn { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor:pointer; }
        .remove-btn:hover { background:#c0392b; }
        .profile-container img { border-radius:50%; }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="menu">
        <table class="menu-container" border="0" width="100%">
            <tr>
                <td colspan="2" style="padding:10px">
                    <table border="0" class="profile-container" width="100%">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="Profile" width="100%">
                            </td>
                            <td>
                                <p class="profile-title"><?php echo substr($username,0,13) ?>..</p>
                                <p class="profile-subtitle"><?php echo substr($useremail,0,22) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding-top:10px;">
                                <a href="../index.html"><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Sidebar Menu -->
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-home">
                    <a href="index.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Home</p></div>
                    </a>
                </td>
            </tr>

            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'verify.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-accountsettings">
                    <a href="verify.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'verify.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Verify Caretakers</p></div>
                    </a>
                </td>
            </tr>

            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-patient">
                    <a href="manage_users.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Manage Users</p></div>
                    </a>
                </td>
            </tr>

            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'manage_caretakers.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-doctor">
                    <a href="manage_caretakers.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage_caretakers.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Manage Caretakers</p></div>
                    </a>
                </td>
            </tr>

            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'allbookings.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="allbookings.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'allbookings.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">All Bookings</p></div>
                    </a>
                </td>
            </tr>
        </table>
    </div>

    <!-- Main Content -->
    <div class="dash-body">
        <p style="font-size:23px; font-weight:600; margin-bottom:20px;">
            Manage Caretakers
        </p>
        <div class="abc scroll">
            <table class="sub-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Qualifications</th>
                        <th>Experience (Years)</th>
                        <th>Specialization</th>
                        <th>Languages</th>
                        <th>Availability</th>
                        <th>Services Offered</th>
                        <th>Expected Rate</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM caretaker WHERE status='Approved' ORDER BY id DESC";
                    $result = $database->query($sql);
                    if ($result->num_rows == 0) {
                        echo '<tr><td colspan="15"><br><br><center>No caretakers found!</center><br><br></td></tr>';
                    } else {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>
                                    <td>'.$row['id'].'</td>
                                    <td>'.$row['full_name'].'</td>
                                    <td>'.$row['gender'].'</td>
                                    <td>'.$row['dob'].'</td>
                                    <td>'.$row['contact'].'</td>
                                    <td>'.$row['address'].'</td>
                                    <td>'.$row['qualifications'].'</td>
                                    <td>'.$row['experience_years'].'</td>
                                    <td>'.$row['specialization'].'</td>
                                    <td>'.$row['languages'].'</td>
                                    <td>'.$row['availability'].'</td>
                                    <td>'.$row['services_offered'].'</td>
                                    <td>'.$row['expected_rate'].'</td>
                                    <td>'.$row['status'].'</td>
                                    <td>
                                        <a href="manage_caretakers.php?delete_id='.$row['id'].'" onclick="return confirm(\'Are you sure you want to remove this caretaker?\')">
                                            <button class="remove-btn">Remove</button>
                                        </a>
                                    </td>
                                  </tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
