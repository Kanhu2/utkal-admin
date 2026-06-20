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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM awards_recognitions");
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
  <title>Awards Recognitions - Utkal University</title>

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
            <h2 id="pageTitle">Awards Recognitions</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Awards Recognitions report...')">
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
                <input type="text" class="search-input" id="searchAwards" placeholder="Search awards and recognitions...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="awardsTable">
                <thead>
                  <tr>
                    <th>Title of the Award</th>
                    <th>Title of the innovation</th>
                    <th>Name of the Awardee</th>
                    <th>Category of Awardee </th>
                    <th>Date of Receipt</th>
                    <th>Award Level</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM awards_recognitions ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['award_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['innovation_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['awardee_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['awardee_category']); ?></td>
                        <td><?php echo htmlspecialchars($row['receipt_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['award_level']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i>Back to Awards Recognitions
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addAwardsForm" method="POST" enctype="multipart/form-data">

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="dateOfReceipt">Date/Year of Receipt <span
                      class="required-star">*</span></label>
                  <input type="date" class="form-control" id="dateOfReceipt" name="dateOfReceipt"
                    placeholder="Enter date/year of receipt">
                  <span class="error-msg" id="error_dateOfReceipt"></span>
                </div>
                <div class="form-group col-4">
                  <label for="awardTitle">Title of the Award <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="awardTitle" name="awardTitle"
                    placeholder="Enter award title">
                  <span class="error-msg" id="error_awardTitle"></span>
                </div>
                <div class="form-group col-4">
                  <label for="innovationTitle">Title of the innovation <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="innovationTitle" name="innovationTitle"
                    placeholder="Enter innovation title">
                  <span class="error-msg" id="error_innovationTitle"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="awardeeName">Name of the Awardee <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="awardeeName"
                    name="awardeeName" placeholder="Enter awardee name">
                  <span class="error-msg" id="error_awardeeName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="awardeeCategory">Category of Awardee <span class="required-star">*</span></label>
                  <select class="form-control" id="awardeeCategory" name="awardeeCategory">
                    <option value="">Select category</option>
                    <option value="Institution">Institution</option>
                    <option value="Teacher">Teacher</option>
                    <option value="Research Scholar">Research Scholar</option>
                    <option value="Student">Student</option>
                  </select>
                  <span class="error-msg" id="error_awardeeCategory"></span>
                </div>
                <div class="form-group col-4">
                  <label for="agencyDetails">Name of the Awarding Agency with contact details <span class="required-star">*</span></label>
                  <textarea class="form-control" id="agencyDetails" name="agencyDetails" rows="3"
                    placeholder="Enter awarding agency details"></textarea>
                  <span class="error-msg" id="error_agencyDetails"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="organizationType">Awarding Organization Type <span class="required-star">*</span></label>
                  <select class="form-control" id="organizationType" name="organizationType">
                    <option value="">Select Organization Type</option>
                    <option value="Government Body">Government Body</option>
                    <option value="Academic Institution / University">Academic Institution / University</option>
                    <option value="Professional Society / Association">Professional Society / Association</option>
                    <option value="Corporate / Industry Industry">Corporate / Industry Industry</option>
                    <option value="NGO / Trust">NGO / Trust</option>
                  </select>
                  <span class="error-msg" id="error_organizationType"></span>
                </div>
                <div class="form-group col-4">
                  <label for="awardLevel">Award Level <span class="required-star">*</span></label>
                  <select class="form-control" id="awardLevel" name="awardLevel">
                    <option value="">Select award level</option>
                    <option value="Institutional / University Level">Institutional / University Level</option>
                    <option value="State / Regional Level">State / Regional Level</option>
                    <option value="National Level">National Level</option>
                    <option value="International Level">International Level</option>
                  </select>
                  <span class="error-msg" id="error_awardLevel"></span>
                </div>
                <div class="form-group col-4">
                  <label for="awardCategory">Award Category <span
                      class="required-star">*</span></label>
                  <select class="form-control" id="awardCategory" name="awardCategory">
                    <option value="">Select category</option>
                    <option value="Research Excellence">Research Excellence</option>
                    <option value="Teaching/Pedagogy Excellence">Teaching/Pedagogy Excellence</option>
                    <option value="Research Scholar">Research Scholar</option>
                    <option value="Innovation / Patent-related">Innovation / Patent-related</option>
                    <option value="Lifetime Achievement">Lifetime Achievement</option>
                    <option value="Best Paper Award">Best Paper Award</option>
                    <option value="Fellowship / Honorary Membership">Fellowship / Honorary Membership</option>
                  </select>
                  <span class="error-msg" id="error_awardCategory"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="cashReward">Monetary Prize/Cash Reward (If applicable) <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="cashReward" name="cashReward"
                    placeholder="Enter prize amount or cash reward details">
                  <span class="error-msg" id="error_cashReward"></span>
                </div>

                <div class="form-group col-6">
                  <label for="webLink">Official Web Link (URL) <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="webLink" name="webLink"
                    placeholder="Enter official web link (URL)">
                  <span class="error-msg" id="error_webLink"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-12">
                  <span class="upload-label">Evidence/Certificate Upload <span class="required-star">*</span></span>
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
                <button type="submit" class="btn-save" name="saveAwards" id="saveAwards">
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
          formData.append('action', 'delete_awards');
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