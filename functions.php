<?php

// Global constants for the system
define('MIN_AGE', 18);
define('MAX_FINE_THRESHOLD', 200);
define('MAX_PARKING_CAPACITY', 50);

// Parking permit prices
define('PRICE_STUDENT', 450);
define('PRICE_STAFF', 750);
define('PRICE_VISITOR', 100);

// Library category rates
define('RATE_TEXTBOOKS', 5);
define('RATE_JOURNALS', 3);
define('RATE_REFERENCE', 10);

// Shared helper functions

function validateAge($birthYear) {
    $currentYear = date('Y');
    $age = $currentYear - $birthYear;
    return ($age >= MIN_AGE);
}

function formatCurrency($amount) {
    return "R" . number_format($amount, 2);
}

function displaySuccess($message) {
    return "<div style='background-color:#d4edda; border: 1px solid#c3e6cb; color:#155724; padding: 10px; margin: 10px 0;'>" . htmlspecialchars($message) . "</div>";
}

function displayError($message) {
    return "<div style='background-color:#f8d7da; border: 1px solid#f5c6cb; color:#721c24; padding: 10px; margin: 10px 0;'>" . htmlspecialchars($message) . "</div>";
}

function validateIDNumber($idNumber) {
    return !empty(trim($idNumber)) && preg_match('/^[A-Za-z0-9-]+$/', $idNumber);
}

// Parking module functions

function processParkingPermit($permitType, $birthYear, $applicantName, $applicantID, &$parkingData) {
    // Check if applicant is old enough
    if (!validateAge($birthYear)) {
        return ["success" => false, "message" => "Cannot issue permit: Individual must be 18 years or older."];
    }
    
    // Determine price based on permit type
    if ($permitType == 'Student') {
        $price = PRICE_STUDENT;
    } elseif ($permitType == 'Staff') {
        $price = PRICE_STAFF;
    } elseif ($permitType == 'Visitor') {
        $price = PRICE_VISITOR;
    } else {
        return ["success" => false, "message" => "Invalid permit type."];
    }
    
    // Check if there is space available
    $totalSold = $parkingData['permits_sold']['Student'] + $parkingData['permits_sold']['Staff'] + $parkingData['permits_sold']['Visitor'];
    if ($totalSold >= MAX_PARKING_CAPACITY) {
        return ["success" => false, "message" => "Parking capacity full. Maximum " . MAX_PARKING_CAPACITY . " permits can be issued."];
    }
    
    // Issue the permit
    $parkingData['permits_sold'][$permitType]++;
    $parkingData['total_revenue'] += $price;
    $parkingData['applicants'][] = [
        'name' => $applicantName,
        'id' => $applicantID,
        'permit_type' => $permitType,
        'amount' => $price
    ];
    
    return ["success" => true, "message" => "Permit issued to: " . $applicantName . " (ID: " . $applicantID . "). " . $permitType . " permit issued. Amount paid: " . formatCurrency($price)];
}

function getParkingSummary($parkingData) {
    $summary = "<h3>Parking Permit Summary</h3>";
    $summary .= "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
    $summary .= "<tr style='background-color:#f2f2f2;'><th>Permit Type</th><th>Number Sold</th><th>Revenue</th></tr>";
    
    $studentRevenue = $parkingData['permits_sold']['Student'] * PRICE_STUDENT;
    $staffRevenue = $parkingData['permits_sold']['Staff'] * PRICE_STAFF;
    $visitorRevenue = $parkingData['permits_sold']['Visitor'] * PRICE_VISITOR;
    
    $summary .= "<tr><td>Student</td><td>" . $parkingData['permits_sold']['Student'] . "</td><td>" . formatCurrency($studentRevenue) . "</td></tr>";
    $summary .= "<tr><td>Staff</td><td>" . $parkingData['permits_sold']['Staff'] . "</td><td>" . formatCurrency($staffRevenue) . "</td></tr>";
    $summary .= "<tr><td>Visitor</td><td>" . $parkingData['permits_sold']['Visitor'] . "</td><td>" . formatCurrency($visitorRevenue) . "</td></tr>";
    
    $totalSold = $parkingData['permits_sold']['Student'] + $parkingData['permits_sold']['Staff'] + $parkingData['permits_sold']['Visitor'];
    $summary .= "<tr style='font-weight: bold; background-color:#e8e8e8;'><td>Total</td><td>" . $totalSold . "</td><td>" . formatCurrency($parkingData['total_revenue']) . "</td></tr>";
    $summary .= "</table>";
    
    $remaining = MAX_PARKING_CAPACITY - $totalSold;
    $summary .= "<p>Remaining capacity: " . $remaining . " permits</p>";
    
    return $summary;
}

// Library module functions

function addLibraryUser($userId, $userName, &$libraryData) {
    if (isset($libraryData['users'][$userId])) {
        return ["success" => false, "message" => "User ID already exists."];
    }
    
    if (empty(trim($userName))) {
        return ["success" => false, "message" => "User name cannot be empty."];
    }
    
    $libraryData['users'][$userId] = [
        'name' => trim($userName),
        'outstanding_fine' => 0,
        'borrowed_books' => []
    ];
    
    return ["success" => true, "message" => "User " . $userName . " (ID: " . $userId . ") added successfully."];
}

function calculateFine($dueDate, $returnDate, $ratePerDay) {
    $due = new DateTime($dueDate);
    $return = new DateTime($returnDate);
    
    if ($return <= $due) {
        return 0;
    }
    
    $daysLate = $due->diff($return)->days;
    return $daysLate * $ratePerDay;
}

function borrowBook($userId, $bookTitle, $category, $daysToBorrow, &$libraryData) {
    // Check if user exists
    if (!isset($libraryData['users'][$userId])) {
        return ["success" => false, "message" => "User ID not found."];
    }
    
    $user = &$libraryData['users'][$userId];
    
    // Check if user has too many fines
    if ($user['outstanding_fine'] > MAX_FINE_THRESHOLD) {
        return ["success" => false, "message" => "Cannot borrow. Outstanding fines exceed R" . MAX_FINE_THRESHOLD . ". Current fine: " . formatCurrency($user['outstanding_fine'])];
    }
    
    // Get rate based on category
    if ($category == 'Textbooks') {
        $rate = RATE_TEXTBOOKS;
    } elseif ($category == 'Journals') {
        $rate = RATE_JOURNALS;
    } elseif ($category == 'Reference Books') {
        $rate = RATE_REFERENCE;
    } else {
        return ["success" => false, "message" => "Invalid book category."];
    }
    
    // Calculate when the book is due
    $dueDate = date('Y-m-d', strtotime("+" . $daysToBorrow . " days"));
    
    // Add to borrowed books array
    $borrowRecord = [
        'book_title' => $bookTitle,
        'category' => $category,
        'borrowed_date' => date('Y-m-d'),
        'due_date' => $dueDate,
        'rate_per_day' => $rate,
        'returned' => false
    ];
    
    $user['borrowed_books'][] = $borrowRecord;
    
    return ["success" => true, "message" => "Book '" . $bookTitle . "' borrowed successfully by " . $user['name'] . ". Due date: " . $dueDate . ". Rate: " . formatCurrency($rate) . "/day"];
}

function returnBook($userId, $bookIndex, &$libraryData) {
    if (!isset($libraryData['users'][$userId])) {
        return ["success" => false, "message" => "User ID not found."];
    }
    
    $user = &$libraryData['users'][$userId];
    
    if (!isset($user['borrowed_books'][$bookIndex])) {
        return ["success" => false, "message" => "Book record not found at index " . $bookIndex . "."];
    }
    
    $book = &$user['borrowed_books'][$bookIndex];
    
    if ($book['returned']) {
        return ["success" => false, "message" => "Book '" . $book['book_title'] . "' has already been returned."];
    }
    
    $returnDate = date('Y-m-d');
    $fine = calculateFine($book['due_date'], $returnDate, $book['rate_per_day']);
    
    if ($fine > 0) {
        $user['outstanding_fine'] += $fine;
        $fineMessage = " Late return fine of " . formatCurrency($fine) . " applied.";
    } else {
        $fineMessage = " Returned on time. No fine.";
    }
    
    $book['returned'] = true;
    $book['return_date'] = $returnDate;
    
    return ["success" => true, "message" => "Book '" . $book['book_title'] . "' returned successfully by " . $user['name'] . "." . $fineMessage . " Total outstanding fine: " . formatCurrency($user['outstanding_fine'])];
}

function printUserSummary($userId, $libraryData) {
    if (!isset($libraryData['users'][$userId])) {
        return "<p>User ID not found.</p>";
    }
    
    $user = $libraryData['users'][$userId];
    $summary = "<h3>Library Summary for: " . htmlspecialchars($user['name']) . " (ID: " . $userId . ")</h3>";
    $summary .= "<p><strong>Outstanding Fine:</strong> " . formatCurrency($user['outstanding_fine']) . "</p>";
    
    $summary .= "<h4>Borrowing History:</h4>";
    if (empty($user['borrowed_books'])) {
        $summary .= "<p>No borrowing records.</p>";
    } else {
        $summary .= "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
        $summary .= "<tr style='background-color:#f2f2f2;'><th>Book Title</th><th>Category</th><th>Borrowed Date</th><th>Due Date</th><th>Status</th><th>Return Date</th></tr>";
        
        foreach ($user['borrowed_books'] as $book) {
            $status = $book['returned'] ? "Returned" : "Currently Borrowed";
            $returnDate = isset($book['return_date']) ? $book['return_date'] : "-";
            $summary .= "<tr>";
            $summary .= "<td>" . htmlspecialchars($book['book_title']) . "</td>";
            $summary .= "<td>" . htmlspecialchars($book['category']) . "</td>";
            $summary .= "<td>" . $book['borrowed_date'] . "</td>";
            $summary .= "<td>" . $book['due_date'] . "</td>";
            $summary .= "<td>" . $status . "</td>";
            $summary .= "<td>" . $returnDate . "</td>";
            $summary .= "</tr>";
        }
        $summary .= "</table>";
    }
    
    return $summary;
}

// Performance module functions

function calculateAverage($marks) {
    if (empty($marks)) return 0;
    return array_sum($marks) / count($marks);
}

function getGradeResult($average) {
    if ($average >= 75) {
        return "Distinction";
    } elseif ($average >= 50) {
        return "Pass";
    } else {
        return "Fail";
    }
}

function validateMarks($marks) {
    $validMarks = [];
    foreach ($marks as $mark) {
        if (is_numeric($mark) && $mark >= 0 && $mark <= 100) {
            $validMarks[] = $mark;
        }
    }
    return $validMarks;
}

function generatePerformanceReport(&$studentsData) {
    $report = "";
    $classAverages = [];
    
    // Process each student's marks
    foreach ($studentsData as &$student) {
        $validMarks = validateMarks($student['marks']);
        $student['average'] = calculateAverage($validMarks);
        $student['result'] = getGradeResult($student['average']);
        $classAverages[] = $student['average'];
    }
    
    // Find the top performing student
    $topStudent = null;
    $highestAvg = -1;
    foreach ($studentsData as $student) {
        if ($student['average'] > $highestAvg) {
            $highestAvg = $student['average'];
            $topStudent = $student;
        }
    }
    
    // Build the report table
    $report .= "<h3>Student Performance Report</h3>";
    $report .= "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
    $report .= "<tr style='background-color:#f2f2f2;'><th>Student Number</th><th>Student Name</th><th>Marks</th><th>Average (%)</th><th>Result</th></tr>";
    
    foreach ($studentsData as $student) {
        $studentNum = isset($student['number']) ? $student['number'] : 'N/A';
        $marksList = implode(", ", $student['marks']);
        $report .= "<tr>";
        $report .= "<td>" . htmlspecialchars($studentNum) . "</td>";
        $report .= "<td>" . htmlspecialchars($student['name']) . "</td>";
        $report .= "<td>" . $marksList . "</td>";
        $report .= "<td>" . number_format($student['average'], 2) . "</td>";
        $report .= "<td>" . $student['result'] . "</td>";
        $report .= "</tr>";
    }
    $report .= "</table>";
    
    // Class statistics
    $report .= "<h4>Class Statistics:</h4>";
    $report .= "<ul>";
    if ($topStudent) {
        $topStudentNum = isset($topStudent['number']) ? $topStudent['number'] : 'N/A';
        $report .= "<li><strong>Top Performing Student:</strong> " . htmlspecialchars($topStudent['name']) . " (ID: " . $topStudentNum . ") - Average: " . number_format($topStudent['average'], 2) . " - " . $topStudent['result'] . "</li>";
    }
    $report .= "<li><strong>Highest Class Average:</strong> " . number_format(max($classAverages), 2) . "</li>";
    $report .= "<li><strong>Lowest Class Average:</strong> " . number_format(min($classAverages), 2) . "</li>";
    $report .= "<li><strong>Overall Class Average:</strong> " . number_format(calculateAverage($classAverages), 2) . "</li>";
    $report .= "</ul>";
    
    return $report;
}
?>