
<?php
// Show all errors (development only)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Allow only POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

// Database credentials
$host = "localhost";
$user = "root";
$password = "";
$dbname = "go_tech_db";

// Connect to database
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check form fields
if (
    empty($_POST['name']) ||
    empty($_POST['email']) ||
    empty($_POST['messages'])
) {
    die("Form data missing!");
}

// Get & secure data
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$message = mysqli_real_escape_string($conn, $_POST['messages']);

// Insert query
$sql = "INSERT INTO messages (name, email, messages)
        VALUES ('$name', '$email', '$message')";

// Execute query
if (mysqli_query($conn, $sql)) {
    // Redirect back to contact page
    header("Location: contact.php?success=1");
    exit();
} else {
    echo "Database Error: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
