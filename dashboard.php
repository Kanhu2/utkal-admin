<?php
session_start();

require 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Overview - Utkal University</title>

  <!-- FontAwesome for Premium Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="layout-wrapper" id="layoutWrapper">
    <!-- Mobile overlay backdrop -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar component -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Section -->
    <div class="layout-main">
      <!-- Header component -->
      <?php include 'header.php'; ?>

      <!-- Main body content container -->
      <main class="layout-content" id="layoutContent">
        <!-- Title bar -->
        <div class="dashboard-title-bar">
          <h2 id="pageTitle">Dashboard Overview</h2>
          <div class="dashboard-actions">
            <!-- <button class="btn-secondary" id="exportBtn" onclick="alert('Exporting complete dashboard analytics report...')">
              <i class="fa-solid fa-download"></i> Export Report
            </button> -->
          </div>
        </div>

        <!-- Metric widgets grid -->
        <div class="stats-grid" id="statsGrid">
          <div class="stat-card">
            <div class="stat-icon blue">
              <i class="fa-solid fa-diagram-project"></i>
            </div>
            <div class="stat-details">
              <span class="stat-value">12</span>
              <span class="stat-label">Active Projects</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green">
              <i class="fa-solid fa-newspaper"></i>
            </div>
            <div class="stat-details">
              <span class="stat-value">84</span>
              <span class="stat-label">Journal Articles</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon purple">
              <i class="fa-solid fa-award"></i>
            </div>
            <div class="stat-details">
              <span class="stat-value">25</span>
              <span class="stat-label">Awards & Honors</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon yellow">
              <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="stat-details">
              <span class="stat-value">38</span>
              <span class="stat-label">Research Fellows</span>
            </div>
          </div>
        </div>

        <!-- Two-column interactive showcase layout -->
        <div class="dashboard-content-layout" id="dashboardContentLayout">
          <!-- Recent activity block -->
          <div class="content-card">
            <div class="card-header">
              <h3>Recent Research Updates</h3>
            </div>
            <div class="data-table-wrapper">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Title & Description</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date Published</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>AI & ML Workshop Brochure</strong><br><span style="color: #64748b; font-size: 12px;">Brochure uploaded for CSE department workshop</span></td>
                    <td>Workshop</td>
                    <td><span class="status-badge published">Published</span></td>
                    <td>Jun 04, 2026</td>
                  </tr>
                  <tr>
                    <td><strong>Lab Equipment Procurement</strong><br><span style="color: #64748b; font-size: 12px;">Procuring physics lab instruments phase II</span></td>
                    <td>Project</td>
                    <td><span class="status-badge pending">Pending</span></td>
                    <td>Jun 03, 2026</td>
                  </tr>
                  <tr>
                    <td><strong>IEEE Journal Publication on IoT</strong><br><span style="color: #64748b; font-size: 12px;">Smart Agriculture using Wireless Sensors paper accepted</span></td>
                    <td>Journal</td>
                    <td><span class="status-badge published">Published</span></td>
                    <td>Jun 02, 2026</td>
                  </tr>
                  <tr>
                    <td><strong>DST Sponsored Research Proposal</strong><br><span style="color: #64748b; font-size: 12px;">Grant submission for sustainable computing lab</span></td>
                    <td>Proposal</td>
                    <td><span class="status-badge draft">Draft</span></td>
                    <td>May 29, 2026</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Quick statistics graphical charts panel -->
          <div class="content-card">
            <div class="card-header">
              <h3>Project Progress</h3>
            </div>
            <div class="chart-bars-list">
              <div class="chart-bar-item">
                <div class="chart-bar-info">
                  <span class="chart-bar-label">Research projects completed</span>
                  <span class="chart-bar-value">80%</span>
                </div>
                <div class="chart-progress-bg">
                  <div class="chart-progress-fill" style="width: 80%;"></div>
                </div>
              </div>
              <div class="chart-bar-item">
                <div class="chart-bar-info">
                  <span class="chart-bar-label">Workshop schedules met</span>
                  <span class="chart-bar-value">95%</span>
                </div>
                <div class="chart-progress-bg">
                  <div class="chart-progress-fill" style="width: 95%; background: linear-gradient(90deg, #10b981 0%, #34d399 100%);"></div>
                </div>
              </div>
              <div class="chart-bar-item">
                <div class="chart-bar-info">
                  <span class="chart-bar-label">Publications indexed</span>
                  <span class="chart-bar-value">62%</span>
                </div>
                <div class="chart-progress-bg">
                  <div class="chart-progress-fill" style="width: 62%; background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);"></div>
                </div>
              </div>
              <div class="chart-bar-item">
                <div class="chart-bar-info">
                  <span class="chart-bar-label">ILMS library logs</span>
                  <span class="chart-bar-value">44%</span>
                </div>
                <div class="chart-progress-bg">
                  <div class="chart-progress-fill" style="width: 44%; background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <!-- Footer component -->
      <?php include 'footer.php'; ?>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JavaScript Controller -->
  <script src="script.js"></script>
</body>

</html>