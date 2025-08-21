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

            <!-- New Visitor Entry -->
            <li class="<?php if($page == 'visitors') { echo 'active'; } ?>">
                <a href="/avms1/security/visitor-entry.php">
                    <i class="fa fa-plus"></i> <span>New Visitor Entry</span>
                </a>
            </li>

            <li class="<?php if($page == 'service_provider_action') { echo 'active'; } ?>">
                <a href="/avms1/security/service_provider_dashboard.php">
                    <i class="fa fa-plus"></i> <span>Service Provider</span>
                </a>
            </li>
            <!-- Visitor List -->
            <li class="<?php if($page == 'visitor-management') { echo 'active'; } ?>">
                <a href="/avms1/security/visitor-mgmt.php">
                    <i class="fa fa-users"></i> <span>Visitor List</span>
                </a>
            </li>

            <!-- Current Visitors -->
            <li class="<?php if($page == 'checkout_visitors') { echo 'active'; } ?>">
                <a href="/avms1/security/checkout-visitor.php">a
                    <i class="fa fa-sign-out"></i> <span>Current Visitors</span>
                </a>
            </li>

            <li class="<?php if($page == 'service_provider_reports') { echo 'active'; } ?>">
                <a href="/avms1/security/service_provider_report.php">
                    <i class="fa fa-file-o"></i> <span>Service Provider Reports</span>
                </a>
            </li>

            <!-- Reports -->
            <li class="<?php if($page == 'reports') { echo 'active'; } ?>">
                <a href="/avms1/security/report.php">
                    <i class="fa fa-file-o"></i> <span>Reports</span>
                </a>
            </li>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
