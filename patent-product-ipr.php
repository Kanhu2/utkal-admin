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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM patent_ipr");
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
  <title>Patent Product IPR - Utkal University</title>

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
            <h2 id="pageTitle">Patent Product IPR</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Parent Product IPR report...')">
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
                <input type="text" class="search-input" id="searchParentProduct" placeholder="Search parent products...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="parentProductsTable">
                <thead>
                  <tr>
                    <th>Name of Contributer</th>
                    <th>Institutional Affilation</th>
                    <th>Patent Number</th>
                    <th>Title of the patent</th>
                    <th>Year of Award / publish of patent</th>
                    <th>IPR Type</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM patent_ipr ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['contributors']); ?></td>
                        <td><?php echo htmlspecialchars($row['institutional_affiliation']); ?></td>
                        <td><?php echo htmlspecialchars($row['patent_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['patent_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['award_publish_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['ipr_type']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Patent Product IPR
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addPatentProductForm" method="POST" enctype="multipart/form-data">

              <input type="hidden" name="edit_id" id="edit_id">

              <input type="hidden" id="old_file" name="old_file">

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="contributerName">Name of the Contributer <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="contributerName" name="contributerName"
                    placeholder="Enter contributer name">
                  <span class="error-msg" id="error_contributerName"></span>
                </div>
                <div class="form-group col-6">
                  <label for="institutionalAffiliation">Institutional Affilation <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="institutionalAffiliation" name="institutionalAffiliation"
                    placeholder="Enter institutional affiliation">
                  <span class="error-msg" id="error_institutionalAffiliation"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="iprType">Type of IPR <span class="required-star">*</span></label>
                  <select class="form-control" id="iprType" name="iprType">
                    <option value="">Select IPR type</option>
                    <option value="Patent">Patent</option>
                    <option value="Copyrights">Copyrights</option>
                    <option value="Product">Product</option>
                    <option value="Trademark">Trademark</option>
                    <option value="Other">Other</option>
                  </select>
                  <span class="error-msg" id="error_iprType"></span>
                </div>
                <div class="form-group col-6">
                  <label for="patentNumber">Patent Number <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="patentNumber" name="patentNumber"
                    placeholder="Enter patent number">
                  <span class="error-msg" id="error_patentNumber"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="patentTitle">Title of the patent <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="patentTitle" name="patentTitle"
                    placeholder="Enter patent title">
                  <span class="error-msg" id="error_patentTitle"></span>
                </div>
                <div class="form-group col-6">
                  <label for="patentLocation">Indian/Outside <span
                      class="required-star">*</span></label>
                  <select class="form-control" id="patentLocation" name="patentLocation">
                    <option value="">Select Patent Location</option>
                    <option value="Indian">Indian</option>
                    <option value="Outside">Outside</option>
                  </select>
                  <span class="error-msg" id="error_patentLocation"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="publishYear">Year of Award / publish of patent <span class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="publishYear"
                    name="publishYear" placeholder="Enter year of publication">
                  <span class="error-msg" id="error_publishYear"></span>
                </div>

                <div class="form-group col-6">
                  <label for="appref">Application Reference <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="appref" name="appref"
                    placeholder="Enter application reference">
                  <span class="error-msg" id="error_appref"></span>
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
                <button type="submit" class="btn-save" name="savePatentProduct" id="savePatentProduct">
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
    $(document).on('click', '.btn-edit', function() {

      $('#backToProjectsBtn').hide();

      let id = $(this).data('id');

      $.ajax({
        url: 'actionForm.php',
        type: 'POST',
        dataType: 'json',
        data: {
          action: 'view_patent_product',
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
            $('#savePatentProduct').html('<i class="fa-regular fa-floppy-disk"></i> Update Record');

            // Store ID
            $('#edit_id').val(data.id);

            // Fill form
            $('#contributerName').val(data.contributors);
            $('#institutionalAffiliation').val(data.institutional_affiliation);
            $('#iprType').val(data.ipr_type);
            $('#patentNumber').val(data.patent_number);
            $('#patentTitle').val(data.patent_title);
            $('#patentLocation').val(data.patent_location);
            $('#publishYear').val(data.award_publish_year);
            $('#appref').val(data.application_reference);

            $('#old_file').val(data.upload_file);

            if (data.upload_file) {

              $('#existingFile').html(`
                <a href="uploads/patent_ipr/${data.upload_file}"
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
          formData.append('action', 'delete_patent_product');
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