<?php

session_start();
require_once 'functions.php';

if (!isset($_SESSION['students_data'])) {
    header('Location: index.php');
    exit;
}

$report = generatePerformanceReport($_SESSION['students_data']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="robots" content="noindex, nofollow">
    <title>Performance Analytics</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 20px;
            background-color: white;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        .menu {
            background-color: #f0f0f0;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
        }
        .menu a {
            display: inline-block;
            margin: 5px 10px;
            padding: 8px 15px;
            background-color: #333333;
            color: white;
            text-decoration: none;
        }
        .menu a:hover {
            background-color: #555555;
        }
        .module-container {
            border: 1px solid #cccccc;
            padding: 20px;
            margin-top: 20px;
            background-color: white;
        }
        h1, h2, h3, h4 {
            color: #333333;
        }
        h2 {
            border-bottom: 1px solid #cccccc;
            padding-bottom: 5px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cccccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10pt;
            color: #666666;
            border-top: 1px solid #cccccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Campus Management System</h1>

    <div class="menu">
        <a href="index.php">Home</a>
        <a href="parking.php">Parking Permits</a>
        <a href="Library.php">Library Management</a>
        <a href="performance.php">Performance Analytics</a>
    </div>

    <div class="module-container">
        <h2>Student Performance Analytics</h2>
        <?php echo $report; ?>
    </div>

    <div class="footer">
        Campus Management System
    </div>
</div>
</body>
</html>
