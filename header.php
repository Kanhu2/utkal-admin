<!-- Header component -->
<header class="header">
    <div class="header-left">
        <button class="menu-btn" id="menuBtn" aria-label="Toggle Menu">
            <i class="fa-solid fa-bars" style="font-size: 20px;"></i>
        </button>
    </div>

    <div class="header-right">
        <!-- Notifications dropdown wrapper -->
        <!-- <div class="notification-wrapper dropdown" id="notifWrapper">
            <div class="notification-container" id="notifBtn" data-bs-toggle="dropdown" aria-expanded="false"
                data-bs-auto-close="outside">
                <i class="fa-solid fa-bell bell-icon" style="font-size: 20px;"></i>
                <span class="notification-badge" id="notifBadge">3</span>
            </div>

            <div class="notification-dropdown dropdown-menu dropdown-menu-end" id="notifDropdown">
                <div class="notification-header">
                    <h3>Notifications</h3>
                    <span class="mark-read" id="markReadBtn">Mark all as read</span>
                </div>
                <div class="notification-list" id="notifList">
                    <div class="notification-item unread" data-id="notif-1">
                        <div class="notif-icon-wrapper text-blue">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <div class="notif-content">
                            <p class="notif-title">New Notice Published</p>
                            <p class="notif-desc">Semester schedule has been updated</p>
                            <span class="notif-time">2 mins ago</span>
                        </div>
                    </div>
                    <div class="notification-item unread" data-id="notif-2">
                        <div class="notif-icon-wrapper text-green">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div class="notif-content">
                            <p class="notif-title">Tender Approved</p>
                            <p class="notif-desc">Equipment procurement tender was approved</p>
                            <span class="notif-time">1 hour ago</span>
                        </div>
                    </div>
                    <div class="notification-item unread" data-id="notif-3">
                        <div class="notif-icon-wrapper text-purple">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div class="notif-content">
                            <p class="notif-title">Upcoming Event</p>
                            <p class="notif-desc">AI Seminar starts tomorrow at 10 AM</p>
                            <span class="notif-time">5 hours ago</span>
                        </div>
                    </div>
                </div>
                <div class="notification-footer">
                    <button class="view-all-btn">View All Notifications</button>
                </div>
            </div>
        </div> -->

        <!-- User Profile dropdown wrapper -->
        <div class="profile-wrapper dropdown" id="profileWrapper">
            <div class="profile-container" id="profileBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar">
                    <i class="fa-solid fa-user" style="font-size: 20px; margin-top: 6px;"></i>
                </div>
                <div class="profile-info">
                    <span class="profile-name" id="profileName">
                        <?php
                        echo $_SESSION['username'];
                        ?>
                    </span>
                </div>
                <i class="fa-solid fa-chevron-down chevron-icon" id="profileChevron" style="font-size: 12px;"></i>
            </div>

            <div class="profile-dropdown dropdown-menu dropdown-menu-end" id="profileDropdown">
                <button class="dropdown-item">
                    <i class="fa-solid fa-user-gear dropdown-icon"></i>
                    <span>My Profile</span>
                </button>
                <div class="dropdown-divider"></div>
                <button class="dropdown-item logout" id="logoutBtn">
                    <i class="fa-solid fa-right-from-bracket dropdown-icon"></i>
                    <span>Logout</span>
                </button>
            </div>
        </div>
    </div>
</header>