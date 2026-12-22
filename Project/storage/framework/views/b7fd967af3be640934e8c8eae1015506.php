<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $__env->yieldContent('title', 'GardenCare – Garden Maintenance Management System'); ?></title>

    <!-- Google Fonts: DM Sans, Playfair Display & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons 1.11.3 (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- GardenCare Custom Stylesheet -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="app-wrapper">
    <!-- Mobile Sidebar Backdrop (Responsive Mobile Design) -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="document.getElementById('appSidebar').classList.remove('show'); document.getElementById('sidebarBackdrop').classList.remove('show');"></div>

    <!-- Left Sidebar (Matching Reference Design) -->
    <aside class="app-sidebar" id="appSidebar">
        <div>
            <!-- Brand Logo & Mobile Close Button -->
            <div class="d-flex align-items-center justify-content-between">
                <a href="<?php echo e(Auth::check() ? route(Auth::user()->dashboardRouteName()) : route('home')); ?>" class="sidebar-brand p-0 mb-3">
                    <div class="brand-leaf-icon">
                        <!-- Custom Stylized Leaf inside Emerald Circle matching Mockup -->
                        <svg width="44" height="44" viewBox="0 0 48 48" fill="none">
                            <circle cx="24" cy="24" r="21" fill="url(#sidebarLogoGrad)" />
                            <path d="M14 34C13 23 20 14 34 10C35 24 27 33 14 34Z" fill="#ffffff" />
                            <path d="M11 38L33 11" stroke="#25643e" stroke-width="2.2" stroke-linecap="round" />
                            <path d="M19 28L26 23" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M22 23L28 18" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M25 18L31 13" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M17 26L13 23" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M20 21L16 18" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M23 16L20 13" stroke="#25643e" stroke-width="1.3" stroke-linecap="round" />
                            <defs>
                                <linearGradient id="sidebarLogoGrad" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#4e996b" />
                                    <stop offset="1" stop-color="#2a6e45" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="brand-text">
                        <h5>GardenCare</h5>
                        <small>Maintenance System</small>
                    </div>
                </a>
                <button class="btn btn-sm text-white d-lg-none p-1 border-0 fs-5 mb-3" type="button" onclick="document.getElementById('appSidebar').classList.remove('show'); document.getElementById('sidebarBackdrop').classList.remove('show');">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Navigation Links (Role-Aware RBAC) -->
            <ul class="sidebar-nav mt-3">
                <?php if(Auth::user()?->isAdmin()): ?>
                    <li>
                        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('gardens.index')); ?>" class="nav-link <?php echo e(request()->routeIs('gardens.*') ? 'active' : ''); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="8"/>
                                <path d="M5 19L19 5"/>
                                <circle cx="18" cy="6" r="1.5" fill="currentColor"/>
                            </svg>
                            <span>Gardens</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('maintenance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('maintenance.*') ? 'active' : ''); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                            </svg>
                            <span>Maintenance</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('admin.staff.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.staff.*') ? 'active' : ''); ?>">
                            <i class="bi bi-people"></i>
                            <span>Staff</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('bookings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('bookings.*') ? 'active' : ''); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                                <path d="m9 16 2 2 4-4"/>
                            </svg>
                            <span>Bookings</span>
                            <?php
                                $sidebarPendingCount = \App\Models\Booking::where('status', 'Pending')->count();
                            ?>
                            <?php if($sidebarPendingCount > 0): ?>
                                <span class="badge bg-warning text-dark ms-auto py-1 px-2 rounded-pill font-monospace" style="font-size: 0.72rem;"><?php echo e($sidebarPendingCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('pricing.index')); ?>" class="nav-link <?php echo e(request()->routeIs('pricing.*') ? 'active' : ''); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 3h12"/>
                                <path d="M6 8h12"/>
                                <path d="m6 13 8.5 8"/>
                                <path d="M6 13h3"/>
                                <path d="M9 13c6.667 0 6.667-10 0-10"/>
                            </svg>
                            <span>Service Pricing</span>
                        </a>
                    </li>
                <?php elseif(Auth::user()?->isCustomer()): ?>
                    <li>
                        <a href="<?php echo e(route('customer.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.dashboard') ? 'active' : ''); ?>">
                            <i class="bi bi-house-door"></i>
                            <span>Customer Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('customer.bookings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.bookings.*') ? 'active' : ''); ?>">
                            <i class="bi bi-calendar-check"></i>
                            <span>My Bookings</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('customer.history')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.history') ? 'active' : ''); ?>">
                            <i class="bi bi-clock-history"></i>
                            <span>Booking History</span>
                        </a>
                    </li>
                <?php elseif(Auth::user()?->isStaff()): ?>
                    <li>
                        <a href="<?php echo e(route('staff.tasks.index')); ?>" class="nav-link <?php echo e(request()->routeIs('staff.tasks.*') ? 'active' : ''); ?>">
                            <i class="bi bi-wrench-adjustable"></i>
                            <span>Assigned Tasks</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <?php if(Auth::user()?->isCustomer()): ?>
                        <a href="<?php echo e(route('customer.profile.edit')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.profile.*') ? 'active' : ''); ?>">
                    <?php else: ?>
                        <a href="#" class="nav-link <?php echo e(request()->is('profile*') ? 'active' : ''); ?>" data-bs-toggle="modal" data-bs-target="#adminProfileModal">
                    <?php endif; ?>
                        <!-- User / Profile Icon -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('home')); ?>" class="nav-link" target="_blank">
                        <!-- Globe Icon -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="2" y1="12" x2="22" y2="12"/>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                        <span>View Website</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Detailed Botanical Line-Art Foliage at Sidebar Bottom (Exact to Mockup) -->
        <svg class="sidebar-botanical-branch" viewBox="0 0 240 330" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Central stem -->
            <path d="M15 330C30 270 52 210 75 160C92 120 115 80 145 35" stroke="#366b49" stroke-width="2" stroke-linecap="round"/>

            <!-- Leaf 1 (Top Tip) -->
            <path d="M145 35C145 35 172 5 186 20C200 35 172 65 145 65C135 65 135 45 145 35Z" stroke="#48885f" stroke-width="1.3" fill="none"/>
            <path d="M145 35L178 28" stroke="#366b49" stroke-width="1.2"/>
            <path d="M152 33L158 24 M160 31L168 24 M168 29L176 25" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
            <path d="M152 35L150 45 M160 33L158 48 M168 30L168 45" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>

            <!-- Leaf 2 (Upper Right - Detailed Leaf with Parallel Veinlets) -->
            <path d="M110 90C110 90 160 65 180 90C200 115 165 145 130 135C110 130 105 105 110 90Z" stroke="#48885f" stroke-width="1.3" fill="none"/>
            <path d="M110 90C135 102 160 108 178 92" stroke="#366b49" stroke-width="1.2"/>
            <path d="M125 97L138 82 M140 102L155 86 M155 105L168 90" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
            <path d="M125 99L120 115 M140 104L138 122 M155 106L158 120" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>

            <!-- Leaf 3 (Upper Left) -->
            <path d="M75 160C75 160 40 120 50 95C60 70 85 95 95 120C100 135 90 150 75 160Z" stroke="#48885f" stroke-width="1.3" fill="none"/>
            <path d="M75 160C72 135 68 112 55 98" stroke="#366b49" stroke-width="1.2"/>
            <path d="M72 145L84 135 M69 130L82 120 M65 118L76 108" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
            <path d="M73 148L60 148 M70 133L54 130 M66 120L52 115" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>

            <!-- Leaf 4 (Middle Right) -->
            <path d="M60 210C60 210 110 170 145 190C180 210 140 250 100 245C75 240 65 225 60 210Z" stroke="#48885f" stroke-width="1.3" fill="none"/>
            <path d="M60 210C90 205 120 205 142 192" stroke="#366b49" stroke-width="1.2"/>
            <path d="M80 208L95 192 M100 207L118 190 M120 205L135 192" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
            <path d="M80 210L76 226 M100 209L98 232 M120 207L120 228" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>

            <!-- Leaf 5 (Lower Left) -->
            <path d="M35 270C35 270 5 230 10 200C15 170 45 190 55 220C60 240 50 260 35 270Z" stroke="#48885f" stroke-width="1.3" fill="none"/>
            <path d="M35 270C30 240 25 218 12 202" stroke="#366b49" stroke-width="1.2"/>
            <path d="M33 250L45 238 M29 235L42 222" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
            <path d="M33 252L20 250 M30 238L15 230" stroke="#366b49" stroke-width="0.9" opacity="0.85"/>
        </svg>

        <!-- Sidebar Signature Brand Footer (Matching Reference Mockup) -->
        <div class="sidebar-brand-bottom" style="position: absolute; bottom: 1.25rem; left: 1.15rem; z-index: 5; display: flex; align-items: center; gap: 0.65rem;">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 20h10"/>
                <path d="M10 20c0-4.4 2-8 6-9"/>
                <path d="M16 11c0-3.3-2.7-6-6-6-2.2 0-4.2 1.2-5.2 3.1C3.8 10 4 12.5 5.3 14c1.3 1.5 3.2 2 5.1 1.7"/>
                <path d="M10 15c-2.8 0-5-2.2-5-5"/>
            </svg>
            <div style="line-height: 1.15;">
                <div style="font-size: 0.74rem; font-weight: 600; color: #ffffff; font-style: italic; letter-spacing: 0.2px;">Greener Tomorrow</div>
                <div style="font-size: 0.66rem; color: #86efac; font-style: italic;">Starts Here</div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="app-main">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <!-- Mobile Sidebar Toggle -->
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" onclick="document.getElementById('appSidebar').classList.add('show'); document.getElementById('sidebarBackdrop').classList.add('show');">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <!-- Search Input Bar (Admin Only) -->
                <?php if(Auth::user()?->isAdmin()): ?>
                    <form action="<?php echo e(route('gardens.index')); ?>" method="GET" class="top-search-form position-relative">
                        <i class="bi bi-search search-icon-pos"></i>
                        <input type="text"
                               name="search"
                               value="<?php echo e(request()->query('search')); ?>"
                               class="form-control search-input-pill"
                               placeholder="Search anything...">
                    </form>
                <?php else: ?>
                    <div class="d-none d-sm-flex align-items-center gap-2 text-muted small fw-semibold">
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                            <?php echo e(Auth::user()?->role_label ?? 'Account Portal'); ?>

                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- User Top Right Actions -->
            <div class="top-user-actions">
                <!-- Notification Bell Dropdown (Admin Only) -->
                <?php if(Auth::user()?->isAdmin()): ?>
                <div class="dropdown notification-dropdown">
                    <button class="notification-bell-btn"
                            id="notificationDropdownBtn"
                            type="button"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            title="Notifications">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="#375240" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="#375240" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="19" cy="4" r="3.5" fill="#ef4444" id="bellUnreadDot"/>
                        </svg>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end notification-menu p-0 border-0 shadow-lg mt-2" aria-labelledby="notificationDropdownBtn">
                        <!-- Notification Header -->
                        <div class="notification-header d-flex align-items-center justify-content-between p-3 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <span class="notification-header-icon">
                                    <i class="bi bi-bell-fill text-success"></i>
                                </span>
                                <h6 class="mb-0 fw-bold text-dark">Notifications</h6>
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5" id="notifCountBadge" style="font-size: 0.72rem; font-weight: 700;">
                                    3 New
                                </span>
                            </div>
                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0" id="markAllReadBtn" style="font-size: 0.76rem;" onclick="markAllNotificationsAsRead()">
                                Mark all read
                            </button>
                        </div>

                        <!-- Notification List -->
                        <div class="notification-list" id="notificationList" style="max-height: 380px; overflow-y: auto;">
                            <!-- Notif 1: High Priority Task -->
                            <a href="<?php echo e(route('maintenance.index')); ?>" class="notification-item unread d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom">
                                <div class="notif-icon-circle bg-danger-subtle text-danger flex-shrink-0">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <span class="notif-title fw-bold text-dark text-truncate">Irrigation &amp; Pressure Check</span>
                                        <span class="notif-time text-muted flex-shrink-0" style="font-size: 0.7rem;">10m ago</span>
                                    </div>
                                    <p class="notif-desc text-secondary mb-1" style="font-size: 0.78rem; line-height: 1.35;">
                                        High priority watering task scheduled for <strong>Rosewood Botanical Heaven</strong>.
                                    </p>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem; font-weight: 600;">Due Tomorrow</span>
                                </div>
                                <span class="notif-unread-dot flex-shrink-0"></span>
                            </a>

                            <!-- Notif 2: Soil Sensor Calibration -->
                            <a href="<?php echo e(route('maintenance.index')); ?>" class="notification-item unread d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom">
                                <div class="notif-icon-circle bg-primary-subtle text-primary flex-shrink-0">
                                    <i class="bi bi-moisture"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <span class="notif-title fw-bold text-dark text-truncate">Soil Sensor Diagnostic</span>
                                        <span class="notif-time text-muted flex-shrink-0" style="font-size: 0.7rem;">1h ago</span>
                                    </div>
                                    <p class="notif-desc text-secondary mb-1" style="font-size: 0.78rem; line-height: 1.35;">
                                        Moisture &amp; pH calibration pending for <strong>Whispering Pines Arboretum</strong>.
                                    </p>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem; font-weight: 600;">Pending Task</span>
                                </div>
                                <span class="notif-unread-dot flex-shrink-0"></span>
                            </a>

                            <!-- Notif 3: Rose Bush Pruning -->
                            <a href="<?php echo e(route('maintenance.index')); ?>" class="notification-item unread d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom">
                                <div class="notif-icon-circle bg-warning-subtle text-warning-emphasis flex-shrink-0">
                                    <i class="bi bi-scissors"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <span class="notif-title fw-bold text-dark text-truncate">Rose Bush Pruning</span>
                                        <span class="notif-time text-muted flex-shrink-0" style="font-size: 0.7rem;">3h ago</span>
                                    </div>
                                    <p class="notif-desc text-secondary mb-1" style="font-size: 0.78rem; line-height: 1.35;">
                                        Seasonal deadheading assigned at <strong>Emerald Valley Conservatory</strong>.
                                    </p>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.68rem; font-weight: 600;">Upcoming</span>
                                </div>
                                <span class="notif-unread-dot flex-shrink-0"></span>
                            </a>

                            <!-- Notif 4: System Security Check (Read) -->
                            <a href="#" class="notification-item d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom" data-bs-toggle="modal" data-bs-target="#adminProfileModal">
                                <div class="notif-icon-circle bg-success-subtle text-success flex-shrink-0">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                        <span class="notif-title fw-semibold text-dark text-truncate">System Security Verified</span>
                                        <span class="notif-time text-muted flex-shrink-0" style="font-size: 0.7rem;">5h ago</span>
                                    </div>
                                    <p class="notif-desc text-muted mb-0" style="font-size: 0.78rem; line-height: 1.35;">
                                        Database connection verified active and secure with zero vulnerabilities.
                                    </p>
                                </div>
                            </a>
                        </div>

                        <!-- Notification Footer -->
                        <div class="notification-footer p-2 text-center bg-light rounded-bottom-4">
                            <a href="<?php echo e(route('maintenance.index')); ?>" class="btn btn-sm w-100 fw-bold text-success text-decoration-none py-1.5" style="font-size: 0.8rem;">
                                View All Maintenance Tasks <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- User Profile Pill & Dropdown -->
                <div class="dropdown">
                    <div class="admin-profile-pill d-flex align-items-center" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; gap: 0.55rem;">
                        <div class="admin-avatar">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#ffffff">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                            </svg>
                        </div>
                        <div class="admin-info d-none d-sm-block text-start">
                            <div class="admin-name"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div>
                            <div class="admin-email"><?php echo e(Auth::user()->email ?? 'admin@gardencare.com'); ?></div>
                        </div>
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" class="ms-1">
                            <path d="M1 1L5 5L9 1" stroke="#5a7364" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" style="border-radius: 12px; min-width: 200px;">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <small class="text-muted d-block">Signed in as</small>
                                <strong class="text-dark"><?php echo e(Auth::user()->email ?? 'admin@gardencare.com'); ?></strong>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="#" data-bs-toggle="modal" data-bs-target="#adminProfileModal">
                                <i class="bi bi-person-badge text-success"></i> Administrator Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="bi bi-box-arrow-right"></i> Sign Out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body Wrapper -->
        <main class="page-body">
            <!-- Flash Notification Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4 border-0 shadow-sm" style="border-radius: 12px; background-color: #e6f7ec; color: #115e34;" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4 border-0 shadow-sm" style="border-radius: 12px;" role="alert">
                    <i class="bi bi-exclamation-octagon-fill fs-5 me-2 text-danger"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" style="border-radius: 12px;" role="alert">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                        <strong>Please resolve the following:</strong>
                    </div>
                    <ul class="mb-0 ps-4 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="gc-page-enter">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
</div>

<!-- Global Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2" id="deleteModalTitle">
                    <i class="bi bi-trash3-fill"></i> Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="text-secondary mb-1">Are you sure you want to delete this garden record?</p>
                <div class="p-2 bg-light rounded fw-bold text-dark mb-2" id="deleteModalGardenName"></div>
                <p class="small text-muted mb-0">This operation is permanent and cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteConfirmForm" method="POST" action="" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger px-3">
                        <i class="bi bi-trash3 me-1"></i> Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Profile Modal (Redesigned Modern Premium UI) -->
<div class="modal fade" id="adminProfileModal" tabindex="-1" aria-labelledby="profileModalTitle" aria-hidden="true" data-bs-keyboard="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-dialog-centered profile-modal-dialog">
        <div class="modal-content profile-modal-content">
            <!-- Modal Cover Banner -->
            <div class="profile-cover-banner">
                <div class="profile-banner-glow"></div>
                <!-- Botanical Branch Line Art in Header -->
                <svg class="profile-banner-botanical" viewBox="0 0 160 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M160 0C130 20 90 45 60 70C35 90 20 100 0 100" stroke="#48885f" stroke-width="1.8" stroke-linecap="round" opacity="0.45"/>
                    <path d="M120 15C120 15 140 10 145 25C150 40 135 50 120 45C110 40 115 25 120 15Z" fill="#3e825a" opacity="0.4"/>
                    <path d="M90 40C90 40 110 35 115 50C120 65 105 75 90 70C80 65 85 50 90 40Z" fill="#52996e" opacity="0.35"/>
                </svg>

                <div class="profile-banner-title-wrap">
                    <span class="profile-badge-leaf">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <span class="profile-banner-title" id="profileModalTitle"><?php echo e(Auth::user()?->role_label ?? 'Account'); ?> Profile</span>
                </div>

                <!-- Single Clear Close Icon in Top-Right Corner (Requirement 6) -->
                <button type="button" class="btn-profile-close" data-bs-dismiss="modal" aria-label="Close" title="Close (Esc)">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Modal Body Content -->
            <div class="profile-modal-body">
                <!-- Avatar & Identity Header -->
                <div class="profile-identity-section text-center">
                    <div class="profile-avatar-wrapper mx-auto">
                        <div class="profile-avatar-circle">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <span class="profile-online-indicator" title="Active Session"></span>
                    </div>

                    <h4 class="profile-admin-name mt-2 mb-0"><?php echo e(Auth::user()->name ?? 'Administrator'); ?></h4>
                    <p class="profile-admin-email mb-2"><?php echo e(Auth::user()->email ?? 'admin@gardencare.com'); ?></p>

                    <div class="profile-tags-row d-flex align-items-center justify-content-center gap-2 flex-wrap">
                        <span class="profile-role-pill">
                            <i class="bi bi-award-fill me-1"></i> <?php echo e(Auth::user()?->role_label ?? 'Authenticated User'); ?>

                        </span>
                        <span class="profile-status-pill">
                            <span class="profile-dot-pulse"></span> Active Session
                        </span>
                    </div>
                </div>

                <!-- Details Grid Section -->
                <div class="profile-details-grid mt-3 pt-2">
                    <!-- Section 1: Account Information -->
                    <div class="profile-card-section">
                        <div class="profile-section-title">
                            <i class="bi bi-person-lines-fill text-success"></i> Account Credentials
                        </div>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-person me-1"></i> Full Name</span>
                                    <span class="profile-data-val"><?php echo e(Auth::user()->name ?? 'Administrator'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-envelope me-1"></i> Email Status</span>
                                    <span class="profile-data-val text-success">
                                        <i class="bi bi-patch-check-fill me-1"></i>
                                        <?php echo e(Auth::user()?->email_verified_at ? 'Verified' : 'Active Account'); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-calendar3 me-1"></i> Member Since</span>
                                    <span class="profile-data-val">
                                        <?php echo e(Auth::user()?->created_at ? Auth::user()->created_at->format('M d, Y') : 'Active Since 2026'); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-clock-history me-1"></i> Last Activity</span>
                                    <span class="profile-data-val">
                                        <?php echo e(Auth::user()?->updated_at ? Auth::user()->updated_at->format('M d, Y') : 'Recent'); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Security & System Environment (Requirement 8) -->
                    <div class="profile-card-section mt-3">
                        <div class="profile-section-title">
                            <i class="bi bi-shield-lock text-success"></i> System &amp; Security Environment
                        </div>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-database me-1"></i> Database Status</span>
                                    <?php
                                        $dbVerified = false;
                                        try {
                                            \Illuminate\Support\Facades\DB::connection()->getPdo();
                                            $dbVerified = true;
                                        } catch (\Throwable $e) {
                                            $dbVerified = false;
                                        }
                                    ?>
                                    <?php if($dbVerified): ?>
                                        <span class="badge-status-verified">
                                            <i class="bi bi-check-circle-fill text-success"></i> Connected &amp; Verified
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-status-unverified">
                                            <i class="bi bi-exclamation-octagon-fill text-danger"></i> Offline / Unreachable
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-key me-1"></i> Authentication</span>
                                    <span class="profile-data-val">Encrypted Session</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-shield-check me-1"></i> Privilege Scope</span>
                                    <span class="profile-data-val"><?php echo e(Auth::user()?->role_label ?? 'Standard Access'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-data-box">
                                    <span class="profile-data-label"><i class="bi bi-laptop me-1"></i> Application Mode</span>
                                    <span class="profile-data-val"><?php echo e(ucfirst((string) config('app.env', 'production'))); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer / Action Area (Requirement 9 & 4) -->
                <div class="profile-modal-footer mt-4 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <?php if(Auth::user()?->isCustomer()): ?>
                        <a href="<?php echo e(route('customer.profile.edit')); ?>" class="btn btn-profile-edit">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profile
                        </a>
                    <?php elseif(\Illuminate\Support\Facades\Route::has('profile.edit') || \Illuminate\Support\Facades\Route::has('profile.update')): ?>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-profile-edit">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profile
                        </a>
                    <?php else: ?>
                        <div class="profile-readonly-note">
                            <i class="bi bi-lock-fill me-1 text-muted"></i>
                            <span>Read-only account view</span>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="btn btn-profile-dismiss" data-bs-dismiss="modal">
                        Close Profile
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="logoutModalTitle">
                    <i class="bi bi-box-arrow-right text-danger me-1"></i> Confirm Admin Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="text-secondary mb-1">Are you sure you want to end your administrator session?</p>
                <p class="small text-muted mb-0">You will be redirected to the public website, and will need to log in to access admin data again.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3.3 Bundle with Popper (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Global Delete Modal Handler -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteConfirmModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const actionUrl = button.getAttribute('data-action');
                const gardenName = button.getAttribute('data-garden-name') || 'this garden';

                const form = deleteModal.querySelector('#deleteConfirmForm');
                const nameContainer = deleteModal.querySelector('#deleteModalGardenName');

                form.setAttribute('action', actionUrl);
                nameContainer.textContent = gardenName;
            });
        }

        // Auto-fade dismissible success alerts after 6 seconds
        setTimeout(function () {
            const successAlerts = document.querySelectorAll('.alert-success.alert-dismissible');
            successAlerts.forEach(function (alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                if (bsAlert) bsAlert.close();
            });
        }, 6000);

        // Administrator Profile Modal Handler (Translucent Overlay, Escape Key & URL Trigger)
        const profileModalEl = document.getElementById('adminProfileModal');
        if (profileModalEl) {
            profileModalEl.addEventListener('show.bs.modal', function () {
                setTimeout(function () {
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(function (b) {
                        b.classList.add('profile-modal-backdrop');
                    });
                }, 10);
            });

            profileModalEl.addEventListener('hidden.bs.modal', function () {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(function (b) {
                    b.classList.remove('profile-modal-backdrop');
                });
            });

            // Explicit Escape Key Dismissal (Requirement 6)
            document.addEventListener('keydown', function (e) {
                if ((e.key === 'Escape' || e.key === 'Esc') && profileModalEl.classList.contains('show')) {
                    const instance = bootstrap.Modal.getInstance(profileModalEl);
                    if (instance) {
                        instance.hide();
                    }
                }
            });

            // Support direct modal trigger via #adminProfileModal or ?modal=profile
            if (window.location.hash === '#adminProfileModal' || new URLSearchParams(window.location.search).get('modal') === 'profile') {
                const profileModal = bootstrap.Modal.getOrCreateInstance(profileModalEl);
                profileModal.show();
            }
        }

        // Auto-open notification dropdown if requested via URL (?modal=notifications or #notifications)
        if (window.location.hash === '#notifications' || new URLSearchParams(window.location.search).get('modal') === 'notifications') {
            const notifBtn = document.getElementById('notificationDropdownBtn');
            if (notifBtn) {
                const notifDropdown = bootstrap.Dropdown.getOrCreateInstance(notifBtn);
                notifDropdown.show();
            }
        }
    });

    // Interactive Mark All Read Handler
    function markAllNotificationsAsRead() {
        const bellDot = document.getElementById('bellUnreadDot');
        if (bellDot) {
            bellDot.style.display = 'none';
        }

        const unreadDots = document.querySelectorAll('.notif-unread-dot');
        unreadDots.forEach(function (dot) {
            dot.style.display = 'none';
        });

        const unreadItems = document.querySelectorAll('.notification-item.unread');
        unreadItems.forEach(function (item) {
            item.classList.remove('unread');
        });

        const notifBadge = document.getElementById('notifCountBadge');
        if (notifBadge) {
            notifBadge.textContent = '0 New';
            notifBadge.className = 'badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5';
        }
    }
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\laragon\www\gardencare\resources\views/layouts/app.blade.php ENDPATH**/ ?>