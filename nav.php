
<?php
// =========================================================
// NAVBAR SESSION VARIABLES
// =========================================================

$is_logged_in = isset($_SESSION['user_id']);

$nav_user_name = $_SESSION['username'] ?? '';
$nav_user_email = $_SESSION['email'] ?? '';
$nav_user_body_type = $_SESSION['body_type'] ?? null;


// =========================================================
// CURRENT PAGE
// =========================================================

$current_page = basename($_SERVER['PHP_SELF']);


// =========================================================
// ACTIVE PAGE HELPERS
// =========================================================

$is_home = ($current_page === 'index.php');

$is_measurement = ($current_page === 'measurement.php');

$is_recommendation = ($current_page === 'recommendation.php');

$is_profile = ($current_page === 'profile.php');

$is_favorites = ($current_page === 'favorites.php');

$is_login = ($current_page === 'login.php');

$is_register = ($current_page === 'reg.php');


// =========================================================
// QUIZ PAGES
// Quizzes tab will stay active on these pages
// =========================================================

$quiz_pages = [
    'personality.php',
    'scenario.php'
];

$is_quizzes = in_array($current_page, $quiz_pages, true);


// =========================================================
// EXPLORE PAGES
// Explore tab will stay active on these pages
// =========================================================

$explore_pages = [
    'Casual.php',
    'Minimalistic.php',
    'oldmoney.php',
    'Street.php'
];

$is_explore = in_array($current_page, $explore_pages, true);

?>

<nav class="navbar">

    <!-- =====================================================
         BRAND
    ====================================================== -->

    <a
        href="index.php"
        class="brand-logo"
    >
        SILOURA
    </a>


    <!-- =====================================================
         MOBILE MENU BUTTON
    ====================================================== -->

    <button
        class="mobile-menu-btn"
        id="menuToggle"
        type="button"
        aria-label="Toggle navigation"
        aria-expanded="false"
    >
        ☰
    </button>


    <!-- =====================================================
         NAVIGATION WRAPPER
    ====================================================== -->

    <div
        class="nav-menu-wrapper"
        id="navMenu"
    >

        <!-- =================================================
             MAIN NAVIGATION
        ================================================== -->

        <ul class="nav-links">


            <!-- =============================================
                 HOME
            ============================================== -->

            <li>

                <a
                    href="index.php"
                    class="<?= $is_home ? 'active' : '' ?>"
                >
                    Home
                </a>

            </li>


            <!-- =============================================
                 BODY SHAPE ANALYSIS
            ============================================== -->

            <?php if (!$nav_user_body_type): ?>

                <?php if ($is_logged_in): ?>

                    <li>

                        <a
                            href="measurement.php"
                            class="<?= $is_measurement ? 'active' : '' ?>"
                        >
                            Body Shape Analysis
                        </a>

                    </li>

                <?php else: ?>

                    <li>

                        <a
                            href="login.php?redirect=measurement.php&msg=shape_req"
                        >
                            Body Shape Analysis 🔒
                        </a>

                    </li>

                <?php endif; ?>

            <?php endif; ?>


            <!-- =============================================
                 EXPLORE DROPDOWN
            ============================================== -->

            <li class="dropdown">

                <span
                    class="dropdown-trigger <?= $is_explore ? 'active' : '' ?>"
                    aria-hidden="true"
                >
                    Explore ▾
                </span>


                <ul class="dropdown-menu">

                    <!-- =====================================
                         EXPLORE BODY TYPES
                    ====================================== -->

                    <li>

                        <a href="index.php#body-types">
                            Explore Body Types
                        </a>

                    </li>


                    <!-- =====================================
                         EXPLORE FASHION STYLES
                    ====================================== -->

                    <li>

                        <a href="index.php#aesthetics">
                            Explore Fashion Styles
                        </a>

                    </li>

                </ul>

            </li>


            <!-- =============================================
                 QUIZZES
            ============================================== -->

            <li>

                <a
                    href="index.php#quizzes-section"
                    class="<?= $is_quizzes ? 'active' : '' ?>"
                >
                    Quizzes
                </a>

            </li>


            <!-- =============================================
                 ABOUT US
            ============================================== -->

            <li>

                <a href="index.php#about-us">
                    About Us
                </a>

            </li>


            <!-- =============================================
                 RECOMMENDATION
            ============================================== -->

            <?php if ($is_logged_in && $nav_user_body_type): ?>

                <li>

                    <a
                        href="recommendation.php"
                        class="<?= $is_recommendation ? 'active' : '' ?>"
                    >
                        ✨ Recommendation
                    </a>

                </li>

            <?php endif; ?>

        </ul>


        <!-- =================================================
             RIGHT SIDE
        ================================================== -->

        <div class="nav-right">


            <?php if ($is_logged_in): ?>


                <!-- =========================================
                     USER PROFILE DROPDOWN
                ========================================== -->

                <div class="dropdown user-dropdown">


                    <!-- =====================================
                         PROFILE TRIGGER
                    ====================================== -->

                    <span
                        class="btn-profile <?= ($is_profile || $is_favorites) ? 'active' : '' ?>"
                        id="profileTrigger"
                        aria-hidden="true"
                    >


                        <!-- USER ICON -->

                        <svg
                            width="15"
                            height="15"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >

                            <path
                                d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                            ></path>

                            <circle
                                cx="12"
                                cy="7"
                                r="4"
                            ></circle>

                        </svg>


                        <?= htmlspecialchars($nav_user_name) ?>


                        <span class="profile-arrow">
                            ▾
                        </span>

                    </span>


                    <!-- =====================================
                         PROFILE DROPDOWN MENU
                    ====================================== -->

                    <ul class="dropdown-menu">


                        <!-- =================================
                             USER INFORMATION
                        ================================== -->

                        <li class="dropdown-info">

                            <strong>
                                <?= htmlspecialchars($nav_user_name) ?>
                            </strong>


                            <span>
                                <?= htmlspecialchars($nav_user_email) ?>
                            </span>


                            <span class="user-body-tag">

                                Body Type:

                                <?= $nav_user_body_type
                                    ? htmlspecialchars($nav_user_body_type)
                                    : 'Not Calculated'
                                ?>

                            </span>

                        </li>


                        <!-- =================================
                             YOUR BODY TYPE
                        ================================== -->

                        <li>

                            <a
                                href="profile.php"
                                class="<?= $is_profile ? 'active' : '' ?>"
                            >
                                ✨ Your Body Type
                            </a>

                        </li>


                        <!-- =================================
                             SAVED OUTFITS
                        ================================== -->

                        <li>

                            <a
                                href="favorites.php"
                                class="<?= $is_favorites ? 'active' : '' ?>"
                            >
                                💖 Saved Outfits
                            </a>

                        </li>


                        <!-- =================================
                             MOBILE LOGOUT
                        ================================== -->

                        <li class="mobile-only-logout">

                            <a
                                href="logout.php"
                                class="logout-mobile-link"
                            >
                                Logout
                            </a>

                        </li>

                    </ul>

                </div>


                <!-- =========================================
                     DESKTOP LOGOUT
                ========================================== -->

                <a
                    href="logout.php"
                    class="btn-logout desktop-only"
                >
                    Logout
                </a>


            <?php else: ?>


                <!-- =========================================
                     LOGIN
                ========================================== -->

                <a
                    href="login.php"
                    class="btn-login <?= $is_login ? 'active' : '' ?>"
                >
                    Log in
                </a>


                <!-- =========================================
                     JOIN FREE
                ========================================== -->

                <a
                    href="reg.php"
                    class="btn-join-free <?= $is_register ? 'active' : '' ?>"
                >
                    Join free
                </a>


            <?php endif; ?>


        </div>

    </div>

</nav>

