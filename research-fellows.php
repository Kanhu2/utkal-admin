<?php
session_start();

require 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header("Location: index.php");
  exit;
}

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
  $page = 1;
}
$offset = ($page - 1) * $limit;
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM research_fellows");
$totalRecords = $countResult ? (int) $countResult->fetch_assoc()['total'] : 0;
$totalPages = max(1, (int) ceil($totalRecords / $limit));
if ($page > $totalPages) {
  $page = $totalPages;
  $offset = ($page - 1) * $limit;
}
$startRecord = $totalRecords > 0 ? $offset + 1 : 0;
$endRecord = min($offset + $limit, $totalRecords);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Research Fellows - Utkal University</title>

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
        <!-- List View Container -->
        <div id="listViewContainer">
          <!-- Title bar -->
          <div class="dashboard-title-bar">
            <h2 id="pageTitle">Research Fellows</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Research Fellows report...')">
                <i class="fa-solid fa-download"></i> Export Report
              </button> -->
              <button class="btn-primary" id="addRecordBtn">
                <i class="fa-solid fa-plus"></i> Add New Record
              </button>
            </div>
          </div>

          <!-- Main table and search/filter container in a single card -->
          <div class="content-card">
            <!-- Table search and filter controls -->
            <div class="table-controls">
              <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="search-input" id="searchFellowship" placeholder="Search research fellow records...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="researhFellowsTable">
                <thead>
                  <tr>
                    <th>Department</th>
                    <th>Duration of fellowship</th>
                    <th>Type of the fellowship</th>
                    <th>Granting agency</th>
                    <th>Year of enrolment</th>
                    <th>Status</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM research_fellows ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['fellowship_duration']); ?></td>
                        <td><?php echo htmlspecialchars($row['fellowship_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['granting_agency']); ?></td>
                        <td><?php echo htmlspecialchars($row['enrolment_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['present_status']); ?></td>
                        <td style="text-align: center; white-space: nowrap;">
                          <button class="action-btn btn-view" title="View" data-id="<?php echo $id; ?>"><i class="fa-regular fa-eye"></i></button>
                          <button class="action-btn btn-edit" title="Edit" data-id="<?php echo $id; ?>"><i class="fa-regular fa-pen-to-square"></i></button>
                          <button class="action-btn btn-delete" title="Delete" data-id="<?php echo $id; ?>"><i class="fa-regular fa-trash-can"></i></button>
                        </td>
                      </tr>
                  <?php
                    }
                  } else {
                    echo '<tr><td colspan="7" style="text-align:center;">No records found.</td></tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>

            <!-- Table pagination footer -->
            <div class="table-pagination">
              <div class="pagination-info" id="paginationInfo">
                Showing <?php echo $startRecord; ?> to <?php echo $endRecord; ?> of <?php echo $totalRecords; ?> records
              </div>
              <ul class="pagination-list">
                <li><a href="?page=<?php echo max(1, $page - 1); ?>" class="pagination-item <?php echo $page <= 1 ? 'disabled' : ''; ?>"><i class="fa-solid fa-chevron-left"></i></a></li>
                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                  <li><a href="?page=<?php echo $i; ?>" class="pagination-item <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a></li>
                <?php } ?>
                <li><a href="?page=<?php echo min($totalPages, $page + 1); ?>" class="pagination-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>"><i class="fa-solid fa-chevron-right"></i></a></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Add New Record Form Container -->
        <div id="formViewContainer" style="display: none;">
          <!-- Back Link -->
          <a href="#" class="back-link" id="backToProjectsBtn">
            <i class="fa-solid fa-arrow-left"></i> Back to Research Fellows
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addResearchFellowsForm" method="POST" enctype="multipart/form-data">

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="researchFellowName">Name of the Research fellow <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="researchFellowName"
                    name="researchFellowName" placeholder="Enter research fellow name">
                  <span class="error-msg" id="error_researchFellowName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="department">Department <span
                      class="required-star">*</span></label>
                  <select class="form-control" id="department" name="department">
                    <option value="">Select department</option>
                    <option value="Computer Science">Computer Science & Applications</option>
                    <option value="Physics">Physics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Biotechnology">Biotechnology</option>
                  </select>
                  <span class="error-msg" id="error_department"></span>
                </div>
                <div class="form-group col-4">
                  <label for="enrollmentYear">Year of enrolment <span
                      class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="enrollmentYear" name="enrollmentYear" placeholder="Enter year of enrolment">
                  <span class="error-msg" id="error_enrollmentYear"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="fellowshipDuration">Duration of fellowship <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="fellowshipDuration"
                    name="fellowshipDuration" placeholder="Enter fellowship duration (e.g., 1 years, 2 years)">
                  <span class="error-msg" id="error_fellowshipDuration"></span>
                </div>
                <div class="form-group col-4">
                  <label for="fellowshipType">Type of the fellowship <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="fellowshipType"
                    name="fellowshipType" placeholder="Enter type of fellowship">
                  <span class="error-msg" id="error_fellowshipType"></span>
                </div>
                <div class="form-group col-4">
                  <label for="grantingAgency">Granting agency <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="grantingAgency" name="grantingAgency"
                    placeholder="Enter granting agency">
                  <span class="error-msg" id="error_grantingAgency"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="qualifyingExam">Qualifying exam if any (NET, GATE, etc.) <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="qualifyingExam" name="qualifyingExam"
                    placeholder="Enter qualifying exam">
                  <span class="error-msg" id="error_qualifyingExam"></span>
                </div>
                <div class="form-group col-4">
                  <label for="qualifyingYear">Qualifying year <span class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="qualifyingYear" name="qualifyingYear" placeholder="Enter qualifying year">
                  <span class="error-msg" id="error_qualifyingYear"></span>
                </div>
                <div class="form-group col-4">
                  <label for="presentStatus">Present Status <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="presentStatus" name="presentStatus"
                    placeholder="Enter present status">
                  <span class="error-msg" id="error_presentStatus"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-6">
                  <label for="urlLink">URL Link <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="urlLink" name="urlLink"
                    placeholder="Enter URL link">
                  <span class="error-msg" id="error_urlLink"></span>
                </div>

                <div class="form-group col-6">
                  <span class="upload-label">Upload Documents <span class="required-star">*</span></span>
                  <div class="upload-zone" onclick="document.getElementById('fileUploadInput').click();">
                    <input type="file" id="fileUploadInput" name="fileUploadInput" style="display: none;">
                    <div class="upload-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div class="upload-text-container">
                      <span class="upload-text"><span class="upload-link">Click to upload</span> or drag and drop</span>
                      <span class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)</span>
                    </div>
                  </div>
                  <span class="error-msg" id="error_fileUploadInput"></span>
                </div>
              </div>

              <!-- Form Actions Footer -->
              <div class="form-actions">
                <button type="button" class="btn-cancel" id="cancelFormBtn">Cancel</button>
                <button type="submit" class="btn-save" name="saveResearchFellows" id="saveResearchFellows">
                  <i class="fa-regular fa-floppy-disk"></i> Save Record
                </button>
              </div>

            </form>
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="action.js"></script>

  <script>
    $(document).on('click', '.btn-delete', function() {

      let id = $(this).data('id');

      Swal.fire({
        title: 'Delete Record?',
        text: 'Are you sure you want to delete this record?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
      }).then((result) => {

        if (result.isConfirmed) {

          let formData = new FormData();
          formData.append('action', 'delete_research_fellows');
          formData.append('id', id);

          $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',

            success: function(res) {

              if (res.success) {

                Swal.fire({
                  icon: 'success',
                  title: 'Deleted!',
                  text: res.message
                }).then(() => {
                  location.reload();
                });

              } else {

                Swal.fire(
                  'Error',
                  res.message || 'Unable to delete record.',
                  'error'
                );

              }

            },
            error: function() {

              Swal.fire(
                'Error',
                'Something went wrong.',
                'error'
              );

            }
          });

        }

      });

    });
  </script>
</body>

</html>