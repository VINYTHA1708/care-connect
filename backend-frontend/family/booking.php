<?php
session_start();

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'f') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION["user"];

// Fetch family user details
$sqlmain = "SELECT * FROM family WHERE email=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch = $result->fetch_assoc();

$userid   = $userfetch["user_id"];
$username = $userfetch["full_name"];

// Handle cancel booking
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $stmt = $database->prepare("DELETE FROM booking WHERE booking_id=? AND fid=? AND status='Pending'");
    $stmt->bind_param("ii", $cancel_id, $userid);
    $stmt->execute();
    header("Location: booking.php?msg=Booking canceled successfully");
    exit();
}

// Fetch all bookings for this user
$sqlbookings = "SELECT b.booking_id, b.*, c.full_name AS caretaker_name, c.expected_rate 
                FROM booking b 
                JOIN caretaker c ON b.caretaker_id = c.user_id 
                WHERE b.fid = ?
                ORDER BY b.created_at DESC";
$stmt = $database->prepare($sqlbookings);
$stmt->bind_param("i", $userid);
$stmt->execute();
$bookings_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        /* Sidebar + content side by side */
        .container { display: flex; min-height: 100vh; }
        .menu { width: 220px; flex-shrink: 0; background: #f8f9fa; }
        .dash-body { flex-grow: 1; padding: 20px; background: #f1f3f6; }

        .booking-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .booking-card h4 { margin: 0 0 8px; }
        .booking-card p { margin: 4px 0; font-size: 14px; color: #555; }
        .status-pending { color: orange; font-weight: bold; }
        .status-accepted { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
        .btn-cancel {
            display: inline-block;
            padding: 5px 10px;
            background: red;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 5px;
            font-size: 12px;
        }
        .btn-cancel:hover { background: darkred; }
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

            <tr class="menu-row">
                <td class="menu-btn menu-icon-home">
                    <a href="index.php" class="non-style-link-menu">
                        <div><p class="menu-text">Home</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor">
                    <a href="allcaretakers.php" class="non-style-link-menu">
                        <div><p class="menu-text">All Caretakers</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row menu-active">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="booking.php" class="non-style-link-menu non-style-link-menu-active">
                        <div><p class="menu-text">My Bookings</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu">
                        <div><p class="menu-text">Settings</p></div>
                    </a>
                </td>
            </tr>
        </table>
    </div>

    <!-- Main Body -->
    <div class="dash-body">
        <h2>🗓 My Bookings</h2>

        <?php if(isset($_GET['msg'])): ?>
            <p style="color:green;"><?php echo htmlspecialchars($_GET['msg']); ?></p>
        <?php endif; ?>

        <?php
        if ($bookings_result && $bookings_result->num_rows > 0) {
            $pending = [];
            $others = [];
            while($row = $bookings_result->fetch_assoc()){
                if($row['status'] == 'Pending'){
                    $pending[] = $row;
                } else {
                    $others[] = $row;
                }
            }
        ?>

        <!-- Pending Bookings -->
        <h3>Pending Bookings</h3>
        <?php if(count($pending) > 0): ?>
            <?php foreach($pending as $b): ?>
                <div class="booking-card">
                    <h4><?php echo htmlspecialchars($b['caretaker_name']); ?></h4>
                    <p><b>Duration:</b> <?php echo htmlspecialchars($b['duration_service']); ?></p>
                    <p><b>Notes:</b> <?php echo htmlspecialchars($b['notes']); ?></p>
                    <p><b>From:</b> <?php echo htmlspecialchars($b['from_date']); ?></p>
                    <p><b>To:</b> <?php echo htmlspecialchars($b['to_date']); ?></p>
                    <p><b>No. of Days:</b> <?php echo htmlspecialchars($b['no_of_days']); ?></p>

                    <p class="status-pending"><b>Status:</b> <?php echo htmlspecialchars($b['status']); ?></p>
                    <a href="booking.php?cancel_id=<?php echo intval($b['booking_id']); ?>" 
                       class="btn-cancel" 
                       onclick="return confirm('Are you sure you want to cancel this booking?');">
                       Cancel
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No pending bookings.</p>
        <?php endif; ?>

        <!-- Past / Other Bookings -->
        <h3>Past / Other Bookings</h3>
        <?php if(count($others) > 0): ?>
            <?php foreach($others as $b): ?>
                <div class="booking-card">
                    <h4><?php echo htmlspecialchars($b['caretaker_name']); ?></h4>
                    <p><b>Duration:</b> <?php echo htmlspecialchars($b['duration_service']); ?></p>
                    <p><b>Notes:</b> <?php echo htmlspecialchars($b['notes']); ?></p>
                    <p><b>From:</b> <?php echo htmlspecialchars($b['from_date']); ?></p>
                    <p><b>To:</b> <?php echo htmlspecialchars($b['to_date']); ?></p>
                    <p><b>No. of Days:</b> <?php echo htmlspecialchars($b['no_of_days']); ?></p>

                    <?php
                    $status_class = $b['status']=='Accepted' ? 'status-accepted' : ($b['status']=='Rejected' ? 'status-rejected' : 'status-other');
                    ?>
                    <p class="<?php echo $status_class; ?>"><b>Status:</b> <?php echo htmlspecialchars($b['status']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No past bookings.</p>
        <?php endif; ?>

        <?php
        } else {
            echo "<p>No bookings found.</p>";
        }
        ?>
    </div>
</div>
</body>
</html>
