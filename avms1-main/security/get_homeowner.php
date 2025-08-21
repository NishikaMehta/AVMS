<?php
include('includes/dbconn.php');

if (isset($_POST['apartment_number'])) {
    $apartment_number = $_POST['apartment_number'];
    $query = mysqli_query($con, "SELECT owner_name FROM apartment WHERE apartment_number = '$apartment_number'");

    if ($row = mysqli_fetch_array($query)) {
        echo $row['owner_name'];
    } else {
        echo "";
    }
}
?>
