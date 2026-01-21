<?php 
session_start();

// Check session
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'f') {
    header("location: ../login.php");
    exit();
}
if(isset($_SESSION['booking_success'])){
    echo '<div class="booking-success-msg">'.$_SESSION['booking_success'].'</div>';
    unset($_SESSION['booking_success']); // remove after showing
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

// Filters
$search             = $_GET['search'] ?? '';
$gender             = $_GET['gender'] ?? '';
$budget_range       = $_GET['budget_range'] ?? '';
$duration_service   = $_GET['duration_service'] ?? '';
$assistance_required= $_GET['assistance_required'] ?? '';
$caretaker_type     = $_GET['caretaker_type'] ?? '';

// Base query
$sqlcaretakers = "SELECT * FROM caretaker WHERE status='Approved'";

// Apply filters
if (!empty($search)) {
    $sqlcaretakers .= " AND full_name LIKE '%$search%'";
}
if (!empty($gender)) {
    $sqlcaretakers .= " AND gender = '$gender'";
}
if (!empty($budget_range)) {
    if ($budget_range == "1") {
        $sqlcaretakers .= " AND expected_rate <= 200";
    } elseif ($budget_range == "2") {
        $sqlcaretakers .= " AND expected_rate BETWEEN 201 AND 500";
    } elseif ($budget_range == "3") {
        $sqlcaretakers .= " AND expected_rate > 500";
    }
}
if (!empty($duration_service)) {
    $sqlcaretakers .= " AND availability = '$duration_service'";
}
if (!empty($assistance_required)) {
    $sqlcaretakers .= " AND services_offered LIKE '%$assistance_required%'";
}
if (!empty($caretaker_type)) {
    $sqlcaretakers .= " AND specialization = '$caretaker_type'";
}

$caretakers = $database->query($sqlcaretakers);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Caretakers</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .caretaker-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 20px;
        }
        .caretaker-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .caretaker-card:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
        .caretaker-card h3 {
            margin: 0 0 10px;
            color: #333;
        }
        .caretaker-card p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .filter-box {
            margin: 20px;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 8px;
        }
        .booking-success-msg {
    margin: 20px;
    padding: 12px;
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: 8px;
    font-size: 16px;
}
        .filter-box select, .filter-box input {
            margin-right: 10px;
            padding: 6px;
        }
        .btn-book {
            display: block;
            margin-top: 10px;
            padding: 8px;
            background: #0A76D8;
            color: white;
            border: none;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
        }
        .btn-book:hover {
            background: #006dd3;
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
                        <a href="index.php" class="non-style-link-menu">
                            <div><p class="menu-text">Home</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row menu-active">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="allcaretakers.php" class="non-style-link-menu non-style-link-menu-active">
                            <div><p class="menu-text">All Caretakers</p></div>
                        </a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="booking.php" class="non-style-link-menu">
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
            <h2 style="margin:20px;">👥 All Approved Caretakers</h2>

            <!-- Filters -->
            <div class="filter-box">
                <form method="GET">
                    <input type="text" name="search" placeholder="Search by name" value="<?php echo htmlspecialchars($search); ?>">

                    <select name="gender">
                        <option value="">Any Gender</option>
                        <option value="Male" <?php if($gender=='Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if($gender=='Female') echo 'selected'; ?>>Female</option>
                    </select>

                    <select name="budget_range">
                        <option value="">Any Budget</option>
                        <option value="1" <?php if($budget_range=='1') echo 'selected'; ?>>Up to ₹200/hr</option>
                        <option value="2" <?php if($budget_range=='2') echo 'selected'; ?>>₹201 - ₹500/hr</option>
                        <option value="3" <?php if($budget_range=='3') echo 'selected'; ?>>Above ₹500/hr</option>
                    </select>

                    <select name="duration_service">
                        <option value="">Any Duration</option>
                        <option value="Full-time" <?php if($duration_service=='Full-time') echo 'selected'; ?>>Full-time</option>
                        <option value="Part-time" <?php if($duration_service=='Part-time') echo 'selected'; ?>>Part-time</option>
                        <option value="Hourly" <?php if($duration_service=='Hourly') echo 'selected'; ?>>Hourly</option>
                    </select>

                    <select name="assistance_required">
                        <option value="">Any Assistance</option>
                        <option value="Nursing" <?php if($assistance_required=='Nursing') echo 'selected'; ?>>Nursing</option>
                        <option value="Bathing Assistance" <?php if($assistance_required=='Bathing Assistance') echo 'selected'; ?>>Bathing Assistance</option>
                        <option value="Mobility Help" <?php if($assistance_required=='Mobility Help') echo 'selected'; ?>>Mobility Help</option>
                        <option value="Medicine Management" <?php if($assistance_required=='Medicine Management') echo 'selected'; ?>>Medicine Management</option>
                        <option value="Child Care" <?php if($assistance_required=='Child Care') echo 'selected'; ?>>Child Care</option>
                        <option value="Elderly Support" <?php if($assistance_required=='Elderly Support') echo 'selected'; ?>>Elderly Support</option>
                    </select>

                    <select name="caretaker_type">
                        <option value="">Any Type</option>
                        <option value="Helper" <?php if($caretaker_type=='Helper') echo 'selected'; ?>>Helper</option>
                        <option value="Nurse" <?php if($caretaker_type=='Nurse') echo 'selected'; ?>>Nurse</option>
                        <option value="Physiotherapist" <?php if($caretaker_type=='Physiotherapist') echo 'selected'; ?>>Physiotherapist</option>
                        <option value="Attendant" <?php if($caretaker_type=='Attendant') echo 'selected'; ?>>Attendant</option>
                    </select>

                    <button type="submit" class="btn btn-primary-soft btn">Filter</button>
                </form>
            </div>

            <!-- Caretakers List -->
            <!-- Caretakers List -->
<div class="caretaker-container">
    <?php if ($caretakers && $caretakers->num_rows > 0): ?>
        <?php while ($row = $caretakers->fetch_assoc()): ?>
            <div class="caretaker-card">
                <h3><?php echo $row["full_name"] ?? 'N/A'; ?></h3>
                <p><b>Contact:</b> <?php echo $row["contact"] ?? 'N/A'; ?></p>
                <p><b>Gender:</b> <?php echo $row["gender"] ?? 'N/A'; ?></p>
                <p><b>Rate/hr:</b> ₹<?php echo $row["expected_rate"] ?? '0.00'; ?></p>
                <p><b>Duration:</b> <?php echo $row["availability"] ?? 'N/A'; ?></p>
                <p><b>Assistance:</b> <?php echo $row["services_offered"] ?? 'N/A'; ?></p>
                <p><b>Type:</b> <?php echo $row["specialization"] ?? 'N/A'; ?></p>
                <a href="javascript:void(0);" class="btn-book" 
                   onclick="openBookingModal('<?php echo $row['user_id']; ?>', '<?php echo addslashes($row['full_name']); ?>', '<?php echo $row['expected_rate']; ?>')">
                   Book Now
                </a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; width:100%; margin-top:30px;">No caretakers found.</p>
    <?php endif; ?>
</div>

<!-- Booking Modal -->
<!-- Booking Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Confirm Booking</h3>
        <form id="bookingForm" method="POST" action="confirm_booking.php">
            <input type="hidden" name="caretaker_id" id="modal_caretaker_id">
            
            <p><b>Caretaker:</b> <span id="modal_caretaker_name"></span></p>
            
           <p>
    From Date: <input type="date" name="from_date" id="modal_from_date" required>
</p>

<p>
    To Date: <input type="date" name="to_date" id="modal_to_date" required>
</p>

<label>No. of Days:</label>
<input type="number" name="no_of_days" id="modal_no_of_days" readonly>
            <p>
                Duration:
                <select name="duration_service" required>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Hourly">Hourly</option>
                </select>
            </p>
            
            <p>
                Notes: <textarea name="notes" placeholder="Additional notes (optional)"></textarea>
            </p>
            
            <p>
                <b>Expected Rate/hr:</b> ₹<span id="modal_expected_rate"></span>
            </p>
            
            <input type="submit" value="Confirm Booking" class="btn btn-primary-soft btn">
        </form>
    </div>
</div>


<!-- Modal CSS (add in <style>) -->
<style>
.modal {
    display: none; 
    position: fixed; 
    z-index: 100; 
    padding-top: 100px; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.4);
}
.modal-content {
    background-color: #fff;
    margin: auto;
    padding: 20px;
    border-radius: 12px;
    width: 40%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close:hover {
    color: black;
}
</style>

<!-- Modal JS (add before </body>) -->
<script>
const modal = document.getElementById("bookingModal");
const spanClose = document.querySelector(".close");

function openBookingModal(caretakerId, caretakerName, expectedRate) {
    document.getElementById("modal_caretaker_id").value = caretakerId;
    document.getElementById("modal_caretaker_name").innerText = caretakerName;
    document.getElementById("modal_expected_rate").innerText = expectedRate;
    modal.style.display = "block";
}

spanClose.onclick = function() {
    modal.style.display = "none";
}

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

document.getElementById("modal_to_date").addEventListener("change", calculateModalDays);
document.getElementById("modal_from_date").addEventListener("change", calculateModalDays);

function calculateModalDays() {
    let from = new Date(document.getElementById("modal_from_date").value);
    let to = new Date(document.getElementById("modal_to_date").value);

    if (from && to && to >= from) {
        let diff = Math.floor((to - from) / (1000 * 60 * 60 * 24)) + 1;
        document.getElementById("modal_no_of_days").value = diff;
    } else {
        document.getElementById("modal_no_of_days").value = 0;
    }
}


</script>

        </div>
    </div>
</body>
</html>
