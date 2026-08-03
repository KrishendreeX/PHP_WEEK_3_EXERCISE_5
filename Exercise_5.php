<?php

// DATABASE CONNECTION & CREATION (Task 3 Setup)

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'php_sql_exercise_5';

// Step 1: Connect to MySQL server
$conn = mysqli_connect($dbHost, $dbUser, $dbPass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 2: Create database if it doesn't exist yet, then select it
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbName`");
mysqli_select_db($conn, $dbName);

// Step 3: Create table automatically if it doesn't exist
$createTableQuery = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message VARCHAR(255) DEFAULT NULL
)";
mysqli_query($conn, $createTableQuery);



// TASK 1: Handle $_REQUEST Form

$task1Output = "";
if (isset($_REQUEST['task1_submit'])) {
    $name    = trim($_REQUEST['name'] ?? '');
    $email   = trim($_REQUEST['email'] ?? '');
    $message = trim($_REQUEST['message'] ?? '');

    if ($name != "" && $email != "" && $message != "") {
        $task1Output = "Name: " . $name . ", Email: " . $email . ", Message: " . $message;
    } else {
        $task1Output = "Please fill in all fields.";
    }
}



// TASK 2: Read $_SERVER Details

$hostName      = $_SERVER['SERVER_NAME'] ?? 'Unknown';
$phpVersion    = phpversion();
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'Unknown';



// TASK 3: Insert Sample Record Button

$task3Message = "";
if (isset($_POST['task3_submit'])) {
    $sql = "INSERT INTO users (name, email, message) VALUES ('John Doe', 'john@example.com', 'Hello there!')";
    if (mysqli_query($conn, $sql)) {
        $insertedId = mysqli_insert_id($conn);
        $task3Message = "Sample user inserted with ID: " . $insertedId;
    } else {
        $task3Message = "Error inserting record: " . mysqli_error($conn);
    }
}



// TASK 4 & 5: CRUD Operations (Create, Update, Delete)

$task5Message = "";

// 1. DELETE Action 
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    $sql = "DELETE FROM users WHERE id = $deleteId";
    if (mysqli_query($conn, $sql)) {
        $task5Message = "User #" . $deleteId . " deleted successfully!";
    }
}

// 2. EDIT Mode
$editUser = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $editId");
    $editUser = mysqli_fetch_assoc($result);
}

// 3. FORM SUBMIT
if (isset($_POST['save_user'])) {
    $userId  = (int)($_POST['user_id'] ?? 0);
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if ($userId > 0) {
        // UPDATE existing record
        $sql = "UPDATE users SET name='$name', email='$email', message='$message' WHERE id=$userId";
        if (mysqli_query($conn, $sql)) {
            $task5Message = "User updated successfully!";
        }
    } else {
        // INSERT new record
        $sql = "INSERT INTO users (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($conn, $sql)) {
            $task5Message = "New user added successfully!";
        }
    }
}

$allUsersResult = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Exercise 5</title>
    <style>
        body {
            font-family: Arial, sans-serif; 
            margin: 20px; 
            line-height: 1.6; 
            text-align: center ;
        }
        section {
             background: #f9f9f9; 
             border: 1px solid #ccc; 
             padding: 15px; 
             margin-bottom: 20px; 
             border-radius: 5px; 
        }
        table {
             border-collapse: collapse; 
             width: 100%; 
             margin-top: 10px; 
        }
        th, td {
             border: 1px solid #ddd; 
             padding: 8px; 
             text-align: left; 
        }
        th {
             background-color: #eee; 
        }
        .message {
             color: green; 
             font-weight: bold; 
        }
        .error {
             color: red; 
             font-weight: bold; 
        }
        label {
             display: block; 
             margin-top: 10px; 
        }
        input[type="text"], input[type="email"], textarea {
             width: 300px; 
             padding: 5px; 
        }
        button {
             margin-top: 10px; 
             padding: 6px 12px; 
             cursor: pointer; 
        }
        .edit-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }

        .delete-btn {
            background-color: #f44336; 
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }

    </style>
</head>
<body>

<h1>PHP &amp; SQL Exercise</h1>

<!-- Todo 1 Handling Form Data with $_REQUEST -->
<section>
    <h2>Contact Form</h2>
    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Message:</label>
        <textarea name="message" rows="3" required></textarea><br>

        <button type="submit" name="task1_submit">Submit</button>
    </form>

    <?php if ($task1Output != ""): ?>
        <p class="message"><?= htmlspecialchars($task1Output) ?></p>
    <?php endif; ?>
</section>

<!-- Todo 2 Server Details with $_SERVER -->
<section>
    <table>
        <tr><th>Detail</th><th>Value</th></tr>
        <tr><td>Host Name</td><td><?= htmlspecialchars($hostName) ?></td></tr>
        <tr><td>PHP Version</td><td><?= htmlspecialchars($phpVersion) ?></td></tr>
        <tr><td>Request Method</td><td><?= htmlspecialchars($requestMethod) ?></td></tr>
    </table>
</section>

<!-- Todo 3 Database Connection -->
<section>
    <h2>Database Connection</h2>
    <form method="POST" action="">
        <button type="submit" name="task3_submit">Connect &amp; Insert Sample Record</button>
    </form>
    <?php if ($task3Message != ""): ?>
        <p class="message"><?= htmlspecialchars($task3Message) ?></p>
    <?php endif; ?>
</section>

<!-- TASK 4 & 5 CRUD Operations -->
<section>
    <h2>Task 5 — Web Form &amp; User Records Table (with Edit &amp; Delete)</h2>

    <?php if ($task5Message != ""): ?>
        <p class="message"><?= htmlspecialchars($task5Message) ?></p>
    <?php endif; ?>

    <h3><?= $editUser ? "Edit User #" . $editUser['id'] : "Add New User" ?></h3>
    <form method="POST" action="Exercise_5.php">
        <input type="hidden" name="user_id" value="<?= $editUser['id'] ?? 0 ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>

        <label>Message:</label>
        <textarea name="message" rows="3"><?= htmlspecialchars($editUser['message'] ?? '') ?></textarea><br>

        <button type="submit" name="save_user">
            <?= $editUser ? "Update User" : "Save User" ?>
        </button>
        
        <?php if ($editUser): ?>
            <a href="Exercise_5.php">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <h3>All Database Records</h3>
    <?php if (mysqli_num_rows($allUsersResult) == 0): ?>
        <p>No records found in database.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($allUsersResult)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['message'] ?? '') ?></td>
                    <td>
                        <a href="?edit_id=<?= $row['id'] ?>">Edit</a> | 
                        <a href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</section>
    
</body>
</html>