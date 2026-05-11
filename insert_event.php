<?php

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $event_name = trim($_POST['event_name']);
    $event_date = trim($_POST['event_date']);
    $event_location = trim($_POST['event_location']);
    $event_description = trim($_POST['event_description']);

    // Validation
    if (
        empty($event_name) ||
        empty($event_date) ||
        empty($event_location) ||
        empty($event_description)
    ) {

        die("All fields are required.");

    }

    // Insert query
    $sql = "INSERT INTO events 
    (event_name, event_date, event_location, event_description)
    VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Check prepare
    if (!$stmt) {

        die("SQL Prepare Failed: " . $conn->error);

    }

    // Bind values
    $stmt->bind_param(
        "ssss",
        $event_name,
        $event_date,
        $event_location,
        $event_description
    );

    // Execute query
    if ($stmt->execute()) {

        header("Location: add_event.php");
        exit();

    } else {

        die("Insert Failed: " . $stmt->error);

    }

    $stmt->close();
}

$conn->close();

?>