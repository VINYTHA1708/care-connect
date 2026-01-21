<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION['usertype']!='c'){
    header("location: ../login.php");
    exit();
}

$useremail = $_SESSION["user"];
include("../connection.php");

// Fetch caretaker details
$sqlmain= "SELECT * FROM caretaker WHERE email=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s",$useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch = $result->fetch_assoc();

if (!$userfetch) {
    session_destroy();
    header("Location: ../login.php?msg=Account not found, please login again");
    exit();
}

$userid = $userfetch["user_id"];
$username = $userfetch["full_name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - Caretaker</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .dashbord-tables{ animation: transitionIn-Y-over 0.5s; }
        .filter-container{ animation: transitionIn-X 0.5s; }
        .sub-table{ animation: transitionIn-Y-bottom 0.5s; }

        .overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }
        .popup {
            background: #fff;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 10px;
            padding: 20px;
            position: relative;
        }
        .popup .close {
            position: absolute;
            top: 10px;
            right: 15px;
            text-decoration: none;
            font-size: 25px;
            font-weight: bold;
            color: #333;
        }
        .add-new-form table td { padding: 10px 0; }
        .add-new-form .input-text {
            width: 95%;
            padding: 8px;
            box-sizing: border-box;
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

            <tr class="menu-row">
                <td class="menu-btn menu-icon-home">
                    <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-accountsettings">
                    <a href="requests.php" class="non-style-link-menu"><div><p class="menu-text">Accept Requests</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-patient">
                    <a href="mybookings.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings menu-active menu-icon-settings-active">
                    <a href="settings.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Settings</p></div></a>
                </td>
            </tr>
        </table>
    </div>

    <!-- Main -->
    <div class="dash-body" style="margin-top: 15px">
        <h2 style="margin:20px;">⚙️ Settings</h2>
        <center>
            <?php if (isset($_GET['msg'])): ?>
                <p style="color:green; font-weight:bold; margin:10px;">
                    <?php echo htmlspecialchars($_GET['msg']); ?>
                </p>
            <?php endif; ?>

            <table class="filter-container" style="border:none;" border="0">
                <tr>
                    <td style="width:25%;">
                        <a href="?action=account&id=<?php echo $userid ?>" class="non-style-link">
                            <div class="dashboard-items setting-tabs" style="padding:20px;margin:auto;width:95%;display:flex">
                                <div class="btn-icon-back dashboard-icons-setting" style="background-image:url('../img/icons/doctors-hover.svg');"></div>
                                <div>
                                    <div class="h1-dashboard">Account Settings</div><br>
                                    <div class="h3-dashboard" style="font-size:15px;">Change Username & Password</div>
                                </div>
                            </div>
                        </a>
                    </td>
                </tr>
                <tr><td colspan="4"><p style="font-size:5px">&nbsp;</p></td></tr>
                <tr>
                    <td style="width:25%;">
                        <a href="?action=edit&id=<?php echo $userid ?>" class="non-style-link">
                            <div class="dashboard-items setting-tabs" style="padding:20px;margin:auto;width:95%;display:flex;">
                                <div class="btn-icon-back dashboard-icons-setting" style="background-image:url('../img/icons/view-iceblue.svg');"></div>
                                <div>
                                    <div class="h1-dashboard">View / Edit Account Details</div><br>
                                    <div class="h3-dashboard" style="font-size:15px;">Modify your personal information</div>
                                </div>
                            </div>
                        </a>
                    </td>
                </tr>
                <tr><td colspan="4"><p style="font-size:5px">&nbsp;</p></td></tr>
                <tr>
                    <td style="width:25%;">
                        <a href="?action=drop&id=<?php echo $userid.'&name='.$username ?>" class="non-style-link">
                            <div class="dashboard-items setting-tabs" style="padding:20px;margin:auto;width:95%;display:flex;">
                                <div class="btn-icon-back dashboard-icons-setting" style="background-image:url('../img/icons/patients-hover.svg');"></div>
                                <div>
                                    <div class="h1-dashboard" style="color:#ff5050;">Delete Account</div><br>
                                    <div class="h3-dashboard" style="font-size:15px;">Permanently remove your account</div>
                                </div>
                            </div>
                        </a>
                    </td>
                </tr>
            </table>
        </center>
    </div>
</div>

<?php
if($_GET){
    $id=$_GET["id"];
    $action=$_GET["action"];

    if($action=='account'){ // Change username & password
        echo '<div id="popup1" class="overlay"><div class="popup"><center>
        <a class="close" href="settings.php">&times;</a>
        <form action="update-credentials.php" method="POST" class="add-new-form">
        <input type="hidden" name="id" value="'.$id.'">
        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
            <tr><td><p style="font-size:25px;font-weight:500;">Change Username & Password</p><br></td></tr>
            <tr><td>Username: <input type="text" name="username" value="'.htmlspecialchars($username).'" class="input-text" required></td></tr>
            <tr><td>New Password: <input type="password" name="password" class="input-text" required></td></tr>
            <tr><td>Confirm Password: <input type="password" name="cpassword" class="input-text" required></td></tr>
            <tr><td><input type="submit" value="Update" class="login-btn btn-primary btn"></td></tr>
        </table></form></center></div></div>';
    }

   elseif($action=='edit'){ // Edit caretaker full details
    $sqlmain= "SELECT * FROM caretaker WHERE user_id=?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row=$result->fetch_assoc();

    echo '<div id="popup1" class="overlay"><div class="popup"><center>
    <a class="close" href="settings.php">&times;</a>
    <form action="update-details.php" method="POST" class="add-new-form">
    <input type="hidden" name="id" value="'.$id.'">
    <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
        <tr><td><p style="font-size:25px;font-weight:500;">Edit Account Details</p><br></td></tr>

        <tr><td>Full Name: <input type="text" name="full_name" value="'.htmlspecialchars($row["full_name"]).'" class="input-text" required></td></tr>
        <tr><td>Email: <input type="email" name="email" value="'.htmlspecialchars($row["email"]).'" class="input-text" required></td></tr>
        <tr><td>Gender: <input type="text" name="gender" value="'.htmlspecialchars($row["gender"]).'" class="input-text"></td></tr>
        <tr><td>Date of Birth: <input type="date" name="dob" value="'.htmlspecialchars($row["dob"]).'" class="input-text"></td></tr>
        <tr><td>Phone: <input type="text" name="contact" value="'.htmlspecialchars($row["contact"]).'" class="input-text"></td></tr>
        <tr><td>Address: <input type="text" name="address" value="'.htmlspecialchars($row["address"]).'" class="input-text"></td></tr>
        <tr><td>Qualifications: <input type="text" name="qualifications" value="'.htmlspecialchars($row["qualifications"]).'" class="input-text"></td></tr>
        <tr><td>Experience (Years): <input type="number" name="experience_years" value="'.htmlspecialchars($row["experience_years"]).'" class="input-text"></td></tr>
        <tr><td>Specialization: <input type="text" name="specialization" value="'.htmlspecialchars($row["specialization"]).'" class="input-text"></td></tr>
        <tr><td>Languages Known: <input type="text" name="languages" value="'.htmlspecialchars($row["languages"]).'" class="input-text"></td></tr>
        <tr><td>Availability: <input type="text" name="availability" value="'.htmlspecialchars($row["availability"]).'" class="input-text"></td></tr>
        <tr><td>Services Offered: <input type="text" name="services_offered" value="'.htmlspecialchars($row["services_offered"]).'" class="input-text"></td></tr>
        <tr><td>Expected Rate: <input type="number" name="expected_rate" value="'.htmlspecialchars($row["expected_rate"]).'" class="input-text" required></td></tr>

        <tr><td><input type="submit" value="Modify" class="login-btn btn-primary btn"></td></tr>
    </table></form></center></div></div>';
}



    elseif($action=='drop'){ // Delete account
        $nameget=$_GET["name"];
        echo '<div id="popup1" class="overlay"><div class="popup"><center>
        <h2>Are you sure?</h2>
        <a class="close" href="settings.php">&times;</a>
        <div class="content">You want to delete your account ('.substr($nameget,0,40).').</div>
        <div style="display:flex;justify-content:center;">
        <a href="delete-account.php?id='.$id.'" class="non-style-link"><button class="btn-primary btn" style="margin:10px;padding:10px;">Yes</button></a>
        <a href="settings.php" class="non-style-link"><button class="btn-primary btn" style="margin:10px;padding:10px;">No</button></a>
        </div></center></div></div>';
    }
}
?>
</body>
</html>
