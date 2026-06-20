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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM student_exchange");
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
  <title>Research Collaborations St u Ex - Utkal University</title>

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
            <h2 id="pageTitle">Research Collaborations St u Ex</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Research Collaborations report...')">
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
                <input type="text" class="search-input" id="searchCollaborations" placeholder="Search research collaborations records...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="researchCollaborationsExTable">
                <thead>
                  <tr>
                    <th>Exchange ID</th>
                    <th>Flagship Programme</th>
                    <th>Partner Institution</th>
                    <th>Event Title</th>
                    <th>Academic Year</th>
                    <th>Status of exchange programme</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM student_exchange ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['exchange_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['flagship_programme']); ?></td>
                        <td><?php echo htmlspecialchars($row['partner_institution']); ?></td>
                        <td><?php echo htmlspecialchars($row['event_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['academic_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['exchange_status']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Research Collaborations St u Ex
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addResearchCollaborationsExForm" method="POST" enctype="multipart/form-data">

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="exchangeId">Exchange ID <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="exchangeId" name="exchangeId"
                    placeholder="Enter exchange ID">
                  <span class="error-msg" id="error_exchangeId"></span>
                </div>
                <div class="form-group col-4">
                  <label for="academicYear">Academic Year <span
                      class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="academicYear" name="academicYear" placeholder="Enter academic year">
                  <span class="error-msg" id="error_academicYear"></span>
                </div>
                <div class="form-group col-4">
                  <label for="directions">Directions <span class="required-star">*</span></label>
                  <select class="form-control" id="directions" name="directions">
                    <option value="">Select direction</option>
                    <option value="Inbound">Inbound</option>
                    <option value="Outbound">Outbound</option>
                  </select>
                  <span class="error-msg" id="error_directions"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="flagshipProgramme">Flagship Programme <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="flagshipProgramme"
                    name="flagshipProgramme" placeholder="Enter flagship programme">
                  <span class="error-msg" id="error_flagshipProgramme"></span>
                </div>
                <div class="form-group col-4">
                  <label for="institution">Partner Institution <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="institution" name="institution"
                    placeholder="Enter partner institution">
                  <span class="error-msg" id="error_institution"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventTitle">Event Title <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="eventTitle" name="eventTitle"
                    placeholder="Enter event title">
                  <span class="error-msg" id="error_eventTitle"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="noOfStuEx">Number of Students Exchange <span class="required-star">*</span></label>
                  <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="noOfStuEx" name="noOfStuEx" placeholder="Enter number of students exchange">
                  <span class="error-msg" id="error_noOfStuEx"></span>
                </div>
                <div class="form-group col-4">
                  <label for="startDate">Start Date <span
                      class="required-star">*</span></label>
                  <input type="date" class="form-control" id="startDate" name="startDate"
                    placeholder="Enter start date">
                  <span class="error-msg" id="error_startDate"></span>
                </div>
                <div class="form-group col-4">
                  <label for="endDate">End Date <span
                      class="required-star">*</span></label>
                  <input type="date" class="form-control" id="endDate" name="endDate"
                    placeholder="Enter end date">
                  <span class="error-msg" id="error_endDate"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="studentName">Student Name <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="studentName" name="studentName"
                    placeholder="Enter student name">
                  <span class="error-msg" id="error_studentName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="startDate">Department <span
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
                  <label for="contactInfo">Contact Info <span
                      class="required-star">*</span></label>
                  <textarea class="form-control" id="contactInfo" name="contactInfo" rows="3"
                    placeholder="Enter contact information"></textarea>
                  <span class="error-msg" id="error_contactInfo"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-4">
                  <span class="upload-label">Learning Agreement Document <span class="required-star">*</span></span>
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

                <div class="form-group col-4">
                  <label for="scholarshipAlloc">Scholarship/Stipend Allocated <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="scholarshipAlloc" name="scholarshipAlloc"
                    placeholder="Enter scholarship/stipend allocated">
                  <span class="error-msg" id="error_scholarshipAlloc"></span>
                </div>

                <div class="form-group col-4">
                  <label for="status">Status of the Exchange Programme <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="status" name="status"
                    placeholder="Enter status of the exchange programme">
                  <span class="error-msg" id="error_status"></span>
                </div>
              </div>

              <!-- Form Actions Footer -->
              <div class="form-actions">
                <button type="button" class="btn-cancel" id="cancelFormBtn">Cancel</button>
                <button type="submit" class="btn-save" name="saveResearchCollaborationsEx" id="saveResearchCollaborationsEx">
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
          formData.append('action', 'delete_research_collaborations_ex');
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