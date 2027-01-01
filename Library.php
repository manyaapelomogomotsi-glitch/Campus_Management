<?php
// Library borrowing and fine management

session_start();
require_once 'functions.php';

if (!isset($_SESSION['library_data'])) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';
$userSummary = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['borrow_book'])) {
        $userId = $_POST['user_id'];
        $bookTitle = $_POST['book_title'];
        $category = $_POST['category'];
        $days = (int)$_POST['days'];
        
        $result = borrowBook($userId, $bookTitle, $category, $days, $_SESSION['library_data']);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
    }
    
    if (isset($_POST['return_book'])) {
        $bookReference = json_decode($_POST['book_reference'] ?? '', true);
        if (
            is_array($bookReference) &&
            isset($bookReference[0], $bookReference[1]) &&
            is_string($bookReference[0]) &&
            filter_var($bookReference[1], FILTER_VALIDATE_INT) !== false
        ) {
            $result = returnBook($bookReference[0], (int)$bookReference[1], $_SESSION['library_data']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';
        } else {
            $message = 'Please select a valid borrowed book.';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['view_user'])) {
        $userId = $_POST['user_id'];
        $userSummary = printUserSummary($userId, $_SESSION['library_data']);
    }
    
    if (isset($_POST['register_user'])) {
        $newUserId = trim($_POST['new_user_id']);
        $newUserName = trim($_POST['new_user_name']);
        
        if (empty($newUserId) || empty($newUserName)) {
            $message = "Both ID Number and Name are required.";
            $messageType = 'error';
        } else {
            $result = addLibraryUser($newUserId, $newUserName, $_SESSION['library_data']);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="robots" content="noindex, nofollow">
    <title>Library Module</title>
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
        h3 {
            color:#444444;
            margin-top: 20px;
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
        hr {
            margin: 20px 0;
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
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Library Borrowing & Fine Management</h1>
    
    <div class="menu">
        <a href="index.php">Home</a>
        <a href="parking.php">Parking Permits</a>
        <a href="Library.php">Library Management</a>
        <a href="performance.php">Performance Analytics</a>
    </div>
    
    <div class="module-container">
        <h2>Library Borrowing & Fine Management</h2>
        
        <?php
        if ($message != '') {
            if ($messageType == 'success') {
                echo "<div class='success'>" . htmlspecialchars($message) . "</div>";
            } else {
                echo "<div class='error'>" . htmlspecialchars($message) . "</div>";
            }
        }
        ?>
        
        <h3>Register New Library User</h3>
        <form method="post">
            <label>Student/Staff Number:</label>
            <input type="text" name="new_user_id" required placeholder="e.g., S004, STU123">
            <br>
            
            <label>Full Name:</label>
            <input type="text" name="new_user_name" required size="30">
            <br>
            
            <input type="submit" name="register_user" value="Register User">
        </form>
        
        <hr>
        
        <h3>View User Summary</h3>
        <form method="post">
            <label>Select User ID:</label>
            <select name="user_id">
                <?php foreach ($_SESSION['library_data']['users'] as $id => $user): ?>
                    <option value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($id . " - " . $user['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" name="view_user" value="View Summary">
        </form>
        
        <?php echo $userSummary; ?>
        
        <hr>
        
        <h3>Borrow a Book</h3>
        <form method="post">
            <label>User ID:</label>
            <select name="user_id" required>
                <?php foreach ($_SESSION['library_data']['users'] as $id => $user): ?>
                    <option value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($id . " - " . $user['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
            <br>
            
            <label>Book Title:</label>
            <input type="text" name="book_title" required size="40">
            <br>
            
            <label>Category:</label>
            <select name="category" required>
                <option value="Textbooks">Textbooks (R<?php echo RATE_TEXTBOOKS; ?>/day)</option>
                <option value="Journals">Journals (R<?php echo RATE_JOURNALS; ?>/day)</option>
                <option value="Reference Books">Reference Books (R<?php echo RATE_REFERENCE; ?>/day)</option>
            </select>
            <br>
            
            <label>Borrow Duration (days):</label>
            <input type="number" name="days" min="1" max="30" value="7" required>
            <br>
            
            <input type="submit" name="borrow_book" value="Borrow Book">
        </form>
        
        <hr>
        
        <h3>Return a Book</h3>
        <?php
        $hasBorrowedBooks = false;
        foreach ($_SESSION['library_data']['users'] as $user) {
            foreach ($user['borrowed_books'] as $book) {
                if (!$book['returned']) {
                    $hasBorrowedBooks = true;
                    break 2;
                }
            }
        }
        ?>
        <?php if ($hasBorrowedBooks): ?>
            <form method="post">
                <label>Borrowed Book:</label>
                <select name="book_reference" required>
                    <?php foreach ($_SESSION['library_data']['users'] as $id => $user): ?>
                        <?php foreach ($user['borrowed_books'] as $index => $book): ?>
                            <?php if (!$book['returned']): ?>
                                <?php $reference = htmlspecialchars(json_encode([$id, $index]), ENT_QUOTES, 'UTF-8'); ?>
                                <?php $label = $id . ' - ' . $book['book_title'] . ' (' . $user['name'] . ')'; ?>
                                <option value="<?php echo $reference; ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </select>
                <input type="submit" name="return_book" value="Return Book">
            </form>
        <?php else: ?>
            <p>No books are currently borrowed.</p>
        <?php endif; ?>
    </div>

    <div class="footer">
        Campus Management System
    </div>
</div>
</body>
</html>