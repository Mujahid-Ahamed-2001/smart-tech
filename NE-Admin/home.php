<?php
include_once __DIR__."/Includes/check_login.php" ;

?>

<!DOCTYPE html>
<html lang="en">
  <head>

   <?php
   include_once __DIR__."/Includes/head.php";
   ?>
   <link rel="stylesheet" href="./assets/css/home.css">
   <link rel="stylesheet" href="./lib/apexcharts/apexcharts.css">
  </head>
  <body>

    <?php 
    include_once __DIR__."/Includes/sidebar.php";
    include_once __DIR__."/Includes/header.php";
    
    ?>

    <!-- header-main -->

    <div class="main main-app p-3 p-lg-4">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <ol class="breadcrumb fs-sm mb-1">
            <li class="breadcrumb-item"><a href="./home">Dashboard</a></li>
            <!-- <li class="breadcrumb-item active" aria-current="page">Website Analytics</li> -->
          </ol>
          <h4 class="main-title mb-0">Welcome to Smart Tech</h4>
        </div>
        <nav class="nav nav-icon nav-icon-lg">
          <a href="" class="nav-link" data-bs-toggle="tooltip" title="Share"><i class="ri-share-line"></i></a>
          <a href="" class="nav-link" data-bs-toggle="tooltip" title="Print"><i class="ri-printer-line"></i></a>
          <a href="" class="nav-link" data-bs-toggle="tooltip" title="Report"><i class="ri-bar-chart-2-line"></i></a>
        </nav>
      </div>

      
      <!-- Dashboard Statistics -->
      <section class="st-dashboard-stats mb-4">

          <div class="st-stats-grid">

              <!-- Total Inquiries -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-message-circle"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Total Inquiries</span>
                      <h3 class="st-stat-value">46</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>12%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- New Inquiries -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-message-plus"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">New Inquiries</span>
                      <h3 class="st-stat-value">18</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>38%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Pending Inquiries -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-clock"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Pending Inquiries</span>
                      <h3 class="st-stat-value">15</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>7%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Total Products -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-box"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Total Products</span>
                      <h3 class="st-stat-value">24</h3>
                      <div class="st-stat-growth neutral">
                          <i class="ti ti-minus"></i>
                          <span>0%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Total Services -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-tool"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Total Services</span>
                      <h3 class="st-stat-value">12</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>9%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Published Projects -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-folder"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Published Projects</span>
                      <h3 class="st-stat-value">8</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>14%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Published Blogs -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-news"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Published Blogs</span>
                      <h3 class="st-stat-value">15</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>11%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

              <!-- Total Reviews -->
              <div class="st-stat-card st-demo-loading">
                  <div class="st-stat-icon">
                      <i class="ti ti-star"></i>
                  </div>
                  <div class="st-stat-content">
                      <span class="st-stat-label">Total Reviews</span>
                      <h3 class="st-stat-value">32</h3>
                      <div class="st-stat-growth positive">
                          <i class="ti ti-trending-up"></i>
                          <span>6%</span>
                      </div>
                      <span class="st-stat-period">vs. previous 7 days</span>
                  </div>
              </div>

          </div>
      </section>
      <!-- End Dashboard Statistics -->
      <!-- Dashboard Analytics Section -->
      <section class="st-dashboard-analytics mb-4">

          <div class="row g-3">

              <!-- Inquiries Overview -->
              <div class="col-xl-7 col-lg-7">
                  <div class="st-analytics-card st-demo-loading h-100">

                      <div class="st-analytics-header">
                          <h6 class="st-analytics-title">
                              Inquiries Overview
                          </h6>

                          <div class="st-chart-legend">
                              <span>
                                  <i class="st-legend-dot total"></i>
                                  Total
                              </span>
                              <span>
                                  <i class="st-legend-dot new"></i>
                                  New
                              </span>
                              <span>
                                  <i class="st-legend-dot converted"></i>
                                  Converted
                              </span>
                          </div>
                      </div>

                      <div class="st-analytics-body">
                          <div id="stInquiriesChart"></div>
                      </div>

                  </div>
              </div>

              <!-- Inquiry Status -->
              <div class="col-xl-5 col-lg-5">
                  <div class="st-analytics-card st-demo-loading h-100">

                      <div class="st-analytics-header">
                          <h6 class="st-analytics-title">
                              Inquiry Status
                          </h6>
                      </div>

                      <div class="st-analytics-body st-status-chart-body">
                          <div id="stInquiryStatusChart"></div>
                      </div>

                  </div>
              </div>

          </div>

      </section>
      <!-- End Dashboard Analytics Section -->

      <!-- =========================================
          RECENT INQUIRIES & RECENT ACTIVITY
      ========================================= -->

      <section class="st-dashboard-recent mb-4">

          <div class="row g-3">

              <!-- =================================
                  RECENT INQUIRIES
              ================================== -->

              <div class="col-xl-7 col-lg-7">

                  <div class="st-recent-card st-demo-loading h-100">

                      <!-- Card Header -->
                      <div class="st-recent-header">

                          <h6 class="st-recent-title">
                              Recent Inquiries
                          </h6>

                          <a href="./inquiries" class="st-view-all">
                              View All
                              <i class="ti ti-arrow-up-right"></i>
                          </a>

                      </div>

                      <!-- Table -->
                      <div class="st-recent-table-wrapper">

                          <table class="st-recent-table">

                              <thead>
                                  <tr>
                                      <th>#</th>
                                      <th>Name</th>
                                      <th>Email</th>
                                      <th>Service</th>
                                      <th>Status</th>
                                      <th>Follow-up Date</th>
                                      <th class="text-center">Actions</th>
                                  </tr>
                              </thead>

                              <tbody>

                                  <!-- Inquiry 1 -->
                                  <tr>
                                      <td>1</td>

                                      <td>
                                          <span class="st-inquiry-name">
                                              Sarah Perera
                                          </span>
                                      </td>

                                      <td> sarah@example.com </td>

                                      <td>Web Development</td>

                                      <td>
                                          <span class="st-inquiry-status new">
                                              New
                                          </span>
                                      </td>

                                      <td>2026-12-15</td>

                                      <td class="text-center">
                                          <a href="./inquiries/view?id=1"
                                            class="st-inquiry-action"
                                            title="View Inquiry">
                                              <i class="ti ti-eye"></i>
                                          </a>
                                      </td>
                                  </tr>

                                  <!-- Inquiry 2 -->
                                  <tr>
                                      <td>2</td>

                                      <td>
                                          <span class="st-inquiry-name">
                                              Mohamed Rizwan
                                          </span>
                                      </td>

                                      <td>rizwan@example.com</td>

                                      <td>POS System</td>

                                      <td>
                                          <span class="st-inquiry-status contacted">
                                              Contacted
                                          </span>
                                      </td>

                                      <td>2026-12-14</td>

                                      <td class="text-center">
                                          <a href="./inquiries/view?id=2"
                                            class="st-inquiry-action"
                                            title="View Inquiry">
                                              <i class="ti ti-eye"></i>
                                          </a>
                                      </td>
                                  </tr>

                                  <!-- Inquiry 3 -->
                                  <tr>
                                      <td>3</td>

                                      <td>
                                          <span class="st-inquiry-name">
                                              Nimal Fernando
                                          </span>
                                      </td>

                                      <td>nimal@example.com</td>

                                      <td>Website Design</td>

                                      <td>
                                          <span class="st-inquiry-status followup">
                                              Follow-up
                                          </span>
                                      </td>

                                      <td>2026-12-16</td>

                                      <td class="text-center">
                                          <a href="./inquiries/view?id=3"
                                            class="st-inquiry-action"
                                            title="View Inquiry">
                                              <i class="ti ti-eye"></i>
                                          </a>
                                      </td>
                                  </tr>

                                  <!-- Inquiry 4 -->
                                  <tr>
                                      <td>4</td>

                                      <td>
                                          <span class="st-inquiry-name">
                                              Ayesha Khan
                                          </span>
                                      </td>

                                      <td>ayesha@example.com</td>

                                      <td>SEO Services</td>

                                      <td>
                                          <span class="st-inquiry-status converted">
                                              Converted
                                          </span>
                                      </td>

                                      <td>2026-12-12</td>

                                      <td class="text-center">
                                          <a href="./inquiries/view?id=4"
                                            class="st-inquiry-action"
                                            title="View Inquiry">
                                              <i class="ti ti-eye"></i>
                                          </a>
                                      </td>
                                  </tr>

                                  <!-- Inquiry 5 -->
                                  <tr>
                                      <td>5</td>

                                      <td>
                                          <span class="st-inquiry-name">
                                              Kasun Silva
                                          </span>
                                      </td>

                                      <td>kasun@example.com</td>

                                      <td>Maintenance</td>

                                      <td>
                                          <span class="st-inquiry-status new">
                                              New
                                          </span>
                                      </td>

                                      <td>2026-12-17</td>

                                      <td class="text-center">
                                          <a href="./inquiries/view?id=5"
                                            class="st-inquiry-action"
                                            title="View Inquiry">
                                              <i class="ti ti-eye"></i>
                                          </a>
                                      </td>
                                  </tr>

                              </tbody>

                          </table>

                      </div>

                  </div>

              </div>


              <!-- =================================
                  RECENT ACTIVITY
              ================================== -->

              <div class="col-xl-5 col-lg-5">

                  <div class="st-recent-card st-demo-loading h-100">

                      <!-- Card Header -->
                      <div class="st-recent-header">

                          <h6 class="st-recent-title">
                              Recent Activity
                          </h6>

                          <!-- <a href="./activities" class="st-view-all">
                              View All
                              <i class="ti ti-arrow-up-right"></i>
                          </a> -->

                      </div>


                      <!-- Activity List -->
                      <div class="st-activity-list">


                          <!-- Activity 1 -->
                          <div class="st-activity-item">

                              <div class="st-activity-icon inquiry">
                                  <i class="ti ti-message-2"></i>
                              </div>

                              <div class="st-activity-content">

                                  <div class="st-activity-description">
                                      New inquiry received from
                                      <strong>Sarah Perera</strong>
                                  </div>

                                  <div class="st-activity-subtitle">
                                      Web Development Service
                                  </div>

                              </div>

                              <span class="st-activity-time">
                                  2 hours ago
                              </span>

                          </div>


                          <!-- Activity 2 -->
                          <div class="st-activity-item">

                              <div class="st-activity-icon blog">
                                  <i class="ti ti-file-text"></i>
                              </div>

                              <div class="st-activity-content">

                                  <div class="st-activity-description">
                                      Blog post
                                      <strong>"The Future of Web Development"</strong>
                                      published
                                  </div>

                              </div>

                              <span class="st-activity-time">
                                  4 hours ago
                              </span>

                          </div>


                          <!-- Activity 3 -->
                          <div class="st-activity-item">

                              <div class="st-activity-icon product">
                                  <i class="ti ti-package"></i>
                              </div>

                              <div class="st-activity-content">

                                  <div class="st-activity-description">
                                      Product
                                      <strong>"Smart POS System"</strong>
                                      updated
                                  </div>

                              </div>

                              <span class="st-activity-time">
                                  6 hours ago
                              </span>

                          </div>


                          <!-- Activity 4 -->
                          <div class="st-activity-item">

                              <div class="st-activity-icon user">
                                  <i class="ti ti-user-plus"></i>
                              </div>

                              <div class="st-activity-content">

                                  <div class="st-activity-description">
                                      New user (Staff) added -
                                      <strong>Ahmed Raza</strong>
                                  </div>

                              </div>

                              <span class="st-activity-time">
                                  Yesterday
                              </span>

                          </div>


                          <!-- Activity 5 -->
                          <div class="st-activity-item">

                              <div class="st-activity-icon settings">
                                  <i class="ti ti-settings"></i>
                              </div>

                              <div class="st-activity-content">

                                  <div class="st-activity-description">
                                      <strong>Website settings</strong>
                                      updated
                                  </div>

                              </div>

                              <span class="st-activity-time">
                                  Yesterday
                              </span>

                          </div>


                      </div>

                  </div>

              </div>

          </div>

      </section>

      <!-- END RECENT INQUIRIES & ACTIVITY -->




      <?php 
      include_once __DIR__."/Includes/footer.php";
      ?>  
      <script src="./lib/apexcharts/apexcharts.min.js"></script>
      <script src="./assets/jquery/home.js"></script>
      <script src="./assets/jquery/dashboard-loading.js"></script>
    </div><!-- main -->


    

  </body>
</html>
