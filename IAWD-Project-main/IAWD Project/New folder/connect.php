<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Establish a database connection
$conn = new mysqli('localhost', 'root', '', 'foodhub');

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Check if the reservation form is submitted
if (isset($_POST['name'])) {
    // Get the form data safely
    $name = htmlspecialchars(trim($_POST['name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $person = intval($_POST['person']);
    $date = htmlspecialchars(trim($_POST['reservation-date']));
    $time = htmlspecialchars(trim($_POST['time']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Prepare the SQL query using a prepared statement
    $stmt = $conn->prepare("INSERT INTO reservations (name, phone, person, date, time, message) VALUES (?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Statement preparation failed: " . $conn->error);
    }

    // Bind the parameters (s = string, i = integer)
    $stmt->bind_param("ssisss", $name, $phone, $person, $date, $time, $message);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        echo "Reservation successfully made!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Check if the email subscription form is submitted
if (isset($_POST['email_address'])) {
    $email_address = htmlspecialchars(trim($_POST['email_address']));

    // Prepare the SQL query for email subscription
    $stmt = $conn->prepare("INSERT INTO email (email_address) VALUES (?)");

    if (!$stmt) {
        die("Statement preparation failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email_address);

    if ($stmt->execute()) {
        echo "Email successfully subscribed!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Close the database connection
$conn->close();
?>
