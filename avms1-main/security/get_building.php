<?php
include('includes/dbconn.php');  // Ensure this file has a proper database connection setup

if (isset($_POST['apartment_number'])) {
    $apartment_number = $_POST['apartment_number'];

    // Adjusted the query to match the database structure
    $query = mysqli_query($con, "SELECT building_number FROM apartment WHERE apartment_number = '$apartment_number'");

    if ($query && mysqli_num_rows($query) > 0) {
        $result = mysqli_fetch_array($query);
        echo $result['building_number'];  // Return the building number
    } else {
        echo "No building found for the given apartment number.";
    }
}
?>
