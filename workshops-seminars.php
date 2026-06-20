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
$countResult = $mysqli->query("SELECT COUNT(*) AS total FROM workshops_seminars_conference");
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
  <title>Workshops Seminars Conference - Utkal University</title>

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
            <h2 id="pageTitle">Workshop Seminar Conference</h2>
            <div class="dashboard-actions">
              <!-- <button class="btn-secondary" onclick="alert('Exporting Workshop Seminar Conference report...')">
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
                <input type="text" class="search-input" id="searchWorkshop" placeholder="Search workshop seminar conference records...">
              </div>
              <button class="btn-filter" id="filterBtn">
                <i class="fa-solid fa-filter"></i> Filters
              </button>
            </div>

            <!-- Data table wrapper -->
            <div class="data-table-wrapper">
              <table class="custom-table" id="workshopTable">
                <thead>
                  <tr>
                    <th>Type of Event</th>
                    <th>Event Organizer</th>
                    <th>Name of the Event</th>
                    <th>Number of Participants</th>
                    <th>Year</th>
                    <th>Event Mode</th>
                    <th style="width: 130px; text-align: center;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $selectQuery = "SELECT * FROM workshops_seminars_conference ORDER BY id DESC LIMIT $limit OFFSET $offset";
                  $result = $mysqli->query($selectQuery);
                  if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $id = htmlspecialchars($row['id']);
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['event_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['event_organizer']); ?></td>
                        <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['participants_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['event_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['event_mode']); ?></td>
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
            <i class="fa-solid fa-arrow-left"></i> Back to Workshop Seminar Conference
          </a>

          <!-- Title bar -->
          <div class="dashboard-title-bar" style="margin-bottom: 24px;">
            <h2>Add New Record</h2>
          </div>

          <!-- Form Card -->
          <div class="content-card">
            <form id="addWorkshopForm" method="POST" enctype="multipart/form-data">

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="eventId">Event ID <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="eventId" name="eventId" placeholder="Enter event ID">
                  <span class="error-msg" id="error_eventId"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventYear">Event Year<span
                      class="required-star">*</span></label>
                  <input type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="eventYear" name="eventYear" placeholder="Enter event year">
                  <span class="error-msg" id="error_eventYear"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventType">Type of Event <span
                      class="required-star">*</span></label>
                  <select class="form-control" id="eventType" name="eventType">
                    <option value="">Select type of event</option>
                    <option value="Seminar">Seminar</option>
                    <option value="Conference">Conference</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Lecture Series">Lecture Series</option>
                    <option value="Others">Others</option>
                  </select>
                  <span class="error-msg" id="error_eventType"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="eventOrganizer">Event Organizer <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="eventOrganizer"
                    name="eventOrganizer" placeholder="Enter event organizer">
                  <span class="error-msg" id="error_eventOrganizer"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventName">Name of the Event <span class="required-star">*</span></label>
                  <input type="text" class="form-control" id="eventName" name="eventName"
                    placeholder="Enter name of the event">
                  <span class="error-msg" id="error_eventName"></span>
                </div>
                <div class="form-group col-4">
                  <label for="participantsNumber">Number of Participants <span class="required-star">*</span></label>
                  <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="form-control"
                    id="participantsNumber" name="participantsNumber" placeholder="Enter number of participants">
                  <span class="error-msg" id="error_participantsNumber"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="eventStartDate">Event Start Date <span class="required-star">*</span></label>
                  <input type="date" class="form-control"
                    id="eventStartDate" name="eventStartDate" placeholder="Enter event start date">
                  <span class="error-msg" id="error_eventStartDate"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventEndDate">Event End Date <span
                      class="required-star">*</span></label>
                  <input type="date" class="form-control" id="eventEndDate" name="eventEndDate"
                    placeholder="Enter event end date">
                  <span class="error-msg" id="error_eventEndDate"></span>
                </div>
                <div class="form-group col-4">
                  <label for="eventPlace">Place of Event <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="eventPlace" name="eventPlace"
                    placeholder="Enter place of event">
                  <span class="error-msg" id="error_eventPlace"></span>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-4">
                  <label for="eventMode">Mode of Event <span class="required-star">*</span></label>
                  <select class="form-control" id="eventMode" name="eventMode">
                    <option value="">Select mode of event</option>
                    <option value="Offline">Offline</option>
                    <option value="Online">Online</option>
                    <option value="Hybrid">Hybrid</option>
                  </select>
                  <span class="error-msg" id="error_eventMode"></span>
                </div>
                <div class="form-group col-4">
                  <label for="fundingAgency">Funding Agency if any <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="fundingAgency" name="fundingAgency"
                    placeholder="Enter funding agency">
                  <span class="error-msg" id="error_fundingAgency"></span>
                </div>
                <div class="form-group col-4">
                  <label for="totalAmount">Total Amount <span
                      class="required-star">*</span></label>
                  <input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '');" class="form-control" id="totalAmount" name="totalAmount"
                    placeholder="Enter total amount">
                  <span class="error-msg" id="error_totalAmount"></span>
                </div>
              </div>

              <div class="form-row" style="margin-bottom: 28px;">
                <div class="form-group col-4">
                  <label for="link">Link to the Activity report on the website <span
                      class="required-star">*</span></label>
                  <input type="text" class="form-control" id="link" name="link"
                    placeholder="Enter link to activity report">
                  <span class="error-msg" id="error_link"></span>
                </div>
                <div class="form-group col-4">
                  <span class="upload-label">Upload Programme</span>
                  <div class="upload-zone upload-programme-zone" onclick="document.getElementById('uploadProgramme').click();">
                    <input type="file" id="uploadProgramme" name="uploadProgramme" style="display: none;">
                    <div class="upload-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div class="upload-text-container">
                      <span class="upload-text"><span class="upload-link">Click to upload</span> or drag and drop</span>
                      <span class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)</span>
                    </div>
                  </div>
                  <span class="error-msg" id="error_uploadProgramme"></span>
                </div>
                <div class="form-group col-4">
                  <span class="upload-label">Upload Data File <span class="required-star">*</span></span>
                  <div class="upload-zone upload-data-file-zone" onclick="document.getElementById('uploadDataFile').click();">
                    <input type="file" id="uploadDataFile" name="uploadDataFile" style="display: none;">
                    <div class="upload-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <div class="upload-text-container">
                      <span class="upload-text"><span class="upload-link">Click to upload</span> or drag and drop</span>
                      <span class="upload-subtext">PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)</span>
                    </div>
                  </div>
                  <span class="error-msg" id="error_uploadDataFile"></span>
                </div>
              </div>

              <!-- Form Actions Footer -->
              <div class="form-actions">
                <button type="button" class="btn-cancel" id="cancelFormBtn">Cancel</button>
                <button type="submit" class="btn-save" name="saveWorkshop" id="saveWorkshop">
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
          formData.append('action', 'delete_workshop');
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