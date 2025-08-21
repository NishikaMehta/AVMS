<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (!isset($_SESSION['security_id'])) {
    header('location: index.php');
    exit();
}

$security_id = $_SESSION['security_id'];
$query = mysqli_query($con, "SELECT * FROM security_personnel WHERE ID='$security_id'");
$security = mysqli_fetch_array($query);

// Fetch apartment details
$flat_query = mysqli_query($con, "SELECT apartment_number, building_number FROM apartment");
$flats = [];
while ($row = mysqli_fetch_assoc($flat_query)) {
    $flats[] = $row['building_number'] . "-" . $row['apartment_number'];
}

$success_message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $contact = mysqli_real_escape_string($con, trim($_POST['contact']));
    $service_type = mysqli_real_escape_string($con, trim($_POST['service_type']));
    $assigned_flats_array = $_POST['assigned_flats'] ?? [];
    $assigned_flats = implode(", ", array_map(function($flat) use ($con) {
        return mysqli_real_escape_string($con, $flat);
    }, $assigned_flats_array));

    $unique_id = uniqid("SP_");
    $errors = [];

    // 🔍 Validation checks
    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Name should contain only alphabets and spaces.";
    }

    if (!preg_match("/^[789]\d{9}$/", $contact)) {
        $errors[] = "Contact number must be 10 digits and start with 7, 8, or 9.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $service_type)) {
        $errors[] = "Service type should only contain alphabets and spaces.";
    }

    // 📸 Handle photo
    $image_path = '';
    if (!empty($_POST['provider_picture_data'])) {
        $imageData = $_POST['provider_picture_data'];
        $upload_dir = '../homweowner/uploads/service_providers/';

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = uniqid() . '.png';
        $file_path = $upload_dir . $file_name;
        $imageData = base64_decode(explode(',', $imageData)[1]);

        if (file_put_contents($file_path, $imageData)) {
            $image_path = mysqli_real_escape_string($con, $file_path);
        }
    }

    // ✅ Insert into DB only if validation passes
    if (empty($errors)) {
        $query = "INSERT INTO service_providers (unique_id, name, contact, service_type, assigned_flats, photo) 
                  VALUES ('$unique_id', '$name', '$contact', '$service_type', '$assigned_flats', '$image_path')";

        if (mysqli_query($con, $query)) {
            $success_message = "<div class='alert alert-success'>Service Provider Registered Successfully!</div>";
        } else {
            $success_message = "<div class='alert alert-danger'>Error Saving Data: " . mysqli_error($con) . "</div>";
        }
    } else {
        $success_message = "<div class='alert alert-danger'><ul>";
        foreach ($errors as $error) {
            $success_message .= "<li>$error</li>";
        }
        $success_message .= "</ul></div>";
    }
}


$service_type_input = $_POST['service_type'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register Service Provider</title>
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">
    <?php include 'includes/header.php'; ?>
    <?php $page = 'register_service_provider'; include 'includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Register New Service Provider</h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Service Provider Form</h3>
                        </div>
                        <div class="box-body">
                            <?php if (!empty($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label>Capture Service Provider's Picture</label>
                                    <div id="camera-container">
                                        <video id="camera" autoplay playsinline style="width: 100%; max-height: 300px; border: 1px solid #ccc;"></video>
                                        <canvas id="canvas" style="display: none;"></canvas>
                                        <button type="button" class="btn btn-primary btn-sm mt-2" id="capture-button">Capture Photo</button>
                                        <input type="hidden" name="provider_picture_data" id="provider_picture_data">
                                    </div>
                                    <div id="preview-container" class="mt-3">
                                        <label>Captured Photo Preview:</label>
                                        <img id="photo-preview" src="" alt="Captured Photo" style="display: none; width: 200px; border: 1px solid #ccc;"/>
                                    </div>
                                    <small class="form-text text-muted">Click "Capture Photo" to take a picture and preview it here.</small>
                                </div>

                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Contact</label>
                                    <input type="text" name="contact" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label for="service_type">Service Type</label>
                                    <input type="text" name="service_type" id="service_type" class="form-control" 
                                           placeholder="Enter Service Type" value="<?php echo htmlspecialchars($service_type_input); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Assigned Flats</label>
                                    <select name="assigned_flats[]" class="form-control" multiple required>
                                        <?php foreach ($flats as $flat) { ?>
                                            <option value="<?php echo $flat; ?>"><?php echo $flat; ?></option>
                                        <?php } ?>
                                    </select>
                                    <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple flats.</small>
                                </div>

                                <button type="submit" name="register" class="btn btn-success">Register</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const captureButton = document.getElementById('capture-button');
        const pictureDataInput = document.getElementById('provider_picture_data');
        const photoPreview = document.getElementById('photo-preview');

        navigator.mediaDevices.getUserMedia({ video: true })
            .then((stream) => {
                video.srcObject = stream;
            })
            .catch((err) => {
                alert("Camera access denied or not available.");
                console.error(err);
            });

        captureButton.addEventListener('click', function () {
            if (!video.videoWidth || !video.videoHeight) {
                alert("Camera not ready yet. Please wait a moment.");
                return;
            }

            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvas.toDataURL('image/png');
            pictureDataInput.value = imageData;
            photoPreview.src = imageData;
            photoPreview.style.display = 'block';
            alert('Photo captured successfully!');
        });
    });
</script>

</body>
</html>
