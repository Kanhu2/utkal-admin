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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM policy_documents");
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
  <title>Others (Policy Documents etc.) - Utkal University</title>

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
            <h2 id="pageTitle">Others (Policy Documents etc.)</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Conference Proceedings report...')">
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
                <input type="text" class="search-input" id="searchPolicyDocuments" placeholder="Search policy documents...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="policyDocumentsTable">
                <thead>
                  <tr>
                    <th>Name of Author/Contributer</th>
                    <th>Name of Co-Authors</th>
                    <th>Title of the Policy Book</th>
                    <th>Name of the Institution</th>
                    <th>Year of Publication</th>
                    <th>ISBN No.</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM policy_documents ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['author_contributor']); ?></td>
                        <td><?php echo htmlspecialchars($row['co_authors']); ?></td>
                        <td><?php echo htmlspecialchars($row['policy_book_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['institution_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['publication_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['isbn']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Others (Policy Documents etc.)
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addPolicyDocumentsForm" method="POST" enctype="multipart/form-data">

              <input type="hidden" name="edit_id" id="edit_id">

              <input type="hidden" id="old_file" name="old_file">

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="authorName">Name of the Author/Contributer <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="authorName" name="authorName"
                    placeholder="Enter author name">
                  <span class="error-msg" id="error_authorName"></span>
                </div>
                <div class="form-group col-6">
                  <label for="coAuthorsName">Name of Co-Authors <span
                      class="required-star">*</span></label>
                  <textarea class="form-control" id="coAuthorsName" name="coAuthorsName" rows="2"
                    placeholder="Enter co-authors names (separated by commas)"></textarea>
                  <span class="error-msg" id="error_coAuthorsName"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="policyBook">Title of the Policy Book <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="policyBook" name="policyBook"
                    placeholder="Enter policy book title">
                  <span class="error-msg" id="error_policyBook"></span>
                </div>
                <div class="form-group col-4">
                  <label for="instituteName">Name of the Institution <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="instituteName" name="instituteName"
                    placeholder="Enter institution name">
                  <span class="error-msg" id="error_instituteName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="publicationYear">Year of publication <span class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="publicationYear"
                    name="publicationYear" placeholder="Enter year of publication">
                  <span class="error-msg" id="error_publicationYear"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="isbnNo">ISBN IF ANY <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="isbnNo" name="isbnNo"
                    placeholder="Enter ISBN/ISSN number">
                  <span class="error-msg" id="error_isbnNo"></span>
                </div>
                <div class="form-group col-4">
                  <label for="volumeNo">VOLUME No<span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="volumeNo" name="volumeNo"
                    placeholder="Enter volume number">
                  <span class="error-msg" id="error_volumeNo"></span>
                </div>
                <div class="form-group col-4">
                  <label for="version">VERSION <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="version" name="version"
                    placeholder="Enter version">
                  <span class="error-msg" id="error_version"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label>
                    Whether at the time of publication affiliating institutions was same
                    <span class="required-star">*</span>
                  </label>

                  <div class="mt-2">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio"
                        name="sameAffiliation" id="sameAffiliationYes"
                        value="Yes">
                      <label class="form-check-label" for="sameAffiliationYes">
                        Yes
                      </label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio"
                        name="sameAffiliation" id="sameAffiliationNo"
                        value="No">
                      <label class="form-check-label" for="sameAffiliationNo">
                        No
                      </label>
                    </div>
                  </div>

                  <span class="error-msg" id="error_sameAffiliation"></span>
                </div>

                <div class="form-group col-6">
                  <label for="publisherName">Name of the publisher <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="publisherName" name="publisherName"
                    placeholder="Enter publisher name">
                  <span class="error-msg" id="error_publisherName"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="addressOfPublisher">Address of Publisher <span class="required-star">*</span></label>
                  <textarea class="form-control" id="addressOfPublisher" name="addressOfPublisher" rows="2"
                    placeholder="Enter address of publisher"></textarea>
                  <span class="error-msg" id="error_addressOfPublisher"></span>
                </div>

                <div class="form-group col-6">
                  <label for="referredLink">Referred Link <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="referredLink" name="referredLink"
                    placeholder="Enter referred link">
                  <span class="error-msg" id="error_referredLink"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-12">
                  <span class="upload-label">UPLOAD FILE IF ANY <span class="required-star">*</span></span>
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
                <button type="submit" class="btn-save" name="savePolicyDocuments" id="savePolicyDocuments">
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
          action: 'view_policy_documents',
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
            $('#savePolicyDocuments').html('<i class="fa-regular fa-floppy-disk"></i> Update Record');

            // Store ID
            $('#edit_id').val(data.id);

            // Fill form
            $('#authorName').val(data.author_contributor);
            $('#coAuthorsName').val(data.co_authors);
            $('#policyBook').val(data.policy_book_title);
            $('#instituteName').val(data.institution_name);
            $('#publicationYear').val(data.publication_year);
            $('#isbnNo').val(data.isbn);
            $('#volumeNo').val(data.volume_no);
            $('#version').val(data.version);
            $('input[name="sameAffiliation"][value="' + data.same_affiliating_institution, +'"]')
              .prop('checked', true);
            $('#publisherName').val(data.publisher_name);
            $('#addressOfPublisher').val(data.publisher_address);
            $('#referredLink').val(data.referred_link);

            $('#old_file').val(data.upload_file);

            if (data.upload_file) {

              $('#existingFile').html(`
                <a href="uploads/policy_documents/${data.upload_file}"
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
          formData.append('action', 'delete_policy_documents');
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