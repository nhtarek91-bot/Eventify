<?php
include 'config.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        header("Location: view_events.php");
        exit();

    } else {

        echo "Error deleting event: " . $stmt->error;

    }

    $stmt->close();

} else {

    echo "Invalid request.";

}

$conn->close();
?>