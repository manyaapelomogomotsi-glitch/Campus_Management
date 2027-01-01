<?php

session_start();
require_once 'functions.php';

// Initialize parking data if it doesn't exist
if (!isset($_SESSION['parking_data'])) {
    $_SESSION['parking_data'] = [
        'permits_sold' => ['Student' => 0, 'Staff' => 0, 'Visitor' => 0],
        'total_revenue' => 0,
        'applicants' => []
    ];
}

// Initialize library data if it doesn't exist
if (!isset($_SESSION['library_data'])) {
    $_SESSION['library_data'] = [
        'users' => [
            'S001' => ['name' => 'Thato Masemola', 'outstanding_fine' => 0, 'borrowed_books' => []],
            'S002' => ['name' => 'Andrea Noreya', 'outstanding_fine' => 0, 'borrowed_books' => []],
            'S003' => ['name' => 'Lesedi Monsho', 'outstanding_fine' => 0, 'borrowed_books' => []]
        ]
    ];
}

// Initialize student data if it doesn't exist
if (!isset($_SESSION['students_data'])) {
    $_SESSION['students_data'] = [
        ['number' => 'STU001', 'name' => 'Thato Masemola', 'marks' => [78, 85, 92, 88, 76, 84, 91]],
        ['number' => 'STU002', 'name' => 'Tumelo Wilson', 'marks' => [45, 52, 48, 55, 60, 42, 58]],
        ['number' => 'STU003', 'name' => 'Carol Davis', 'marks' => [95, 98, 92, 96, 94, 97, 99]],
        ['number' => 'STU004', 'name' => 'David Vanvek', 'marks' => [65, 70, 68, 72, 66, 74, 69]]
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="robots" content="noindex, nofollow">
    <title>Campus Management System</title>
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
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10pt;
            color:#666666;
            border-top: 1px solid#cccccc;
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
        <h2>Welcome to the Campus Management System</h2>
        <p>Please select a module from the menu above:</p>
        <ul>
            <li><strong>Parking Permits</strong> - Issue permits for students, staff, and visitors</li>
            <li><strong>Library Management</strong> - Borrow books, return books, and track fines</li>
            <li><strong>Performance Analytics</strong> - View student grades and class statistics</li>
        </ul>
        <p>All data is stored during your session and will reset when you close your browser.</p>
    </div>
    
    <div class="footer">
        Campus Management System - Developed for IPR621 Assignment
    </div>
</div>
</body>
</html>