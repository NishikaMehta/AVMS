<?php
  // Initialize $page if not already set to avoid undefined variable warnings
  if (!isset($page)) {
      $page = ''; // Default to an empty string
  }
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">

            <!-- Homeowner Dahsboard--!>
            <li class="<?php if($page == 'homeowner') { echo 'active'; } ?>">
                <a href="/avms1/homeowner/homeowner_dashboard.php">
                    <i class="fa fa-plus"></i> <span>Dashbaord</span>
                </a>
            </li>

            <!-- Visitor List -->
            <li class="<?php if($page == 'visitor-entry-request') { echo 'active'; } ?>">
                <a href="/avms1/homeowner/visitor-entrry-request.php">
                    <i class="fa fa-users"></i> <span>Entry Request</span>
                </a>
            </li>

            <li class="<?php if($page == 'homeowner_service_providers') { echo 'active'; } ?>">
                <a href="/avms1/homeowner/service_provider_display.php">
                    <i class="fa fa-plus"></i> <span>Service Provider</span>
                </a>
            </li>

            <!-- Visitor Records -->
            <li class="<?php if($page == 'visitor_records') { echo 'active'; } ?>">
                <a href="/avms1/homeowner/visitor_records.php">a
                    <i class="fa fa-sign-out"></i> <span>Record</span>
                </a>
            </li>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
