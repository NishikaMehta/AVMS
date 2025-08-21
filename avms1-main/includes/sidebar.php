<style>
  .skin-green .wrapper, .skin-green .main-sidebar, .skin-green .left-side {
    background-color: #000000; /* Custom sidebar background color */
  }
</style>

<?php
  // Initialize $page if not already set to avoid undefined variable warnings
  if (!isset($page)) {
      $page = ''; // Default to an empty string
  }

  // Fetch admin name from session
  $adminid = $_SESSION['avmsaid'] ?? ''; // Use null coalescing operator to avoid undefined index warning
  $name = 'Admin'; // Default name in case of error

  if (!empty($adminid)) {
      $ret = mysqli_query($con, "SELECT AdminName FROM tbladmin WHERE ID = '$adminid'");
      if ($ret && mysqli_num_rows($ret) > 0) {
          $row = mysqli_fetch_array($ret);
          $name = $row['AdminName'] ?? 'Admin'; // Default to 'Admin' if no value found
      }
  }
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="dist/img/avatar.png" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo htmlspecialchars($name); ?></p>
            </div>
        </div>

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">

            <!-- Dashboard -->
            <li class="<?php if($page == 'dashboard') { echo 'active'; } ?>">
                <a href="dashboard.php">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>

            <!-- Apartment List -->
            <li class="<?php if($page == 'apartment') { echo 'active'; } ?>">
                <a href="manage-apartment.php">
                    <i class="fa fa-building-o"></i> <span>Apartment List</span>
                </a>
            </li>
            <!-- Manage Security -->
            <li class="<?php if($page == 'manage-security') { echo 'active'; } ?>">
                <a href="manage-security.php">
                    <i class="fa fa-shield"></i> <span>Manage Security</span>
                </a>
            </li>

            <li class="<?php if($page == 'service_providers') { echo 'active'; } ?>">
                <a href="service_provider_list.php">
                    <i class="fa fa-users"></i> <span>Service Provider List</span>
                </a>
            </li>

            <!-- Visitor List -->
            <li class="<?php if($page == 'visitor-management') { echo 'active'; } ?>">
                <a href="visitor-mgmt.php">
                    <i class="fa fa-users"></i> <span>Visitor List</span>
                </a>
            </li>



            <!-- Reports -->
            <li class="<?php if($page == 'reports') { echo 'active'; } ?>">
                <a href="report.php">
                    <i class="fa fa-file-o"></i> <span>Reports</span>
                </a>
            </li>

        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
