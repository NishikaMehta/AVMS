<?php
session_start();
include('includes/dbconn.php');

if (!isset($_SESSION['security_id'])) {
    header('location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $provider_id = $_GET['id'];
    $checkout_time = date('Y-m-d H:i:s'); // Current timestamp

    // Insert checkout record
    $query = "INSERT INTO service_provider_checkouts (provider_unique_id, checkout_time) VALUES (?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $provider_id, $checkout_time);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Optional: Add a success message or Twilio notification here

    echo "<script>alert('Check-Out successful');window.location.href='service_provider_list.php';</script>";
    exit();
} else {
    echo "Invalid request!";
}
?>
