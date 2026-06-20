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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM project_consultancy");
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
  <title>Project or Consultancy - Utkal University</title>

  <!-- FontAwesome for Premium Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="style.css">

  <style>
    .modal-body label {
      color: #0d6efd;
      font-size: 14px;
      margin-bottom: 4px;
    }

    .modal-body div[id^="view_"] {
      background: #f8f9fa;
      padding: 8px 12px;
      border-radius: 6px;
      min-height: 42px;
      border: 1px solid #dee2e6;
    }
  </style>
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
            <h2 id="pageTitle">Project or Consultancy</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Project or Consultancy report...')">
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
                <input type="text" class="search-input" id="searchProjects" placeholder="Search projects...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="projectsTable">
                <thead>
                  <tr>
                    <th>Project Title</th>
                    <th>PI / Consultant</th>
                    <th>Funding Agency</th>
                    <th>Type</th>
                    <th>Award Year</th>
                    <th>Status</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM project_consultancy ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['scheme_project_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['principal_investigator']); ?></td>
                        <td><?php echo htmlspecialchars($row['funding_agency']); ?></td>
                        <td><?php echo htmlspecialchars($row['agency_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['award_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['project_status']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Project or Consultancy
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addProjectConsultancyForm" method="POST" enctype="multipart/form-data">

              <input type="hidden" name="edit_id" id="edit_id">

              <input type="hidden" id="old_file" name="old_file">

              <!-- Row 1: Scheme Name & PI Name -->
              <div class="form-row">
                <div class="form-group col-4">
                  <label for="schemeName">Name of the Scheme / Project / Endowments / Chairs / Consultancy <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="schemeName" name="schemeName"
                    placeholder="Enter scheme / project / consultancy name">
                  <span class="error-msg" id="error_schemeName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="principalInvestigatorName">Name of the Principal Investigator / Teacher consultant <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="principalInvestigatorName" name="principalInvestigatorName"
                    placeholder="Enter principal investigator / teacher consultant name">
                  <span class="error-msg" id="error_principalInvestigatorName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="department">University Department <span class="required-star">*</span></label>
                  <select class="form-control" id="department" name="department">
                    <option value="">Select department</option>
                    <option value="Computer Science">Computer Science & Applications</option>
                    <option value="Physics">Physics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Biotechnology">Biotechnology</option>
                  </select>
                  <span class="error-msg" id="error_department"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="coInvestigators">Co Investigators / Co-consultant (if applicable)</label>
                  <textarea class="form-control" id="coInvestigators" name="coInvestigators" rows="2"
                    placeholder="Enter co-investigators / co-consultants names (separated by commas)"></textarea>
                  <span class="error-msg" id="error_coInvestigators"></span>
                </div>
                <div class="form-group col-4">
                  <label for="coInstitutions">University Departments or Co Institutions</label>
                  <textarea class="form-control" id="coInstitutions" name="coInstitutions" rows="2"
                    placeholder="Enter co-institutions or departments (separated by commas)"></textarea>
                  <span class="error-msg" id="error_coInstitutions"></span>
                </div>
                <div class="form-group col-4">
                  <label for="fundingAgency">Name of the Funding agency <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="fundingAgency" name="fundingAgency"
                    placeholder="Enter funding agency">
                  <span class="error-msg" id="error_fundingAgency"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="fundingType">Type (Government / Non-Government) <span
                      class="required-star">*</span></label>
                  <select class="form-control" id="fundingType" name="fundingType">
                    <option value="">Select type</option>
                    <option value="Government">Government</option>
                    <option value="Non-Government">Non-Government</option>
                  </select>
                  <span class="error-msg" id="error_fundingType"></span>
                </div>
                <div class="form-group col-4">
                  <label for="awardYear">Year of Award <span class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="awardYear"
                    name="awardYear" placeholder="Enter year of publication">
                  <span class="error-msg" id="error_awardYear"></span>
                </div>
                <div class="form-group col-4">
                  <label for="fundsProvided">Funds provided <span class="required-star">*</span></label>
                  <div class="input-group">
                    <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="fundsProvided" name="fundsProvided"
                      placeholder="Enter amount">
                    <!-- <span class="input-group-addon">INR Lakhs</span> -->
                  </div>
                  <span class="error-msg" id="error_fundsProvided"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="projectDuration">Duration of the project <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="projectDuration" name="projectDuration"
                    placeholder="Enter duration (e.g. 2 Years, 6 Months)">
                  <span class="error-msg" id="error_projectDuration"></span>
                </div>
                <div class="form-group col-6">
                  <label for="projectStatus">STATUS OF THE PROJECT <span class="required-star">*</span></label>
                  <select class="form-control" id="projectStatus" name="projectStatus">
                    <option value="">Select status</option>
                    <option value="Apply">APPLY</option>
                    <option value="Active">ACTIVE</option>
                    <option value="Complete">COMPLETE</option>
                  </select>
                  <span class="error-msg" id="error_projectStatus"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-12">
                  <span class="upload-label">UPLOAD FILE <span class="required-star">*</span></span>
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

              <div id="existingFile" class="mt-2"></div>

              <!-- Form Actions Footer -->
              <div class="form-actions">
                <button type="button" class="btn-cancel" id="cancelFormBtn">Cancel</button>
                <button type="submit" class="btn-save" name="saveProjectConsultancy" id="saveProjectConsultancy">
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

  <div class="modal fade" id="viewProjectModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Project / Consultancy Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="container-fluid">

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Project Name</strong></label>
                <div id="view_scheme_project_name"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Principal Investigator</strong></label>
                <div id="view_principal_investigator"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Department</strong></label>
                <div id="view_university_department"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Co-Investigators</strong></label>
                <div id="view_co_investigators"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Co-Institutions</strong></label>
                <div id="view_co_institutions"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Funding Agency</strong></label>
                <div id="view_funding_agency"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Agency Type</strong></label>
                <div id="view_agency_type"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Award Year</strong></label>
                <div id="view_award_year"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Funds Provided</strong></label>
                <div id="view_funds_lakhs"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Project Duration</strong></label>
                <div id="view_project_duration"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Project Status</strong></label>
                <div id="view_project_status"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Created At</strong></label>
                <div id="view_created_at"></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <label><strong>Uploaded File</strong></label>
                <div id="view_upload_file"></div>
              </div>
            </div>

          </div>
        </div>

      </div>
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
    $(document).on('click', '.btn-view', function() {

      let id = $(this).data('id');

      $.ajax({
        url: 'actionForm.php',
        type: 'POST',
        dataType: 'json',
        data: {
          action: 'view_project_consultancy',
          id: id
        },
        success: function(res) {

          if (res.success) {

            let data = res.data;

            $('#view_scheme_project_name').text(data.scheme_project_name);
            $('#view_principal_investigator').text(data.principal_investigator);
            $('#view_university_department').text(data.university_department);
            $('#view_co_investigators').text(data.co_investigators);
            $('#view_co_institutions').text(data.co_institutions);
            $('#view_funding_agency').text(data.funding_agency);
            $('#view_agency_type').text(data.agency_type);
            $('#view_award_year').text(data.award_year);
            $('#view_funds_lakhs').text(data.funds_lakhs);
            $('#view_project_duration').text(data.project_duration);
            $('#view_project_status').text(data.project_status);

            if (data.upload_file) {
              $('#view_upload_file').html(
                `<a href="uploads/project_consultancy/${data.upload_file}" target="_blank" class="text-decoration-none text-black">
                            <i class="fa fa-eye"></i> View File
                        </a>`
              );
            } else {
              $('#view_upload_file').html('No File');
            }

            $('#view_created_at').text(data.created_at);

            new bootstrap.Modal(
              document.getElementById('viewProjectModal')
            ).show();
          }
        }
      });

    });
  </script>

  <script>
    $(document).on('click', '.btn-edit', function() {

      $('#backToProjectsBtn').hide();

      let id = $(this).data('id');

      $.ajax({
        url: 'actionForm.php',
        type: 'POST',
        dataType: 'json',
        data: {
          action: 'view_project_consultancy',
          id: id
        },
        success: function(res) {

          if (res.success) {

            let data = res.data;

            // Show form
            $('#listViewContainer').hide();
            $('#formViewContainer').show();

            // Change title & button text
            $('#formViewContainer h2').text('Edit Record');
            $('#saveProjectConsultancy').html('<i class="fa-regular fa-floppy-disk"></i> Update Record');

            // Store ID
            $('#edit_id').val(data.id);

            // Fill form
            $('#schemeName').val(data.scheme_project_name);
            $('#principalInvestigatorName').val(data.principal_investigator);
            $('#department').val(data.university_department);
            $('#coInvestigators').val(data.co_investigators);
            $('#coInstitutions').val(data.co_institutions);
            $('#fundingAgency').val(data.funding_agency);
            $('#fundingType').val(data.agency_type);
            $('#awardYear').val(data.award_year);
            $('#fundsProvided').val(data.funds_lakhs);
            $('#projectDuration').val(data.project_duration);
            $('#projectStatus').val(data.project_status);

            $('#old_file').val(data.upload_file);

            if (data.upload_file) {

              $('#existingFile').html(`
                <a href="uploads/project_consultancy/${data.upload_file}"
                  target="_blank"
                  class="btn btn-sm btn-primary">
                  <i class="fa fa-eye"></i> View Existing File
                </a>
              `);

            } else {

              $('#existingFile').html('');

            }

          } else {

            Swal.fire(
              'Error',
              res.message,
              'error'
            );

          }

        }
      });

    });
  </script>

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
          formData.append('action', 'delete_project_consultancy');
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