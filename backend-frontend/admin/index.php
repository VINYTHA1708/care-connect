<?php
session_start();

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION["user"];

// Fetch admin details from admin table
$sqlmain = "SELECT * FROM admin WHERE email=? LIMIT 1";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch = $result->fetch_assoc();

$userid   = $userfetch["id"];
$username = $userfetch["username"]; // admin's actual name

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: #333;
        }
        .card a {
            text-decoration: none;
            display: inline-block;
            background: var(--btncolor);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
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
                                <p class="profile-title"><?php echo substr($username,0,13) ?>..</p>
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

            <!-- Home -->
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-home">
                    <a href="index.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">Home</p></div>
                    </a>
                </td>
            </tr>

            <!-- Verify Caretakers -->
<tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'verify.php' ? 'menu-active' : ''; ?>">
    <td class="menu-btn menu-icon-accountsettings">
        <a href="verify.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'verify.php' ? 'non-style-link-menu-active' : ''; ?>">
            <div><p class="menu-text">Verify Caretakers</p></div>
        </a>
    </td>
</tr>


<!-- Manage Users -->
<tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'menu-active' : ''; ?>">
    <td class="menu-btn menu-icon-patient">
        <a href="manage_users.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'non-style-link-menu-active' : ''; ?>">
            <div><p class="menu-text">Manage Users</p></div>
        </a>
    </td>
</tr>

<!-- Manage Caretakers -->
<tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'manage_caretakers.php' ? 'menu-active' : ''; ?>">
    <td class="menu-btn menu-icon-doctor">
        <a href="manage_caretakers.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'manage_caretakers.php' ? 'non-style-link-menu-active' : ''; ?>">
            <div><p class="menu-text">Manage Caretakers</p></div>
        </a>
    </td>
</tr>


            <!-- All Bookings -->
            <tr class="menu-row <?php echo basename($_SERVER['PHP_SELF']) == 'allbookings.php' ? 'menu-active' : ''; ?>">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="allbookings.php" class="non-style-link-menu <?php echo basename($_SERVER['PHP_SELF']) == 'allbookings.php' ? 'non-style-link-menu-active' : ''; ?>">
                        <div><p class="menu-text">All Bookings</p></div>
                    </a>
                </td>
            </tr>

            
        </table>
    </div>

    <!-- Main Dashboard -->
    <div class="dash-body" style="margin-top:15px">
        <table border="0" width="100%" style="border-spacing:0;margin:0;padding:0;">
            <tr>
                <td colspan="1" class="nav-bar">
                    <p style="font-size:23px;padding-left:12px;font-weight:600;margin-left:20px;">
                        Admin Dashboard
                    </p>
                </td>
                <td width="25%"></td>
                <td width="15%">
                    <p style="font-size:14px;color:rgb(119,119,119);padding:0;margin:0;text-align:right;">
                        Today's Date
                    </p>
                    <p class="heading-sub12" style="padding:0;margin:0;">
                        <?php
                        date_default_timezone_set('Asia/Kolkata');
                        $today = date('Y-m-d');
                        echo $today;

                        // Fetch counts for admin
                        $total_family = $database->query("SELECT * FROM family");
                        $total_caretakers = $database->query("SELECT * FROM caretaker WHERE status='Approved'");
                        $total_bookings = $database->query("SELECT * FROM booking  WHERE status='Accepted'");
                        ?>
                    </p>
                </td>
                <td width="10%">
                    <button class="btn-label" style="display:flex;justify-content:center;align-items:center;">
                        <img src="../img/calendar.svg" width="100%">
                    </button>
                </td>
            </tr>

            <!-- Status Cards -->
            <tr>
                <td colspan="4">
                    <center>
                        <table class="filter-container" style="border:none;width:95%" border="0">
                            <tr>
                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px;margin:auto;width:95%;display:flex;">
                                        <div>
                                            <div class="h1-dashboard">
                                                <?php echo $total_family->num_rows; ?>
                                            </div><br>
                                            <div class="h3-dashboard">Family Users</div>
                                        </div>
                                    </div>
                                </td>

                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px;margin:auto;width:95%;display:flex;">
                                        <div>
                                            <div class="h1-dashboard">
                                                <?php echo $total_caretakers->num_rows; ?>
                                            </div><br>
                                            <div class="h3-dashboard">Caretakers</div>
                                        </div>
                                    </div>
                                </td>

                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px;margin:auto;width:95%;display:flex;">
                                        <div>
                                            <div class="h1-dashboard">
                                                <?php echo $total_bookings->num_rows; ?>
                                            </div><br>
                                            <div class="h3-dashboard">Total Bookings</div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </center>
                </td>
            </tr>

            <!-- Recent Bookings Table -->
            <tr>
                <td colspan="4">
                    <p style="font-size:20px;font-weight:600;padding-left:40px;" class="anime">
                        Recent Bookings
                    </p>
                    <center>
                        <div class="abc scroll" style="height:250px;padding:0;margin:0;">
                            <table width="85%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin">Booking ID</th>
                                        <th class="table-headin">Family</th>
                                        <th class="table-headin">Caretaker</th>
                                        <th class="table-headin">Service</th>
                                        <th class="table-headin">Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                  $recentSql = "SELECT 
                b.booking_id, 
                f.full_name AS family, 
                c.username AS caretaker, 
                b.duration_service AS service, 
                b.from_date, 
                b.to_date, 
                b.time_slot
              FROM booking b
              LEFT JOIN family f ON b.fid = f.user_id
              LEFT JOIN caretaker c ON b.caretaker_id = c.user_id
              WHERE b.status='Accepted'
              ORDER BY b.from_date DESC
              LIMIT 10";


$result = $database->query($recentSql);



                                    if ($result->num_rows==0) {
                                        echo '<tr>
                                                <td colspan="5">
                                                    <br><br><br>
                                                    <center>
                                                        <img src="../img/notfound.svg" width="25%">
                                                        <p class="heading-main12" style="font-size:20px;color:rgb(49,49,49)">
                                                            No bookings yet!
                                                        </p>
                                                    </center>
                                                    <br><br><br>
                                                </td>
                                              </tr>';
                                    } else {
                                        while ($row = $result->fetch_assoc()) {
                                            echo '<tr>
                                                   <td>'.$row["booking_id"].'</td>
                                                   <td>'.$row["family"].'</td>
                                                   <td>'.$row["caretaker"].'</td>
                                                   <td>'.$row["service"].'</td>
<td style="text-align:center;">'.$row['from_date'].' to '.$row['to_date'].'</td>
                                                  </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </center>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
