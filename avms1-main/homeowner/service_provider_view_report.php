<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (!isset($_SESSION['avmsaid']) || strlen($_SESSION['avmsaid']) == 0) {
    header('location:logout.php');
    exit();
}

$url = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://') . $_SERVER['SERVER_NAME'] . '/' . explode('/', $_SERVER['REQUEST_URI'])[1] . '/';
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Service Provider Report</title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  
<style>
  .img-thumb {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
    display: inline-block;
    margin-right: 10px;
  }
</style>

 
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">

<?php include '../includes/header.php'; ?>
<?php $page='service_provider_reports'; include '../includes/sidebar.php'; ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Service Provider Report</h1>
    <ol class="breadcrumb">
      <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Generated Report</li>
    </ol>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <?php
            if (isset($_POST['submit'])) {
              $fromdate = $_POST['fromdate'];
              $todate = $_POST['todate'];

              $query = mysqli_query($con, "
                  SELECT sp.name, sp.contact, sp.service_type, sp.assigned_flats, sp.photo, spc.checkin_time 
                  FROM service_provider_checkins spc
                  INNER JOIN service_providers sp ON spc.provider_unique_id = sp.unique_id
                  WHERE DATE(spc.checkin_time) BETWEEN '$fromdate' AND '$todate'
                  ORDER BY spc.checkin_time DESC
              ");
            ?>
              <h3 class="box-title">Showing report for: <b><i><?php echo htmlentities($fromdate) ?> to <?php echo htmlentities($todate) ?></i></b></h3>
            <?php } ?>
          </div>

          <div class="box-body">
            <?php if (isset($query)) { ?>
              <div class="text-right">
                <button class="btn btn-success btn-sm" type="button" id="print"><i class="fa fa-print"></i> Print Report</button>
              </div>
              <br>
              <table id="example1" class="table table-bordered table-hover table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Mobile No</th>
                    <th>Service Type</th>
                    <th>Flat No(s)</th>
                    <th>Check-In Time</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $cnt = 1;
                while ($row = mysqli_fetch_assoc($query)) {
                  $photoPath = !empty($row['photo']) ? htmlentities($row['photo']) : 'images/default.png';
                ?>
                  <tr>
                    <td><?php echo $cnt++; ?></td>
<td style="padding-left: 8px;">
  <img src="<?php echo $photoPath; ?>" alt="Photo" class="img-thumb">
  <button class="btn btn-primary btn-xs view-photo-btn" data-photo="<?php echo $photoPath; ?>">View</button>
</td>


                    <td><?php echo htmlentities($row['name']); ?></td>
                    <td><?php echo htmlentities($row['contact']); ?></td>
                    <td><?php echo htmlentities($row['service_type']); ?></td>
                    <td><?php echo htmlentities($row['assigned_flats']); ?></td>
                    <td><?php echo htmlentities($row['checkin_time']); ?></td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
            <?php } else { echo "<div class='alert alert-warning'>No data to show. Please select a date range.</div>"; } ?>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php if (isset($fromdate) && isset($todate)) { ?>
<noscript id="print-header">
  <div>
    <h2 class="text-center">Service Provider Report</h2>
    <div class="text-center">as of</div>
    <h4 class="text-center"><b><i><?php echo htmlentities($fromdate) ?> to <?php echo htmlentities($todate) ?></i></b></h4>
    <hr>
  </div>
</noscript>
<?php } ?>

<!-- Modal for viewing photo -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        <h4 class="modal-title" id="photoModalLabel">Service Provider Photo</h4>
      </div>
      <div class="modal-body text-center">
        <img src="" id="modalImage" style="max-width:100%; border-radius:10px;">
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<div class="control-sidebar-bg"></div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script>
  function print_report() {
    var h = $('head').clone();
    var ph = $($('#print-header').html()).clone();
    var tbl = $('#example1').clone();
    tbl.dataTable().fnDestroy();
    h.find('link').each(function () {
      $(this).attr('href', "<?= $url ?>" + $(this).attr('href'));
    });
    var nw = window.open('', '_blank', 'width=900,height=700');
    nw.document.write('<html><head>' + h.html() + '</head><body>' + ph[0].outerHTML + tbl[0].outerHTML + '</body></html>');
    nw.document.close();
    setTimeout(() => {
      nw.print();
      setTimeout(() => {
        nw.close();
      }, 200);
    }, 300);
  }

  $(function () {
    $('#example1').DataTable();

    $("#print").click(function () {
      print_report();
    });

    $(".view-photo-btn").on("click", function () {
      const photoSrc = $(this).data("photo");
      $("#modalImage").attr("src", photoSrc);
      $("#photoModal").modal("show");
    });
  });
</script>

</body>
</html>

<?php ?>
