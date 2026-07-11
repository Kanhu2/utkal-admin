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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM journal_publications");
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
  <title>Publications (Journal) - Utkal University</title>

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
            <h2 id="pageTitle">Publications Journal</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Publication-Journal report...')">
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
                <input type="text" class="search-input" id="searchPublications" placeholder="Search publications...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="publicationsTable">
                <thead>
                  <tr>
                    <th>Paper Title</th>
                    <th>Name of Author</th>
                    <th>Department</th>
                    <th>Name of Journal</th>
                    <th>Year of Publication</th>
                    <th>Publication Type</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM journal_publications ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['paper_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['author_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['journal_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['publication_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['publication_type']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Publication-Journal
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addPublicationJournalForm" method="POST" enctype="multipart/form-data">

              <input type="hidden" name="edit_id" id="edit_id">

              <input type="hidden" id="old_print_copy" name="old_print_copy">
              <input type="hidden" id="old_file" name="old_file">

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="paperName">Title of paper <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="paperName" name="paperName"
                    placeholder="Enter paper title">
                  <span class="error-msg" id="error_paperName"></span>
                </div>
                <div class="form-group col-6">
                  <label for="authorName">Name of the author <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="authorName" name="authorName"
                    placeholder="Enter author name">
                  <span class="error-msg" id="error_authorName"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="department">Department of the teacher <span class="required-star">*</span></label>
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
                  <label for="journalName">Name of journal <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="journalName" name="journalName"
                    placeholder="Enter journal name">
                  <span class="error-msg" id="error_journalName"></span>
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
                  <label for="issnNo">ISSN No. <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="issnNo" name="issnNo"
                    placeholder="Enter ISSN number">
                  <span class="error-msg" id="error_issnNo"></span>
                </div>
                <div class="form-group col-4">
                  <label for="volumeNo">VOLUME No<span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="volumeNo" name="volumeNo"
                    placeholder="Enter volume number">
                  <span class="error-msg" id="error_volumeNo"></span>
                </div>
                <div class="form-group col-4">
                  <label for="issueNo">ISSUE NO <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="issueNo" name="issueNo"
                    placeholder="Enter issue number">
                  <span class="error-msg" id="error_issueNo"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="pageFrom">PAGE FROM <span class="required-star">*</span></label>
                  <div class="input-group">
                    <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="pageFrom" name="pageFrom"
                      placeholder="Enter starting page">
                  </div>
                  <span class="error-msg" id="error_pageFrom"></span>
                </div>
                <div class="form-group col-4">
                  <label for="pageTo">PAGE TO <span class="required-star">*</span></label>
                  <div class="input-group">
                    <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control" id="pageTo" name="pageTo"
                      placeholder="Enter ending page">
                  </div>
                  <span class="error-msg" id="error_pageTo"></span>
                </div>
                <div class="form-group col-4">
                  <label for="orchidId">ORCHID ID <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="orchidId" name="orchidId"
                    placeholder="Enter ORCHID ID">
                  <span class="error-msg" id="error_orchidId"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="type">TYPE <span class="required-star">*</span></label>
                  <select class="form-control" id="type" name="type">
                    <option value="">Select type</option>
                    <option value="National">NATIONAL</option>
                    <option value="International">INTERNATIONAL</option>
                    <option value="State">STATE</option>
                    <option value="Other">OTHER</option>
                  </select>
                  <span class="error-msg" id="error_type"></span>
                </div>

                <div class="form-group col-4">
                  <label for="index">INDEX <span class="required-star">*</span></label>
                  <select class="form-control" id="index" name="index">
                    <option value="">Select index</option>
                    <option value="UGC Care list">UGC Care list</option>
                    <option value="Scopus">Scopus</option>
                    <option value="Web of Science">Web of Science</option>
                    <option value="Other">Other</option>
                  </select>
                  <span class="error-msg" id="error_index"></span>
                </div>

                <div class="form-group col-4">
                  <span class="upload-label">PRINT COPY/E-COPY <span class="required-star">*</span></span>
                  <div class="upload-zone upload-e-copy" onclick="document.getElementById('uploadECopy').click();">
                    <input type="file" id="uploadECopy" name="uploadECopy" style="display: none;">
                    <div class="upload-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div class="upload-text-container">
                      <span class="upload-text"><span class="upload-link">Click to upload</span> or drag and drop</span>
                      <span class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)</span>
                    </div>
                  </div>
                  <span class="error-msg" id="error_uploadECopy"></span>

                  <div id="existingPrintCopy" class="mt-2"></div>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-6">
                  <label for="websiteLink">Link to website of the Journal <span class="required-star">*</span></label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="websiteLink" name="websiteLink"
                      placeholder="Enter website link">
                  </div>
                  <span class="error-msg" id="error_websiteLink"></span>
                </div>
                <div class="form-group col-6">
                  <label for="articleLink">Link to article/paper /abstract of the article <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="articleLink" name="articleLink"
                    placeholder="Enter link to article / paper / abstract">
                  <span class="error-msg" id="error_articleLink"></span>
                </div>
              </div>

              <!-- Row 6: Upload File -->
              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-12">
                  <span class="upload-label">UPLOAD FILE <span class="required-star">*</span></span>
                  <div class="upload-zone upload-file-zone" onclick="document.getElementById('uploadFile').click();">
                    <input type="file" id="uploadFile" name="uploadFile" style="display: none;">
                    <div class="upload-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div class="upload-text-container">
                      <span class="upload-text"><span class="upload-link">Click to upload</span> or drag and drop</span>
                      <span class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)</span>
                    </div>
                  </div>
                  <span class="error-msg" id="error_uploadFile"></span>
                </div>
              </div>

              <div id="existingFile" class="mt-2"></div>

              <!-- Form Actions Footer -->
              <div class="form-actions">
                <button type="button" class="btn-cancel" id="cancelFormBtn">Cancel</button>
                <button type="submit" class="btn-save" name="savePublicationJournal" id="savePublicationJournal">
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
                <label><strong>Title of Paper</strong></label>
                <div id="view_paper_title"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Author Name</strong></label>
                <div id="view_author_name"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Department</strong></label>
                <div id="view_department"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Journal Name</strong></label>
                <div id="view_journal_name"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Publication Year</strong></label>
                <div id="view_publication_year"></div>
              </div>

              <div class="col-md-4">
                <label><strong>ISSN NO.</strong></label>
                <div id="view_issn_no"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Volume NO.</strong></label>
                <div id="view_vol_no"></div>
              </div>

              <div class="col-md-4">
                <label><strong>ISSUE NO.</strong></label>
                <div id="view_issue_no"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Page From</strong></label>
                <div id="view_page_from"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Page To</strong></label>
                <div id="view_page_to"></div>
              </div>

              <div class="col-md-4">
                <label><strong>ORCHID ID</strong></label>
                <div id="view_orchid_id"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Publication Type</strong></label>
                <div id="view_publication_type"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Journal Index</strong></label>
                <div id="view_journal_index"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Journal Website Link</strong></label>
                <div id="view_journal_website_link"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Article Link</strong></label>
                <div id="view_article_link"></div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-4">
                <label><strong>Print Copy</strong></label>
                <div id="view_print_copy"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Upload File</strong></label>
                <div id="view_upload_file"></div>
              </div>

              <div class="col-md-4">
                <label><strong>Created Date</strong></label>
                <div id="view_created_at"></div>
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
          action: 'view_publication_journal',
          id: id
        },
        success: function(res) {

          if (res.success) {

            let data = res.data;

            $('#view_paper_title').text(data.paper_title);
            $('#view_author_name').text(data.author_name);
            $('#view_department').text(data.department);
            $('#view_journal_name').text(data.journal_name);
            $('#view_publication_year').text(data.publication_year);
            $('#view_issn_no').text(data.issn_no);
            $('#view_vol_no').text(data.vol_no);
            $('#view_issue_no').text(data.issue_no);
            $('#view_page_from').text(data.page_from);
            $('#view_page_to').text(data.page_to);
            $('#view_orchid_id').text(data.orchid_id);
            $('#view_publication_type').text(data.publication_type);
            $('#view_journal_index').text(data.journal_index);
            $('#view_journal_website_link').text(data.journal_website_link);
            $('#view_article_link').text(data.article_link);

            if (data.print_copy) {
              $('#view_print_copy').html(
                `<a href="uploads/publication_journal/e-copy/${data.print_copy}" target="_blank" class="text-decoration-none text-black">
                            <i class="fa fa-eye"></i> View File
                        </a>`
              );
            } else {
              $('#view_print_copy').html('No E-Copy / Print Copy');
            }

            if (data.upload_file) {
              $('#view_upload_file').html(
                `<a href="uploads/publication_journal/${data.upload_file}" target="_blank" class="text-decoration-none text-black">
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
          action: 'view_publication_journal',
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
            $('#savePublicationJournal').html('<i class="fa-regular fa-floppy-disk"></i> Update Record');

            // Store ID
            $('#edit_id').val(data.id);

            // Fill form
            $('#paperName').val(data.paper_title);
            $('#authorName').val(data.author_name);
            $('#department').val(data.department);
            $('#journalName').val(data.journal_name);
            $('#publicationYear').val(data.publication_year);
            $('#issnNo').val(data.issn_no);
            $('#volumeNo').val(data.vol_no);
            $('#issueNo').val(data.issue_no);
            $('#pageFrom').val(data.page_from);
            $('#pageTo').val(data.page_to);
            $('#orchidId').val(data.orchid_id);
            $('#type').val(data.publication_type);
            $('#index').val(data.journal_index);
            $('#websiteLink').val(data.journal_website_link);
            $('#articleLink').val(data.article_link);

            $('#old_print_copy').val(data.print_copy);

            if (data.print_copy) {
              $('#existingPrintCopy').html(`
                <a href="uploads/publication_journal/e-copy/${data.print_copy}"
                  target="_blank"
                  class="btn btn-sm btn-primary">
                  <i class="fa fa-eye"></i> View Existing e-copy
                </a>
              `);
            } else {
              $('#existingPrintCopy').html('');
            }

            $('#old_file').val(data.upload_file);

            if (data.upload_file) {
              $('#existingFile').html(`
                <a href="uploads/publication_journal/${data.upload_file}"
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
          formData.append('action', 'delete_publication_journal');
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