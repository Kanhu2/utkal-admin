document.addEventListener('DOMContentLoaded', () => {
  // DOM Elements
  const layoutWrapper = document.getElementById('layoutWrapper');
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const menuBtn = document.getElementById('menuBtn');

  const notifWrapper = document.getElementById('notifWrapper');
  const notifBtn = document.getElementById('notifBtn');
  const notifBadge = document.getElementById('notifBadge');
  const notifDropdown = document.getElementById('notifDropdown');
  const markReadBtn = document.getElementById('markReadBtn');

  const profileWrapper = document.getElementById('profileWrapper');
  const profileBtn = document.getElementById('profileBtn');
  const profileChevron = document.getElementById('profileChevron');
  const profileDropdown = document.getElementById('profileDropdown');

  // Active User Mock State
  // const currentUser = {
  //   name: 'Admin',
  //   role: 'admin'
  // };

  // Set current year in footer
  const footerYear = document.getElementById('footerYear');
  if (footerYear) {
    footerYear.textContent = new Date().getFullYear();
  }

  // Set Profile Name
  // const profileName = document.getElementById('profileName');
  // if (profileName) {
  //   profileName.textContent = currentUser.name;
  // }

  // Handle Admin-only visibility
  // function applyRolePermissions() {
  //   const adminElements = document.querySelectorAll('.admin-only');
  //   adminElements.forEach(el => {
  //     if (currentUser.role === 'admin') {
  //       el.style.display = 'flex';
  //     } else {
  //       el.style.display = 'none';
  //     }
  //   });
  // }
  // applyRolePermissions();

  // Responsive state helper
  const isMobile = () => window.innerWidth <= 768;

  // ── Auto-highlight Sidebar based on Current URL ───────
  function highlightActiveNav() {
    let currentPath = window.location.pathname.split('/').pop();
    if (!currentPath || currentPath === '') {
      currentPath = 'index.html';
    }
    // Treat index.html as dashboard.html
    if (currentPath === 'index.html') {
      currentPath = 'dashboard.html';
    }

    const navLinks = document.querySelectorAll('.sidebar-nav .nav-item');
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href === currentPath) {
        link.classList.add('nav-item--active');
      } else {
        link.classList.remove('nav-item--active');
      }
    });
  }
  highlightActiveNav();

  // ── Sidebar Toggle Logic ──────────────────────────────
  function handleMenuClick() {
    if (isMobile()) {
      sidebar.classList.toggle('mobile-open');
      sidebarOverlay.classList.toggle('visible');
    } else {
      sidebar.classList.toggle('collapsed');
    }
  }

  function closeMobileSidebar() {
    sidebar.classList.remove('mobile-open');
    sidebarOverlay.classList.remove('visible');
  }

  if (menuBtn) menuBtn.addEventListener('click', handleMenuClick);
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeMobileSidebar);

  // Resize listener to prevent broken UI states
  window.addEventListener('resize', () => {
    if (!isMobile()) {
      closeMobileSidebar();
    }
  });

  // ── Dropdowns Toggle Logic (Bootstrap 5 Event Hooks) ──
  function closeAllDropdowns() {
    const dropdownList = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    dropdownList.forEach(dropdownEl => {
      const instance = bootstrap.Dropdown.getInstance(dropdownEl);
      if (instance) {
        instance.hide();
      }
    });
  }

  // Handle chevron icon rotation when profile dropdown opens/closes
  if (profileWrapper) {
    profileWrapper.addEventListener('show.bs.dropdown', () => {
      profileChevron.classList.add('rotate');
    });

    profileWrapper.addEventListener('hide.bs.dropdown', () => {
      profileChevron.classList.remove('rotate');
    });
  }

  // ── Notifications Actions ─────────────────────────────
  if (markReadBtn) {
    markReadBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      const unreadItems = document.querySelectorAll('.notification-item.unread');
      unreadItems.forEach(item => {
        item.classList.remove('unread');
      });

      // Hide notification badge
      if (notifBadge) {
        notifBadge.classList.add('hidden');
        notifBadge.textContent = '0';
      }
    });
  }

  // ── General Interactive Actions ───────────────────────
  const logoutBtn = document.getElementById('logoutBtn');

  if (logoutBtn) {
    logoutBtn.addEventListener('click', (event) => {
      event.preventDefault();
      if (confirm('Are you sure you want to log out of the UtkalAdmin portal?')) {
        // alert('Logging out... Redirecting to entry point.');
        window.location.href = 'logout.php';
      }
    });
  }

  // ── Project or Consultancy Add New Record View Toggle ─
  const addRecordBtn = document.getElementById('addRecordBtn');
  const backToProjectsBtn = document.getElementById('backToProjectsBtn');
  const cancelFormBtn = document.getElementById('cancelFormBtn');
  const listViewContainer = document.getElementById('listViewContainer');
  const formViewContainer = document.getElementById('formViewContainer');
  const addRecordForm = document.getElementById('addRecordForm');

  if (addRecordBtn && listViewContainer && formViewContainer) {
    addRecordBtn.addEventListener('click', (e) => {
      e.preventDefault();
      listViewContainer.style.display = 'none';
      formViewContainer.style.display = 'block';
    });
  }

  function showListView() {
    if (listViewContainer && formViewContainer) {
      formViewContainer.style.display = 'none';
      listViewContainer.style.display = 'block';
    }
  }

  const fileUploadInput = document.getElementById('fileUploadInput');
  const uploadZone = document.querySelector('.upload-zone');
  const initialUploadHTML = {
    icon: `<i class="fa-solid fa-cloud-arrow-up"></i>`,
    text: `<span class="upload-link">Click to upload</span> or drag and drop`,
    subtext: `PDF, DOC, DOCX, XLS, XLSX (Max. 10MB)`
  };

  if (fileUploadInput && uploadZone) {
    fileUploadInput.addEventListener('change', () => {
      const file = fileUploadInput.files[0];
      if (file) {
        const uploadText = uploadZone.querySelector('.upload-text');
        const uploadSubtext = uploadZone.querySelector('.upload-subtext');
        const uploadIcon = uploadZone.querySelector('.upload-icon');

        if (uploadText) {
          uploadText.innerHTML = `<strong>Selected file:</strong> ${file.name}`;
        }
        if (uploadSubtext) {
          const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
          uploadSubtext.textContent = `Size: ${sizeInMB} MB`;
        }
        if (uploadIcon) {
          uploadIcon.innerHTML = `<i class="fa-solid fa-file-circle-check" style="color: #10b981; font-size: 32px;"></i>`;
        }
        uploadZone.style.backgroundColor = '#ecfdf5';
        uploadZone.style.borderColor = '#10b981';
      }
    });
  }

  const uploadProgramme = document.getElementById('uploadProgramme');
  const uploadProgrammeZone = document.querySelector('.upload-programme-zone');
  if (uploadProgramme && uploadProgrammeZone) {
    uploadProgramme.addEventListener('change', () => {
      const file = uploadProgramme.files[0];
      if (file) {
        const uploadText = uploadProgrammeZone.querySelector('.upload-text');
        const uploadSubtext = uploadProgrammeZone.querySelector('.upload-subtext');
        const uploadIcon = uploadProgrammeZone.querySelector('.upload-icon');

        if (uploadText) {
          uploadText.innerHTML = `<strong>Selected file:</strong> ${file.name}`;
        }
        if (uploadSubtext) {
          const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
          uploadSubtext.textContent = `Size: ${sizeInMB} MB`;
        }
        if (uploadIcon) {
          uploadIcon.innerHTML = `<i class="fa-solid fa-file-circle-check" style="color: #10b981; font-size: 32px;"></i>`;
        }
        uploadProgrammeZone.style.backgroundColor = '#ecfdf5';
        uploadProgrammeZone.style.borderColor = '#10b981';
      }
    });
  }

  const uploadDataFile = document.getElementById('uploadDataFile');
  const uploadDataFileZone = document.querySelector('.upload-data-file-zone');
  if (uploadDataFile && uploadDataFileZone) {
    uploadDataFile.addEventListener('change', () => {
      const file = uploadDataFile.files[0];
      if (file) {
        const uploadText = uploadDataFileZone.querySelector('.upload-text');
        const uploadSubtext = uploadDataFileZone.querySelector('.upload-subtext');
        const uploadIcon = uploadDataFileZone.querySelector('.upload-icon');

        if (uploadText) {
          uploadText.innerHTML = `<strong>Selected file:</strong> ${file.name}`;
        }
        if (uploadSubtext) {
          const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
          uploadSubtext.textContent = `Size: ${sizeInMB} MB`;
        }
        if (uploadIcon) {
          uploadIcon.innerHTML = `<i class="fa-solid fa-file-circle-check" style="color: #10b981; font-size: 32px;"></i>`;
        }
        uploadDataFileZone.style.backgroundColor = '#ecfdf5';
        uploadDataFileZone.style.borderColor = '#10b981';
      }
    });
  }

  const uploadECopy = document.getElementById('uploadECopy');
  const uploadECopyZone = document.querySelector('.upload-e-copy');
  if (uploadECopy && uploadECopyZone) {
    uploadECopy.addEventListener('change', () => {
      const file = uploadECopy.files[0];
      if (file) {
        const uploadText = uploadECopyZone.querySelector('.upload-text');
        const uploadSubtext = uploadECopyZone.querySelector('.upload-subtext');
        const uploadIcon = uploadECopyZone.querySelector('.upload-icon');

        if (uploadText) {
          uploadText.innerHTML = `<strong>Selected file:</strong> ${file.name}`;
        }
        if (uploadSubtext) {
          const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
          uploadSubtext.textContent = `Size: ${sizeInMB} MB`;
        }
        if (uploadIcon) {
          uploadIcon.innerHTML = `<i class="fa-solid fa-file-circle-check" style="color: #10b981; font-size: 32px;"></i>`;
        }
        uploadECopyZone.style.backgroundColor = '#ecfdf5';
        uploadECopyZone.style.borderColor = '#10b981';
      }
    });
  }

  const uploadFile = document.getElementById('uploadFile');
  const uploadFileZone = document.querySelector('.upload-file-zone');
  if (uploadFile && uploadFileZone) {
    uploadFile.addEventListener('change', () => {
      const file = uploadFile.files[0];
      if (file) {
        const uploadText = uploadFileZone.querySelector('.upload-text');
        const uploadSubtext = uploadFileZone.querySelector('.upload-subtext');
        const uploadIcon = uploadFileZone.querySelector('.upload-icon');

        if (uploadText) {
          uploadText.innerHTML = `<strong>Selected file:</strong> ${file.name}`;
        }
        if (uploadSubtext) {
          const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
          uploadSubtext.textContent = `Size: ${sizeInMB} MB`;
        }
        if (uploadIcon) {
          uploadIcon.innerHTML = `<i class="fa-solid fa-file-circle-check" style="color: #10b981; font-size: 32px;"></i>`;
        }
        uploadFileZone.style.backgroundColor = '#ecfdf5';
        uploadFileZone.style.borderColor = '#10b981';
      }
    });
  }

  function resetUploadZone() {
    if (uploadZone) {
      const uploadText = uploadZone.querySelector('.upload-text');
      const uploadSubtext = uploadZone.querySelector('.upload-subtext');
      const uploadIcon = uploadZone.querySelector('.upload-icon');
      if (uploadText) uploadText.innerHTML = initialUploadHTML.text;
      if (uploadSubtext) uploadSubtext.textContent = initialUploadHTML.subtext;
      if (uploadIcon) uploadIcon.innerHTML = initialUploadHTML.icon;
      uploadZone.style.backgroundColor = '';
      uploadZone.style.borderColor = '';
    }
  }

  if (addRecordForm) {
    addRecordForm.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('New Project / Consultancy record added successfully!');
      showListView();
      addRecordForm.reset();
      resetUploadZone();
    });
  }

  if (cancelFormBtn) {
    cancelFormBtn.addEventListener('click', (e) => {
      e.preventDefault();
      showListView();
      addRecordForm.reset();
      resetUploadZone();
    });
  }

  if (backToProjectsBtn) {
    backToProjectsBtn.addEventListener('click', (e) => {
      e.preventDefault();
      showListView();
      addRecordForm.reset();
      resetUploadZone();
    });
  }
});


