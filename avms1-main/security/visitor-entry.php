<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (isset($_POST['submit'])) {
    $cvmsaid = $_SESSION['cvmsaid'];
    $visname = trim($_POST['visname']);
    $contactnumber = trim($_POST['mobilenumber']);
    $address = trim($_POST['address']);
    $gender = $_POST['gender'];
    $apartmentno = $_POST['apartmentno'];
    $buildingno = trim($_POST['buildingno']);
    $whomtomeet = trim($_POST['whomtomeet']);

    // Input Validation
    if (!preg_match("/^[a-zA-Z ]+$/", $visname)) {
        $msg = "Invalid name. Only letters and white spaces allowed.";
    } elseif (!preg_match("/^[0-9]{10}$/", $contactnumber)) {
        $msg = "Invalid contact number. It must be exactly 10 digits.";
    } else {
$imageData = $_POST['visitor_picture_data'];
if (!empty($imageData)) {
    $upload_dir = '../homeowner/uploads/visitors/'; // Updated storage location

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = uniqid() . '.png';
    $file_path = $upload_dir . $file_name;
    $imageData = base64_decode(explode(',', $imageData)[1]);

    if (file_put_contents($file_path, $imageData)) {
        $reason = ($_POST['reason'] === 'Others') ? trim($_POST['custom_reason']) : $_POST['reason'];
        $query = "INSERT INTO tblvisitor (VisitorName, MobileNumber, Address, Gender, Apartment, BuildingNo, WhomtoMeet, Reason, Picture) 
                  VALUES ('$visname', '$contactnumber', '$address', '$gender', '$apartmentno', '$buildingno', '$whomtomeet', '$reason', '$file_path')";

        if (mysqli_query($con, $query)) {
            $msg = "Visitor entry added successfully.";
        } else {
            $msg = "Error saving data: " . mysqli_error($con);
        }
    } else {
        $msg = "Failed to save captured image.";
    }
} else {
    $msg = "No photo captured.";
}

    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Apartment Visitor Management System</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="dist/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <script>
        function getBuilding(val) {
            $.ajax({
                type: "POST",
                url: "autofill.php",
                data: 'apartmentid=' + val,
                success: function(data) {
                    $('#buildingno').val(data);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('reason').addEventListener('change', function() {
                var selectedValue = this.value;
                var customReasonContainer = document.getElementById('customReasonContainer');

                if (selectedValue === 'Others') {
                    customReasonContainer.style.display = 'block';
                } else {
                    customReasonContainer.style.display = 'none';
                }
            });
        });
    </script>
</head>

<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <?php $page = 'visitors'; include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>New Visitor Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="/avms1/security/security_dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">New Visitor Entry</li>
                </ol>
            </section>
            <hr>

            <section class="content">
                <?php if ($msg) {
                    echo "<div class='alert alert-success alert-dismissible'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    <h4><i class='icon fa fa-info-circle'></i> Alert!</h4>$msg</div>";
                } ?>

                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Please fill up the details below</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>

                    <div class="box-body">
                        <div class="row">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="col-md-6">
<div class="form-group">
    <label>Capture Visitor Picture</label>
    <div id="camera-container">
        <video id="camera" autoplay playsinline style="width: 100%; max-height: 300px; border: 1px solid #ccc;"></video>
        <canvas id="canvas" style="display: none;"></canvas>
        <button type="button" class="btn btn-primary btn-sm mt-2" id="capture-button">Capture Photo</button>
        <input type="hidden" name="visitor_picture_data" id="visitor_picture_data">
    </div>
    <div id="preview-container" class="mt-3">
        <label>Captured Photo Preview:</label>
        <img id="photo-preview" src="" alt="Captured Photo" style="display: none; width: 200px; border: 1px solid #ccc;"/>
    </div>
    <small class="form-text text-muted">Click "Capture Photo" to take a picture and preview it here.</small>
</div>



                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="visname" id="visname" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" class="form-control" name="address" id="address" required>
                                    </div>
<div class="form-group">
    <label>Apartment Number</label>
    <select class="form-control select2" name="apartmentno" id="apartmentno" onChange="getBuilding(this.value);" style="width: 100%;" required>
        <option selected="">Choose....</option>
        <?php 
        $query = mysqli_query($con, "SELECT apartment_number, building_number, apartment_status FROM apartment");
        while ($row = mysqli_fetch_array($query)) { 
        ?>
            <option value="<?php echo $row['apartment_number']; ?>">
                <?php echo "Apartment " . $row['apartment_number'] . " - Building " . $row['building_number'] . " (" . $row['apartment_status'] . ")"; ?>
            </option>
        <?php 
        } 
        ?>
    </select>
</div>

<div class="form-group">
    <label>Wing</label>
    <input type="text" class="form-control" name="buildingno" id="buildingno" readonly>
</div>

<!-- AJAX Script for Dynamic Wing Selection -->
<script>
    function getBuilding(apartmentNumber) {
        if (apartmentNumber !== "") {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "get_building.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("buildingno").value = xhr.responseText;
                }
            };
            xhr.send("apartment_number=" + apartmentNumber);
        } else {
            document.getElementById("buildingno").value = "";
        }
    }
</script>


                                    <div class="form-group">
                                        <label>Whom to Visit</label>
                                        <input type="text" class="form-control" name="whomtomeet" id="whomtomeet" readonly>
                                    </div>
                                </div>
<script>
    function getBuilding(apartmentNumber) {
        if (apartmentNumber !== "") {
            // Fetch building number
            const xhr1 = new XMLHttpRequest();
            xhr1.open("POST", "get_building.php", true);
            xhr1.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr1.onreadystatechange = function () {
                if (xhr1.readyState === 4 && xhr1.status === 200) {
                    document.getElementById("buildingno").value = xhr1.responseText;
                }
            };
            xhr1.send("apartment_number=" + apartmentNumber);

            // Fetch homeowner's name
            const xhr2 = new XMLHttpRequest();
            xhr2.open("POST", "get_homeowner.php", true);
            xhr2.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr2.onreadystatechange = function () {
                if (xhr2.readyState === 4 && xhr2.status === 200) {
                    document.getElementById("whomtomeet").value = xhr2.responseText;
                }
            };
            xhr2.send("apartment_number=" + apartmentNumber);
        } else {
            document.getElementById("buildingno").value = "";
            document.getElementById("whomtomeet").value = "";
        }
    }
</script>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Contact Number</label>
                                        <input type="text" class="form-control" name="mobilenumber" id="mobilenumber" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Gender</label>
                                        <select class="form-control select2" name="gender" style="width: 100%;" required>
                                            <option selected="">Choose</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Reason for Visiting</label>
                                        <select class="form-control select2" name="reason" id="reason" required>
                                            <option selected="">Choose</option>
                                            <option value="Helper">Helper</option>
                                            <option value="Friends & Relatives">Relatives & Friends</option>
                                            <option value="Delivery Person">Delivery Person</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>

                                    <div class="form-group" id="customReasonContainer" style="display: none;">
                                        <label>Please specify the reason:</label>
                                        <input type="text" class="form-control" name="custom_reason" id="custom_reason">
                                    </div>
                                </div>
                            </div>
                    </div>

                    <div class="box-footer">
                        <center><button type="submit" class="btn btn-sm btn-primary rounded-0" name="submit">Save Entry</button></center>
                    </div>
                    </form>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>

        <div class="control-sidebar-bg"></div>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script src="bower_components/fastclick/lib/fastclick.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="dist/js/demo.js"></script>
    <script src="dist/js/custom.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const captureButton = document.getElementById('capture-button');
        const pictureDataInput = document.getElementById('visitor_picture_data');
        const photoPreview = document.getElementById('photo-preview');

        // Access webcam
        navigator.mediaDevices.getUserMedia({ video: true })
            .then((stream) => {
                video.srcObject = stream;
            })
            .catch((err) => {
                alert("Camera access is required to capture visitor photo.");
                console.error(err);
            });

        // Capture button click
        captureButton.addEventListener('click', function () {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Get base64 image data
            const imageDataURL = canvas.toDataURL('image/png');
            pictureDataInput.value = imageDataURL;

            // Show preview
            photoPreview.src = imageDataURL;
            photoPreview.style.display = 'block';
        });
    });
</script>



</body>

</html>

<?php 

?>


Edit this code as the photo capture button isnt tkaing photo 