<?php
session_start();
include('includes/dbconn.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if security is logged in
if (!isset($_SESSION['security_id'])) {
    header('location: index.php');
    exit();
}

// Validate provider ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid provider ID.');window.location.href='service_provider_list.php';</script>";
    exit();
}

$provider_id = mysqli_real_escape_string($con, $_GET['id']);

// Get provider info
$provider_result = mysqli_query($con, "SELECT * FROM service_providers WHERE unique_id='$provider_id'");
$provider = mysqli_fetch_assoc($provider_result);

if (!$provider) {
    echo "<script>alert('Service provider not found.');window.location.href='service_provider_list.php';</script>";
    exit();
}

// Record the current timestamp
$now = date('Y-m-d H:i:s');

// Insert check-in record
$insert = mysqli_query($con, "INSERT INTO service_provider_checkins (provider_unique_id, checkin_time) VALUES ('$provider_id', '$now')");

if ($insert) {
    // Notify homeowners
    $assigned_flats = explode(',', $provider['assigned_flats']);  // e.g. ["D-401", "A-302"]

    foreach ($assigned_flats as $flat) {
        $flat = trim($flat);

        if (strpos($flat, '-') !== false) {
            list($building_number, $apartment_number) = explode('-', $flat); // ✅ fixed order
            $building_number = trim($building_number);
            $apartment_number = trim($apartment_number);

            // Find the homeowner
            $homeowner_query = mysqli_query($con, "SELECT * FROM apartment WHERE apartment_number = '$apartment_number' AND building_number = '$building_number'");

            if (!$homeowner_query) {
                echo "Query error: " . mysqli_error($con);
                continue;
            }

            if (mysqli_num_rows($homeowner_query) == 0) {
                echo "No homeowner found for flat $flat<br>";
                continue;
            }

            while ($homeowner = mysqli_fetch_assoc($homeowner_query)) {
                $user_id = $homeowner['ID'];
                $name = $homeowner['owner_name'];
                $message = "Hello $name, service provider '{$provider['name']}' has just checked into the society. They are now attending to your flat number $apartment_number in Building $building_number.";

                $safe_message = mysqli_real_escape_string($con, $message);

                // Insert notification
                $notif_insert = mysqli_query($con, "INSERT INTO notifications (user_id, message, created_at) VALUES ('$user_id', '$safe_message', '$now')");

                if (!$notif_insert) {
                    echo "Notification insert error for user_id $user_id: " . mysqli_error($con);
                }
            }
        }
    }

    echo "<script>alert('Check-In successful');window.location.href='service_provider_list.php';</script>";
} else {
    echo "<script>alert('Check-In failed. Please try again.');window.location.href='service_provider_list.php';</script>";
}
?>
