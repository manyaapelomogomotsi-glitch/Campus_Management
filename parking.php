<?php
// Parking permit management 

session_start();
require_once 'functions.php';

if (!isset($_SESSION['parking_data'])) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['issue_permit'])) {
    $applicantName = trim($_POST['applicant_name']);
    $applicantID = trim($_POST['applicant_id']);
    $permitType = $_POST['permit_type'];
    $birthYear = (int)$_POST['birth_year'];
    
    if (empty($applicantName)) {
        $message = "Please enter applicant name.";
        $messageType = 'error';
    } elseif (empty($applicantID)) {
        $message = "Please enter ID/Student/Staff number.";
        $messageType = 'error';
    } elseif (!validateIDNumber($applicantID)) {
        $message = "Please enter a valid ID number (letters, numbers, hyphens only).";
        $messageType = 'error';
    } else {
        $result = processParkingPermit($permitType, $birthYear, $applicantName, $applicantID, $_SESSION['parking_data']);
        
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
        } else {
            $message = $result['message'];
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="robots" content="noindex, nofollow">
    <title>Parking Permit Module</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 20px;
            background-color: white;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
        .menu {
            background-color:#f0f0f0;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid#cccccc;
        }
        .menu a {
            display: inline-block;
            margin: 5px 10px;
            padding: 8px 15px;
            background-color:#333333;
            color: white;
            text-decoration: none;
        }
        .menu a:hover {
            background-color:#555555;
        }
        .module-container {
            border: 1px solid#cccccc;
            padding: 20px;
            margin-top: 20px;
            background-color: white;
        }
        h1 {
            color:#333333;
        }
        h2 {
            color:#333333;
            border-bottom: 1px solid#cccccc;
            padding-bottom: 5px;
        }
        .success {
            background-color:#d4edda;
            border: 1px solid#c3e6cb;
            color:#155724;
            padding: 10px;
            margin: 10px 0;
        }
        .error {
            background-color:#f8d7da;
            border: 1px solid#f5c6cb;
            color:#721c24;
            padding: 10px;
            margin: 10px 0;
        }
        input, select {
            padding: 5px;
            margin: 5px;
        }
        form {
            margin: 15px 0;
            background-color:#f9f9f9;
            padding: 15px;
            border: 1px solid#dddddd;
        }
        label {
            display: inline-block;
            width: 150px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10pt;
            color:#666666;
            border-top: 1px solid#cccccc;
            padding-top: 10px;
        }
        table {
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Parking Permit Module</h1>
    
    <div class="menu">
        <a href="index.php">Home</a>
        <a href="parking.php">Parking Permits</a>
        <a href="Library.php">Library Management</a>
        <a href="performance.php">Performance Analytics</a>
    </div>
    
    <div class="module-container">
        <h2>Parking Permit Management</h2>
        
        <?php
        if ($message != '') {
            if ($messageType == 'success') {
                echo "<div class='success'>" . htmlspecialchars($message) . "</div>";
            } else {
                echo "<div class='error'>" . htmlspecialchars($message) . "</div>";
            }
        }
        ?>
        
        <?php echo getParkingSummary($_SESSION['parking_data']); ?>
        
        <h3>Issue New Permit</h3>
        <form method="post">
            <label>Applicant Full Name:</label>
            <input type="text" name="applicant_name" required size="30">
            <br>
            
            <label>ID/Student/Staff Number:</label>
            <input type="text" name="applicant_id" required placeholder="e.g., STU001, STAFF01">
            <br>
            
            <label>Permit Type:</label>
            <select name="permit_type" required>
                <option value="Student">Student (R<?php echo PRICE_STUDENT; ?>)</option>
                <option value="Staff">Staff (R<?php echo PRICE_STAFF; ?>)</option>
                <option value="Visitor">Visitor (R<?php echo PRICE_VISITOR; ?>)</option>
            </select>
            <br>
            
            <label>Birth Year (YYYY):</label>
            <input type="number" name="birth_year" required min="1900" max="<?php echo date('Y'); ?>">
            <br>
            
            <input type="submit" name="issue_permit" value="Issue Permit">
        </form>
        
        <h4>Rules:</h4>
        <ul>
            <li>Minimum age: 18 years old</li>
            <li>Maximum parking capacity: <?php echo MAX_PARKING_CAPACITY; ?> permits</li>
            <li>Student permit: R<?php echo PRICE_STUDENT; ?></li>
            <li>Staff permit: R<?php echo PRICE_STAFF; ?></li>
            <li>Visitor permit: R<?php echo PRICE_VISITOR; ?></li>
        </ul>
    </div>
    
    <div class="footer">
        Campus Management System
    </div>
</div>
</body>
</html>