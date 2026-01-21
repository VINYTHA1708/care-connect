<?php
session_start();

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'c') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION["user"];

// Fetch caretaker details
$sqlmain = "SELECT * FROM caretaker WHERE email=? LIMIT 1";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch = $result->fetch_assoc();

$caretaker_id   = $userfetch["user_id"];
$caretaker_name = $userfetch["full_name"];

// Fetch pending requests (case-insensitive and trimmed)
$requests = $database->query("
    SELECT b.booking_id,
           COALESCE(f.full_name, 'N/A') AS family,
           COALESCE(b.duration_service, 'N/A') AS duration_service,
           b.from_date,
           b.to_date,
           COALESCE(b.time_slot, 'N/A') AS time_slot
    FROM booking b
    LEFT JOIN family f ON b.fid = f.user_id
    WHERE b.caretaker_id='$caretaker_id' AND LOWER(TRIM(b.status))='pending'
    ORDER BY b.from_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Requests - Caretaker</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { padding-left: 20px; margin-top: 20px; }
        .requests-table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .requests-table th, .requests-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        .requests-table th {
            background-color: #0A76D8;
            color: #fff;
        }
        .requests-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .requests-table tr:hover {
            background-color: #e6f0ff;
        }
        .btn-action {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
            margin: 2px;
        }
        .btn-accept { background-color: #28a745; }
        .btn-reject { background-color: #dc3545; }
        .btn-accept:hover { background-color: #218838; }
        .btn-reject:hover { background-color: #c82333; }
        .no-requests {
            text-align: center;
            color: #555;
            padding: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td>
                                <p class="profile-title"><?php echo substr($caretaker_name,0,13) ?>..</p>
                                <p class="profile-subtitle"><?php echo substr($useremail,0,22) ?></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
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
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'requests.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-accountsettings">
                    <a href="requests.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'requests.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Accept Requests</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'mybookings.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-patient">
                    <a href="mybookings.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'mybookings.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">My Bookings</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Settings</p></div>
                    </a>
                </td>
            </tr>
        </table>
    </div>

    <!-- Main Content -->
    <div class="dash-body" style="margin-top:15px;">
        <h2>Pending Requests</h2>

        <table class="requests-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Family Name</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($requests->num_rows == 0) {
                    echo '<tr><td class="no-requests" colspan="6">No pending requests.</td></tr>';
                } else {
                    while($row = $requests->fetch_assoc()) {
    echo '<tr>
            <td>'.$row['booking_id'].'</td>
            <td>'.($row['family'] ?: 'N/A').'</td>
            <td>'.$row['duration_service'].'</td>
            <td style="text-align:center;">'.$row['from_date'].' to '.$row['to_date'].' </td>
            <td>
                <form method="post" action="handle_request.php" style="display:inline;">
                    <input type="hidden" name="booking_id" value="'.$row['booking_id'].'">
                    <button type="submit" name="action" value="accept" class="btn-action btn-accept">Accept</button>
                </form>
                <form method="post" action="handle_request.php" style="display:inline;">
                    <input type="hidden" name="booking_id" value="'.$row['booking_id'].'">
                    <button type="submit" name="action" value="reject" class="btn-action btn-reject">Reject</button>
                </form>
            </td>
          </tr>';
}

                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
