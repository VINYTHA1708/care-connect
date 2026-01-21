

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

if (isset($_GET['approve'])) {
    $caretaker_id = intval($_GET['approve']);
    $update = $database->prepare("UPDATE caretaker SET status='Approved' WHERE id=?");
    $update->bind_param("i", $caretaker_id);
    $update->execute();
    header("Location: verify.php");
    exit();
}

if (isset($_GET['reject'])) {
    $caretaker_id = intval($_GET['reject']);
    $update = $database->prepare("UPDATE caretaker SET status='Rejected' WHERE id=?");
    $update->bind_param("i", $caretaker_id);
    $update->execute();
    header("Location: verify.php");
    exit();
}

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

        /* Section box styling */
.section-box {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    margin: 20px auto;
    width: 95%;
    box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
}

/* Section title */
.section-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #0A76D8;
    border-left: 5px solid #0A76D8;
    padding-left: 10px;
}

/* Container for caretaker cards */
.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Caretaker individual card */
.caretaker-card {
    background: #f9f9f9;
    padding: 18px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    transition: transform 0.2s ease;
}

.caretaker-card:hover {
    transform: scale(1.02);
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    margin: 5px;
}

.btn.approve {
    background: #28a745;
    color: white;
}

.btn.reject {
    background: #dc3545;
    color: white;
}

.btn:hover {
    opacity: 0.9;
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

    
        <!-- MAIN CONTENT -->
<div class="dash-body">
    <h2 style="text-align:center;margin-bottom:20px;">Verify Caretakers</h2>

    <!-- Pending Requests Section -->
    <div class="section-box">
        <div class="section-title">Pending Requests</div>
        <div class="cards-container">
            <?php 
            $pendingQuery = "SELECT * FROM caretaker WHERE status='Pending'";
$pendingResult = mysqli_query($database, $pendingQuery);

$otherQuery = "SELECT * FROM caretaker WHERE status!='Pending'";
$otherResult = mysqli_query($database, $otherQuery);
            while ($row = mysqli_fetch_assoc($pendingResult)) { ?>
                <div class="caretaker-card">
                    <h3><?php echo htmlspecialchars($row['full_name']); ?> (ID: <?php echo $row['id']; ?>)</h3>
                    <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
                    <p class="files"><strong>Aadhaar:</strong> 
                        <?php if (!empty($row['aadhar_file'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['aadhar_file']); ?>" target="_blank">View</a>
                        <?php } else { echo "Not Uploaded"; } ?>
                    </p>
                    <p class="files"><strong>Course Certificate:</strong> 
                        <?php if (!empty($row['course_file'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['course_file']); ?>" target="_blank">View</a>
                        <?php } else { echo "Not Uploaded"; } ?>
                    </p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
                    <br>
                    <div>
                        <a class="btn approve" href="?approve=<?php echo $row['id']; ?>">Approve</a>
                        <a class="btn reject" href="?reject=<?php echo $row['id']; ?>">Reject</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Other Requests Section -->
    <div class="section-box">
        <div class="section-title">Other Requests</div>
        <div class="cards-container">
            <?php 
            $pendingQuery = "SELECT * FROM caretaker WHERE status='Pending'";
$pendingResult = mysqli_query($database, $pendingQuery);

$otherQuery = "SELECT * FROM caretaker WHERE status!='Pending'";
$otherResult = mysqli_query($database, $otherQuery);
            while ($row = mysqli_fetch_assoc($otherResult)) { ?>
                <div class="caretaker-card">
                    <h3><?php echo htmlspecialchars($row['full_name']); ?> (ID: <?php echo $row['id']; ?>)</h3>
                    <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
                    <p class="files"><strong>Aadhaar:</strong> 
                        <?php if (!empty($row['aadhar_file'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['aadhar_file']); ?>" target="_blank">View</a>
                        <?php } else { echo "Not Uploaded"; } ?>
                    </p>
                    <p class="files"><strong>Course Certificate:</strong> 
                        <?php if (!empty($row['course_file'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['course_file']); ?>" target="_blank">View</a>
                        <?php } else { echo "Not Uploaded"; } ?>
                    </p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

</div>
</body>
</html>

