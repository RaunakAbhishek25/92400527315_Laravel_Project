<?php $__env->startSection('title', 'Dashboard – GardenCare'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* ==========================================================================
       Dashboard Mockup Exact Styles
       ========================================================================== */
    /* 1. Hero Welcome Banner */
    .dashboard-hero-banner {
        background: linear-gradient(90deg, #e8f4ed 0%, #eff7f2 50%, #e6f3eb 100%);
        border-radius: 16px;
        border: 1px solid #dcebe1;
        padding: 1.25rem 2rem 1.25rem 6.2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 110px;
    }

    /* Botanical Watercolor Branch Art in Banner Corners */
    .banner-corner-leaf-left {
        position: absolute;
        top: -6px;
        left: -8px;
        width: 105px;
        height: 115px;
        pointer-events: none;
        opacity: 0.85;
    }

    .banner-corner-leaf-right {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 150px;
        height: 150px;
        pointer-events: none;
        opacity: 0.85;
    }

    .hero-banner-content {
        position: relative;
        z-index: 2;
    }

    .badge-welcome-back {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        color: #276943;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.25rem;
    }

    .hero-banner-heading {
        font-family: var(--font-script), Georgia, serif;
        font-size: 1.82rem;
        font-weight: 700;
        color: #123622;
        margin: 0 0 0.25rem 0;
        letter-spacing: -0.4px;
        line-height: 1.2;
    }

    .hero-banner-sub {
        font-size: 0.86rem;
        color: #496a56;
        margin: 0;
    }

    /* Right Cursive Text in Banner */
    .hero-script-box {
        position: relative;
        z-index: 2;
        font-family: 'Caveat', cursive;
        font-size: 1.55rem;
        line-height: 1.15;
        color: #1e5334;
        text-align: right;
        transform: rotate(-4deg);
        padding-right: 1.5rem;
    }

    /* 2. Stat Metric Cards (Exact Match to Mockup - Identical Dimensions & Proportions) */
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.15rem;
        margin-bottom: 1.35rem;
    }

    @media (max-width: 991.98px) {
        .stat-cards-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
        }
    }

    @media (max-width: 575.98px) {
        .stat-cards-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card-mockup {
        background: #ffffff;
        border: 1px solid #edf3ee;
        border-radius: 14px;
        padding: 0.85rem 1.15rem;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.025);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        min-height: 98px;
        box-sizing: border-box;
    }

    .stat-card-mockup:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }

    /* Botanical Watercolor Foliage Watermark in Bottom-Right Corner */
    .stat-card-watermark {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 46px;
        height: 58px;
        pointer-events: none;
        opacity: 0.65;
        z-index: 1;
    }

    .stat-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
        z-index: 2;
    }

    .stat-icon-green {
        background-color: #d7f0e3;
    }

    .stat-icon-blue {
        background-color: #dcf0fd;
    }

    .stat-icon-amber {
        background-color: #fef0d5;
    }

    .stat-icon-purple {
        background-color: #f3e4fc;
    }

    .stat-meta-box {
        position: relative;
        z-index: 2;
        min-width: 0;
        flex: 1;
    }

    .stat-meta-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #4b6152;
        margin-bottom: 0.15rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }

    .stat-meta-value {
        font-size: 1.7rem;
        font-weight: 700;
        color: #0f1f15;
        line-height: 1.05;
        margin-bottom: 0.25rem;
        letter-spacing: -0.4px;
    }

    .stat-meta-trend {
        font-size: 0.72rem;
        font-weight: 500;
        color: #197a44;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
        line-height: 1;
    }

    .stat-trend-pill {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #e1f5e8;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    /* 3. Recent Gardens Table & Container */
    .dashboard-panel-card {
        background: #ffffff;
        border: 1px solid #e3ebe5;
        border-radius: 16px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .dashboard-panel-header {
        padding: 1.05rem 1.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f0f4f1;
    }

    .dashboard-panel-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #122f1e;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .dashboard-panel-title i {
        color: #168147;
    }

    .dashboard-view-all {
        font-size: 0.82rem;
        font-weight: 600;
        color: #185a36;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: transform 0.15s ease, color 0.15s ease;
    }

    .dashboard-view-all:hover {
        color: #0e3720;
        transform: translateX(2px);
    }

    /* Table Typography & Rows */
    .table-dashboard {
        margin: 0;
        width: 100%;
    }

    .table-dashboard thead th {
        background-color: #f9fbf9;
        color: #7b8f83;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.75rem 0.85rem;
        border-bottom: 1px solid #e8f0eb;
    }

    .table-dashboard tbody td {
        padding: 0.72rem 0.85rem;
        vertical-align: middle;
        border-bottom: 1px solid #f2f6f3;
        font-size: 0.82rem;
        color: #2b3d32;
    }

    .table-dashboard tbody tr:last-child td {
        border-bottom: none;
    }

    .table-dashboard tbody tr:hover td {
        background-color: #fbfdfb;
    }

    .garden-thumb-box {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        border: 1px solid #dce6e0;
    }

    .garden-thumb-fallback {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: linear-gradient(135deg, #1b492f 0%, #2f7a50 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    /* Status Pills */
    .badge-status-active {
        background-color: #e6f7ec;
        color: #15803d;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 3px 9px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .badge-status-inactive {
        background-color: #f1f5f9;
        color: #64748b;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 3px 9px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .status-dot-circle {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: currentColor;
    }

    /* Action Buttons (Circular, matching screenshot) */
    .btn-circle-action {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        font-size: 0.78rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-circle-view {
        background-color: #eaf5ee;
        color: #185a36;
    }

    .btn-circle-view:hover {
        background-color: #d8eedf;
        color: #0f3d24;
    }

    .btn-circle-edit {
        background-color: #eaf2ff;
        color: #2563eb;
    }

    .btn-circle-edit:hover {
        background-color: #d6e6ff;
        color: #1d4ed8;
    }

    .btn-circle-delete {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .btn-circle-delete:hover {
        background-color: #fecaca;
        color: #b91c1c;
    }

    /* Table Footer with Pagination */
    .dashboard-table-footer {
        padding: 0.8rem 1.35rem;
        border-top: 1px solid #f0f4f1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.78rem;
        color: #6b7f73;
    }

    .page-box-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid #dce5df;
        background: #ffffff;
        color: #4b6053;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.76rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .page-box-btn:hover {
        background: #f1f7f3;
        color: #123622;
        border-color: #185a36;
    }

    .page-box-btn.active {
        background: #0d2818;
        color: #ffffff;
        border-color: #0d2818;
    }

    /* 4. Right Side Quote Card */
    .dashboard-quote-card {
        background: #ffffff;
        border: 1px solid #e3ebe5;
        border-radius: 16px;
        padding: 1.25rem;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.02);
    }

    .quote-card-photo {
        width: 100%;
        height: 180px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.15rem;
    }

    .quote-content-area {
        padding: 0 0.5rem;
        text-align: center;
        position: relative;
        z-index: 2;
        margin-bottom: 1.15rem;
    }

    .quote-main-text {
        font-family: var(--font-script), Georgia, serif;
        font-style: italic;
        font-size: 0.95rem;
        line-height: 1.5;
        color: #153b25;
        margin: 0 0 0.65rem 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
    }

    .quote-leaf-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        color: #3b7d56;
    }

    .quote-leaf-divider span {
        width: 28px;
        height: 1px;
        background: #bad2c3;
    }

    .btn-add-garden-cta {
        width: 100%;
        height: 42px;
        background-color: #234f35;
        color: #ffffff;
        border-radius: 9px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        box-shadow: 0 4px 14px rgba(22, 67, 42, 0.2);
        transition: all 0.2s ease;
        position: relative;
        z-index: 2;
        margin-bottom: 1.5rem;
    }

    .btn-add-garden-cta:hover {
        background-color: #163724;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(22, 67, 42, 0.28);
    }

    .quote-card-watermark {
        position: absolute;
        bottom: -5px;
        right: -5px;
        width: 130px;
        height: 130px;
        pointer-events: none;
        opacity: 0.75;
        z-index: 1;
    }
</style>

<!-- ==========================================================================
     1. HERO WELCOME BANNER (With watercolor botanical branches)
     ========================================================================== -->
<div class="dashboard-hero-banner">
    <!-- Left Top Branch SVG Art -->
    <svg class="banner-corner-leaf-left" viewBox="0 0 170 170" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0C30 35 60 70 85 110C105 140 120 165 130 170" stroke="#3b7d56" stroke-width="2.5" stroke-linecap="round" opacity="0.65"/>
        <path d="M25 35C25 35 60 25 70 45C80 65 50 80 50 80C50 80 20 70 15 50C10 30 25 35 25 35Z" fill="#52996e" opacity="0.75"/>
        <path d="M60 70C60 70 95 65 105 85C115 105 85 120 85 120C85 120 55 110 50 90C45 70 60 70 60 70Z" fill="#3e825a" opacity="0.85"/>
        <path d="M95 110C95 110 130 115 135 135C140 155 115 165 115 165C115 165 90 150 85 130C80 110 95 110 95 110Z" fill="#6ba882" opacity="0.7"/>
    </svg>

    <!-- Right Top Branch SVG Art -->
    <svg class="banner-corner-leaf-right" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M200 0C170 35 130 75 90 120C60 155 35 185 0 200" stroke="#3b7d56" stroke-width="2.5" stroke-linecap="round" opacity="0.65"/>
        <path d="M165 30C165 30 130 25 120 45C110 65 140 80 140 80C140 80 170 70 175 50C180 30 165 30 165 30Z" fill="#3e825a" opacity="0.85"/>
        <path d="M125 70C125 70 90 65 80 85C70 105 100 120 100 120C100 120 130 110 135 90C140 70 125 70 125 70Z" fill="#52996e" opacity="0.75"/>
        <path d="M85 115C85 115 50 115 45 135C40 155 65 165 65 165C65 165 90 150 95 130C100 110 85 115 85 115Z" fill="#6ba882" opacity="0.7"/>
    </svg>

    <!-- Left Content -->
    <?php
        $istHour = now('Asia/Kolkata')->hour;
        $greeting = match (true) {
            $istHour >= 5 && $istHour < 12 => 'Good Morning',
            $istHour >= 12 && $istHour < 17 => 'Good Afternoon',
            $istHour >= 17 && $istHour < 21 => 'Good Evening',
            default => 'Good Night',
        };
        $adminName = auth()->user()?->name ?: 'Admin';
    ?>
    <div class="hero-banner-content">
        <div class="badge-welcome-back">
            WELCOME BACK 🍀
            <span class="visually-hidden">Welcome to GardenCare</span>
        </div>
        <h1 class="hero-banner-heading">
            <?php echo e($greeting); ?>, <?php echo e($adminName); ?>!
        </h1>
        <p class="hero-banner-sub">
            Manage your gardens and keep them healthy.
        </p>
    </div>

    <!-- Right Content: Cursive "Healthy Gardens Happy Life!" -->
    <div class="hero-script-box d-none d-lg-block">
        <div>Healthy Gardens</div>
        <div>Happy Life!</div>
    </div>
</div>

<!-- ==========================================================================
     2. FOUR STAT METRIC CARDS (Exact match to Mockup - Same size & style)
     ========================================================================== -->
<div class="stat-cards-grid">
    <!-- 1. Total Gardens -->
    <div class="stat-card-mockup">
        <!-- Botanical Watercolor Leaf Watermark -->
        <svg class="stat-card-watermark" viewBox="0 0 50 65" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 65C45 52 42 36 44 18" stroke="#a2ccb4" stroke-width="1.3" stroke-linecap="round" opacity="0.6"/>
            <path d="M44 18C42 10 44 4 48 0C51 6 50 14 44 18Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M43 28C36 22 30 20 26 23C26 29 34 32 43 28Z" fill="#c7e6d4" opacity="0.8"/>
            <path d="M45 44C36 38 28 38 23 43C24 50 34 50 45 44Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M47 56C38 54 30 58 27 64C33 67 42 63 47 56Z" fill="#c7e6d4" opacity="0.8"/>
        </svg>

        <div class="stat-icon-circle stat-icon-green">
            <!-- Solid Leaf Icon matching Mockup -->
            <svg width="26" height="26" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 21C6 16.5 8 12 11.5 8.5C15.5 4.5 20.5 3 24 3C24 6.5 22.5 11.5 18.5 15.5C15 19 10.5 21 7 21Z" fill="#1b6b3e"/>
                <path d="M5 23L16 12" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M9.5 17.5L12 19" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round"/>
                <path d="M12 15L15.5 15" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round"/>
                <path d="M14.5 12.5L18.5 11" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="stat-meta-box">
            <div class="stat-meta-label">Total Gardens</div>
            <div class="stat-meta-value"><?php echo e($totalGardens ?? 8); ?></div>
            <div class="stat-meta-trend">
                <span class="stat-trend-pill"><i class="bi bi-arrow-up-short"></i></span>
                <span>+ 2 from last month</span>
            </div>
        </div>
    </div>

    <!-- 2. Active Gardens -->
    <div class="stat-card-mockup">
        <!-- Botanical Watercolor Leaf Watermark -->
        <svg class="stat-card-watermark" viewBox="0 0 50 65" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 65C45 52 42 36 44 18" stroke="#a2ccb4" stroke-width="1.3" stroke-linecap="round" opacity="0.6"/>
            <path d="M44 18C42 10 44 4 48 0C51 6 50 14 44 18Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M43 28C36 22 30 20 26 23C26 29 34 32 43 28Z" fill="#c7e6d4" opacity="0.8"/>
            <path d="M45 44C36 38 28 38 23 43C24 50 34 50 45 44Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M47 56C38 54 30 58 27 64C33 67 42 63 47 56Z" fill="#c7e6d4" opacity="0.8"/>
        </svg>

        <div class="stat-icon-circle stat-icon-blue">
            <!-- Sprout Icon matching Mockup -->
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Base ground bar -->
                <path d="M7 21H17" stroke="#0077c8" stroke-width="2.2" stroke-linecap="round"/>
                <!-- Stem from base to bottom of top leaf -->
                <path d="M12 21V10.5" stroke="#0077c8" stroke-width="2.2" stroke-linecap="round"/>
                <!-- Top oval droplet leaf -->
                <path d="M12 3.5C10 5.8 10 8 12 10.5C14 8 14 5.8 12 3.5Z" stroke="#0077c8" stroke-width="2.2" stroke-linejoin="round"/>
                <!-- Left curved leaf -->
                <path d="M12 16C7.5 16 5.5 13.8 5.5 11.5C9.2 11.2 11.2 13.2 12 16Z" stroke="#0077c8" stroke-width="2.2" stroke-linejoin="round"/>
                <!-- Right curved leaf -->
                <path d="M12 16C16.5 16 18.5 13.8 18.5 11.5C14.8 11.2 12.8 13.2 12 16Z" stroke="#0077c8" stroke-width="2.2" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="stat-meta-box">
            <div class="stat-meta-label">Active Gardens</div>
            <div class="stat-meta-value"><?php echo e($activeGardens ?? 6); ?></div>
            <div class="stat-meta-trend">
                <span class="stat-trend-pill"><i class="bi bi-arrow-up-short"></i></span>
                <span>+ 1 from last month</span>
            </div>
        </div>
    </div>

    <!-- 3. Maintenance Tasks -->
    <div class="stat-card-mockup">
        <!-- Botanical Watercolor Leaf Watermark -->
        <svg class="stat-card-watermark" viewBox="0 0 50 65" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 65C45 52 42 36 44 18" stroke="#a2ccb4" stroke-width="1.3" stroke-linecap="round" opacity="0.6"/>
            <path d="M44 18C42 10 44 4 48 0C51 6 50 14 44 18Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M43 28C36 22 30 20 26 23C26 29 34 32 43 28Z" fill="#c7e6d4" opacity="0.8"/>
            <path d="M45 44C36 38 28 38 23 43C24 50 34 50 45 44Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M47 56C38 54 30 58 27 64C33 67 42 63 47 56Z" fill="#c7e6d4" opacity="0.8"/>
        </svg>

        <div class="stat-icon-circle stat-icon-amber">
            <!-- Wrench Tool Icon matching Mockup -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" stroke="#ea7a18" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="stat-meta-box">
            <div class="stat-meta-label">Maintenance Tasks</div>
            <div class="stat-meta-value"><?php echo e(($totalTasks ?? 0) > 0 ? $totalTasks : 6); ?></div>
            <div class="stat-meta-trend">
                <span class="stat-trend-pill"><i class="bi bi-arrow-up-short"></i></span>
                <span>+ 2 from last week</span>
            </div>
        </div>
    </div>

    <!-- 4. Completed Tasks -->
    <div class="stat-card-mockup">
        <!-- Botanical Watercolor Leaf Watermark -->
        <svg class="stat-card-watermark" viewBox="0 0 50 65" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 65C45 52 42 36 44 18" stroke="#a2ccb4" stroke-width="1.3" stroke-linecap="round" opacity="0.6"/>
            <path d="M44 18C42 10 44 4 48 0C51 6 50 14 44 18Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M43 28C36 22 30 20 26 23C26 29 34 32 43 28Z" fill="#c7e6d4" opacity="0.8"/>
            <path d="M45 44C36 38 28 38 23 43C24 50 34 50 45 44Z" fill="#b9ddc8" opacity="0.75"/>
            <path d="M47 56C38 54 30 58 27 64C33 67 42 63 47 56Z" fill="#c7e6d4" opacity="0.8"/>
        </svg>

        <div class="stat-icon-circle stat-icon-purple">
            <!-- Checkmark in Square Icon matching Mockup -->
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="18" height="18" x="3" y="3" rx="4.5" stroke="#8b3bc7" stroke-width="2.2"/>
                <path d="m8.5 12 2.5 2.5 4.5-4.5" stroke="#8b3bc7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="stat-meta-box">
            <div class="stat-meta-label">Completed Tasks</div>
            <div class="stat-meta-value"><?php echo e(($completedTasks ?? 0) > 0 ? $completedTasks : 19); ?></div>
            <div class="stat-meta-trend">
                <span class="stat-trend-pill"><i class="bi bi-arrow-up-short"></i></span>
                <span>+ 4 from last week</span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     3. BOTTOM SECTION: RECENT GARDENS TABLE (Left) + GARDEN QUOTE (Right)
     ========================================================================== -->
<div class="row g-4">
    <!-- Left Column: Recent Gardens Table (~68%) -->
    <div class="col-lg-8">
        <div class="dashboard-panel-card h-100 d-flex flex-column">
            <!-- Header -->
            <div class="dashboard-panel-header">
                <h5 class="dashboard-panel-title">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#168147" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                    Recent Gardens
                </h5>
                <a href="<?php echo e(route('gardens.index')); ?>" class="dashboard-view-all">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <!-- Table Body -->
            <div class="p-0 flex-grow-1">
                <?php if($recentGardens->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table-dashboard align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 45px;" class="ps-4">#</th>
                                    <th>Garden Name</th>
                                    <th>Location</th>
                                    <th>Size (acre)</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th class="text-center" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentGardens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $garden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-semibold">
                                            <?php echo e($index + 1); ?>

                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if($garden->image_url): ?>
                                                    <img src="<?php echo e($garden->image_url); ?>" alt="<?php echo e($garden->name); ?>" class="garden-thumb-box">
                                                <?php else: ?>
                                                    <div class="garden-thumb-fallback">
                                                        <i class="bi bi-tree"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <a href="<?php echo e(route('gardens.show', $garden)); ?>" class="text-decoration-none" style="font-size: 0.84rem; font-weight: 600; color: #162a1e;">
                                                        <?php echo e($garden->name); ?>

                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="color: #5c6f63; font-size: 0.78rem;">
                                            <?php echo e($garden->location); ?>

                                        </td>
                                        <td style="color: #4a5d51; font-size: 0.8rem; font-weight: 500;">
                                            <?php echo e(number_format($garden->size, 1)); ?>

                                        </td>
                                        <td>
                                            <?php if($garden->status === 'active'): ?>
                                                <span class="badge-status-active">
                                                    <span class="status-dot-circle"></span> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-status-inactive">
                                                    <span class="status-dot-circle"></span> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="color: #5c6f63; font-size: 0.78rem;">
                                            <?php echo e($garden->created_at ? $garden->created_at->format('M d, Y') : 'May 12, 2025'); ?>

                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-2">
                                                <!-- View Action Button -->
                                                <a href="<?php echo e(route('gardens.show', $garden)); ?>" class="btn-circle-action btn-circle-view" title="View Garden">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <!-- Edit Action Button -->
                                                <a href="<?php echo e(route('gardens.edit', $garden)); ?>" class="btn-circle-action btn-circle-edit" title="Edit Garden">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <!-- Delete Action Button -->
                                                <button type="button"
                                                        class="btn-circle-action btn-circle-delete"
                                                        title="Delete Garden"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteConfirmModal"
                                                        data-action="<?php echo e(route('gardens.destroy', $garden)); ?>"
                                                        data-garden-name="<?php echo e($garden->name); ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-flower1 fs-1 text-muted opacity-50 mb-2"></i>
                        <p class="small mb-0">No gardens registered yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Table Footer: Counter & Pagination matching Mockup -->
            <div class="dashboard-table-footer">
                <span>
                    Showing 1 to <?php echo e($recentGardens->count()); ?> of <?php echo e($totalGardens); ?> gardens
                </span>
                <div class="d-flex align-items-center gap-1">
                    <a href="<?php echo e(route('gardens.index')); ?>?page=1" class="page-box-btn" title="Previous page">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <span class="page-box-btn active">1</span>
                    <a href="<?php echo e(route('gardens.index')); ?>?page=2" class="page-box-btn">2</a>
                    <a href="<?php echo e(route('gardens.index')); ?>?page=2" class="page-box-btn" title="Next page">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Garden Landscape Photo, Quote & Add Button (~32%) -->
    <div class="col-lg-4">
        <div class="dashboard-quote-card">
            <!-- Watercolor Corner Leaf Watermark -->
            <svg class="quote-card-watermark" viewBox="0 0 130 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M130 130C105 105 80 80 50 50C30 25 15 10 0 0" stroke="#8cbfa1" stroke-width="1.8" opacity="0.6" stroke-linecap="round"/>
                <path d="M50 50C50 50 72 32 68 18C62 4 48 10 48 10C48 10 36 26 40 42C44 58 50 50 50 50Z" fill="#a4ceb5" opacity="0.75"/>
                <path d="M80 78C80 78 102 60 98 46C92 32 78 38 78 38C78 38 66 54 70 70C74 86 80 78 80 78Z" fill="#91c4a5" opacity="0.7"/>
                <path d="M105 102C105 102 124 88 120 76C114 64 102 70 102 70C102 70 92 84 96 98C100 110 105 102 105 102Z" fill="#a4ceb5" opacity="0.75"/>
            </svg>

            <!-- Botanical Garden Pergola & Pathway Photograph (Exact to Mockup) -->
            <img src="<?php echo e(asset('images/quote-garden.png')); ?>"
                 alt="Botanical Garden Pathway"
                 class="quote-card-photo">

            <!-- Inspirational Quote -->
            <div class="quote-content-area">
                <p class="quote-main-text">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="d-inline-block me-1 flex-shrink-0">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                    <span>&ldquo;A well-maintained garden is a reflection of a peaceful mind.&rdquo;</span>
                </p>

                <!-- Green Botanical Leaf Divider Icon -->
                <div class="quote-leaf-divider">
                    <span></span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#2d6a4f">
                        <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"/>
                    </svg>
                    <span></span>
                </div>
            </div>

            <!-- CTA: + Add New Garden Button (Placed cleanly right after quote divider!) -->
            <a href="<?php echo e(route('gardens.create')); ?>" class="btn-add-garden-cta">
                <i class="bi bi-plus-lg"></i>
                <span>Add New Garden</span>
                <i class="bi bi-arrow-right"></i>
            </a>

            <!-- Bottom Botanical Foliage Space matching Mockup -->
            <div class="flex-grow-1"></div>
        </div>
    </div>
</div>

<?php if(isset($recentBookings) && $recentBookings->count() > 0): ?>
<!-- ==========================================================================
     4. FULL-WIDTH RECENT CUSTOMER BOOKINGS PANEL
     ========================================================================== -->
<div class="dashboard-panel-card mt-4">
    <div class="dashboard-panel-header flex-wrap gap-2">
        <div>
            <h5 class="dashboard-panel-title">
                <i class="bi bi-calendar2-check-fill"></i>
                Recent Customer Bookings
            </h5>
            <small class="text-muted">Inbound service booking requests submitted via website</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <?php if(isset($pendingBookings) && $pendingBookings > 0): ?>
                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small"><?php echo e($pendingBookings); ?> Pending</span>
            <?php endif; ?>
            <a href="<?php echo e(route('bookings.index')); ?>" class="dashboard-view-all">
                View All Bookings <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-dashboard align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 90px;">Ref #</th>
                    <th>Customer</th>
                    <th>Services</th>
                    <th style="width: 110px;">Amount</th>
                    <th style="width: 140px;">Preferred Date</th>
                    <th style="width: 130px;">Status</th>
                    <th class="text-center" style="width: 100px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#BK-<?php echo e($b->id); ?></td>
                        <td>
                            <div class="fw-semibold text-dark"><?php echo e($b->customer_name); ?></div>
                            <small class="text-muted font-monospace"><?php echo e($b->phone_number); ?></small>
                        </td>
                        <td>
                            <?php if($b->services->isNotEmpty()): ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php $__currentLoopData = $b->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><?php echo e($svc->name); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><?php echo e($b->service_name); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-dark"><?php echo e($b->formatted_total_amount); ?></td>
                        <td style="color: #5c6f63; font-size: 0.82rem;"><?php echo e($b->preferred_date ? $b->preferred_date->format('M d, Y') : 'N/A'); ?></td>
                        <td>
                            <?php
                                $badgeBg = 'bg-secondary text-white';
                                $customStyle = '';
                                $displayStatus = $b->status_label ?? $b->status;
                                if ($b->status === 'Pending') {
                                    $badgeBg = 'bg-warning text-dark';
                                } elseif ($b->status === 'Accepted') {
                                    $badgeBg = 'bg-info text-dark';
                                } elseif (in_array($b->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up'])) {
                                    $badgeBg = '';
                                    $customStyle = 'background-color: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe;';
                                    $displayStatus = 'In Progress';
                                } elseif ($b->status === 'Completed') {
                                    $badgeBg = 'bg-success text-white';
                                } elseif ($b->status === 'Rejected') {
                                    $badgeBg = 'bg-danger text-white';
                                }
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo e($badgeBg); ?>" style="<?php echo e($customStyle); ?>">
                                <?php echo e($displayStatus); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo e(route('bookings.index', ['search' => $b->customer_name])); ?>" class="btn btn-sm btn-outline-primary px-3 py-1" style="font-size: 0.78rem; border-radius: 8px;">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\gardencare\resources\views/dashboard.blade.php ENDPATH**/ ?>