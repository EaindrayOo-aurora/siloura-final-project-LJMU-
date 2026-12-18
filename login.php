
<?php
session_start();

// Initialize CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'db.php';

$error = "";
$email = "";

$redirectTarget = $_GET['redirect'] ?? $_POST['redirect'] ?? '';
$msgParam = $_GET['msg'] ?? '';

// Check if user reached login page via clicking locked Body Shape Analysis
$showShapeNotice = (
    $msgParam === 'shape_req' ||
    strpos($redirectTarget, 'measurement') !== false
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF validation
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {

        $error = "Invalid request token. Please try again.";

    } else {

        $submittedEmail = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Keep email in the input if login fails
        $email = $submittedEmail;

        if (
            empty($submittedEmail) ||
            empty($password)
        ) {

            $error = "Please enter both your email and password.";

        } else {

            $stmt = $conn->prepare("
                SELECT
                    user_id,
                    username,
                    password,
                    body_type
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

            if ($stmt) {

                $stmt->bind_param(
                    "s",
                    $submittedEmail
                );

                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows === 1) {

                    $stmt->bind_result(
                        $id,
                        $username,
                        $hashed_password,
                        $body_type
                    );

                    $stmt->fetch();

                    if (
                        password_verify(
                            $password,
                            $hashed_password
                        )
                    ) {

                        // Regenerate session ID after successful login
                        session_regenerate_id(true);

                        $_SESSION['user_id'] = $id;
                        $_SESSION['username'] = $username;
                        $_SESSION['email'] = $submittedEmail;
                        $_SESSION['body_type'] = $body_type;

                        // Redirect to requested page
                        if (!empty($redirectTarget)) {

                            header(
                                "Location: " . $redirectTarget
                            );

                        } else {

                            header(
                                "Location: index.php"
                            );
                        }

                        exit();

                    } else {

                        $error = "Invalid email or password.";
                    }

                } else {

                    $error = "Invalid email or password.";
                }

                $stmt->close();

            } else {

                $error = "Database error. Please try again later.";
            }
        }
    }
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Siloura - Sign in</title>


    <!-- =====================================================
         GOOGLE FONTS
    ====================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- =====================================================
         BOOTSTRAP 5
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    <!-- NAVBAR CSS -->

    <link
        rel="stylesheet"
        href="nav.css"
    >


    <style>

        :root {

            --primary-pink: #e8537a;

            --primary-hover: #d44268;

            --bg-aesthetic-pink: #fbf0f3;
        }


        /* =====================================================
           BODY
        ====================================================== */

        body {

            font-family:
                'Plus Jakarta Sans',
                sans-serif;

            background-color:
                var(--bg-aesthetic-pink);
        }


        /* =====================================================
           SERIF FONT
        ====================================================== */

        .font-serif {

            font-family:
                'Playfair Display',
                Georgia,
                serif;
        }


        /* =====================================================
           HERO
        ====================================================== */

        .hero-section {

            background:
                linear-gradient(
                    135deg,
                    rgba(80, 20, 40, 0.5),
                    rgba(200, 70, 110, 0.4)
                ),
                url(
                    'Index images/login.jpg'
                )
                center/cover
                no-repeat;
        }


        /* =====================================================
           PINK BUTTON
        ====================================================== */

        .btn-pink {

            background-color:
                var(--primary-pink);

            color:
                #ffffff;

            border:
                none;

            border-radius:
                50px;
        }


        .btn-pink:hover {

            background-color:
                var(--primary-hover);

            color:
                #ffffff;
        }


        /* =====================================================
           PINK TEXT
        ====================================================== */

        .text-pink {

            color:
                var(--primary-pink);
        }


        /* =====================================================
           INPUT FOCUS
        ====================================================== */

        .form-control:focus {

            border-color:
                var(--primary-pink);

            box-shadow:
                0 0 0 0.2rem
                rgba(
                    232,
                    83,
                    122,
                    0.10
                );
        }


        /* =====================================================
           JOIN FREE LINK
        ====================================================== */

        .join-free-link {

            color:
                var(--primary-pink);

            text-decoration:
                none;

            font-weight:
                600;
        }


        .join-free-link:hover {

            color:
                var(--primary-hover);

            text-decoration:
                underline;
        }


        /* =====================================================
           PASSWORD TOGGLE
        ====================================================== */

        .toggle-password {

            cursor:
                pointer;

            color:
                #8c8286;

            background-color:
                #f8f9fa;
        }


        .toggle-password:hover {

            color:
                var(--primary-pink);
        }


        .toggle-password:focus {

            box-shadow:
                none;
        }


        /* =====================================================
           ALERT
        ====================================================== */

        .login-alert {

            font-size:
                0.82rem;

            font-weight:
                600;
        }


        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 991.98px) {

            .form-card {

                max-width:
                    460px;
            }
        }

    </style>

</head>


<body class="min-vh-100 d-flex flex-column">


    <!-- ======================================================
         NAVBAR
    ======================================================= -->

    <?php include 'nav.php'; ?>


    <!-- ======================================================
         MAIN CONTENT
    ======================================================= -->

    <div
        class="container-fluid p-0 flex-grow-1 d-flex"
    >

        <div
            class="row g-0 w-100 min-vh-100"
        >


            <!-- ==================================================
                 HERO SECTION
            =================================================== -->

            <div
                class="col-lg-6
                       d-none
                       d-lg-flex
                       flex-column
                       justify-content-between
                       p-5
                       hero-section
                       text-white"
            >

                <div
                    class="mt-auto mb-4"
                    style="max-width: 520px;"
                >

                    <span
                        class="badge
                               rounded-pill
                               bg-white
                               bg-opacity-25
                               border
                               border-white
                               border-opacity-25
                               px-3
                               py-2
                               mb-3
                               fw-semibold"
                    >

                        ✨ Welcome back

                    </span>


                    <h1
                        class="font-serif
                               display-3
                               fw-normal
                               mb-3"
                    >

                        Elevate your
                        <em>daily style.</em>

                    </h1>


                    <p
                        class="lead
                               opacity-75"
                    >

                        Log in to view your tailored
                        body-shape insights, saved
                        favorite outfits, and custom
                        style recommendations.

                    </p>

                </div>


                <!-- ==================================================
                     SOCIAL PROOF
                =================================================== -->

                <div
                    class="d-flex
                           align-items-center
                           gap-3"
                >

                    <div class="d-flex">

                        <img
                            src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=100&auto=format&fit=crop"
                            class="rounded-circle
                                   border
                                   border-2
                                   border-white"
                            width="36"
                            height="36"
                            alt="User"
                        >


                        <img
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=100&auto=format&fit=crop"
                            class="rounded-circle
                                   border
                                   border-2
                                   border-white"
                            width="36"
                            height="36"
                            alt="User"
                            style="margin-left: -10px;"
                        >


                        <img
                            src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=100&auto=format&fit=crop"
                            class="rounded-circle
                                   border
                                   border-2
                                   border-white"
                            width="36"
                            height="36"
                            alt="User"
                            style="margin-left: -10px;"
                        >

                    </div>


                    <span
                        class="small opacity-75"
                    >

                        Joined by 12,400+ style lovers

                    </span>

                </div>

            </div>


            <!-- ==================================================
                 FORM SECTION
            =================================================== -->

            <div
                class="col-lg-6
                       d-flex
                       align-items-center
                       justify-content-center
                       p-4"
            >

                <div
                    class="card
                           form-card
                           border-0
                           shadow-lg
                           p-4
                           p-md-5
                           rounded-4"
                    style="
                        max-width: 460px;
                        width: 100%;
                    "
                >


                    <!-- ==================================================
                         FORM HEADER
                    =================================================== -->

                    <div class="mb-4">

                        <span
                            class="text-uppercase
                                   text-muted
                                   fw-bold
                                   small"
                            style="letter-spacing: 1.2px;"
                        >

                            Welcome Back

                        </span>


                        <h2
                            class="font-serif
                                   display-6
                                   fw-semibold
                                   text-dark
                                   mb-0"
                        >

                            Sign in to Forma

                        </h2>

                    </div>


                    <!-- ==================================================
                         BODY SHAPE NOTICE
                    =================================================== -->

                    <?php if ($showShapeNotice): ?>

                        <div
                            class="alert
                                   alert-danger
                                   border-0
                                   bg-danger
                                   bg-opacity-10
                                   text-danger
                                   rounded-3
                                   login-alert
                                   d-flex
                                   align-items-center
                                   gap-2
                                   mb-3"
                        >

                            <i class="bi bi-lock-fill"></i>

                            <span>

                                You have to login first
                                to know your body shape.

                            </span>

                        </div>

                    <?php endif; ?>


                    <!-- ==================================================
                         LOGIN ERROR
                    =================================================== -->

                    <?php if (!empty($error)): ?>

                        <div
                            class="alert
                                   alert-danger
                                   border-0
                                   rounded-3
                                   login-alert
                                   mb-3"
                        >

                            <?php
                            echo htmlspecialchars($error);
                            ?>

                        </div>

                    <?php endif; ?>


                    <!-- ==================================================
                         LOGIN FORM
                    =================================================== -->

                    <form
                        action="login.php"
                        method="POST"
                        id="loginForm"
                        autocomplete="off"
                        novalidate
                    >

                        <!-- CSRF TOKEN -->

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php
                                echo htmlspecialchars(
                                    $_SESSION['csrf_token']
                                );
                            ?>"
                        >


                        <!-- REDIRECT -->

                        <?php if (!empty($redirectTarget)): ?>

                            <input
                                type="hidden"
                                name="redirect"
                                value="<?php
                                    echo htmlspecialchars(
                                        $redirectTarget
                                    );
                                ?>"
                            >

                        <?php endif; ?>


                        <!-- ==================================================
                             EMAIL
                        =================================================== -->

                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label
                                       text-uppercase
                                       text-muted
                                       fw-bold
                                       small"
                            >

                                Email Address

                            </label>


                            <div class="input-group">

                                <span
                                    class="input-group-text
                                           bg-light
                                           border-end-0
                                           text-muted"
                                >

                                    <i
                                        class="bi bi-envelope"
                                    ></i>

                                </span>


                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control
                                           bg-light
                                           border-start-0"
                                    placeholder="you@example.com"
                                    value="<?php
                                        echo htmlspecialchars(
                                            $email
                                        );
                                    ?>"
                                    autocomplete="off"
                                    required
                                >

                            </div>

                        </div>


                        <!-- ==================================================
                             PASSWORD
                        =================================================== -->

                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label
                                       text-uppercase
                                       text-muted
                                       fw-bold
                                       small"
                            >

                                Password

                            </label>


                            <div class="input-group">

                                <!-- LOCK ICON -->

                                <span
                                    class="input-group-text
                                           bg-light
                                           border-end-0
                                           text-muted"
                                >

                                    <i
                                        class="bi bi-lock"
                                    ></i>

                                </span>


                                <!-- PASSWORD INPUT -->

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control
                                           bg-light
                                           border-start-0
                                           border-end-0"
                                    placeholder="Enter your password"
                                    autocomplete="new-password"
                                    required
                                >


                                <!-- ==================================================
                                     EYE TOGGLE
                                =================================================== -->

                                <button
                                    type="button"
                                    class="btn
                                           btn-light
                                           border
                                           border-start-0
                                           text-muted
                                           toggle-password"
                                    data-target="password"
                                    aria-label="Show password"
                                    title="Show password"
                                >

                                    <!--
                                        DEFAULT STATE:

                                        Password = HIDDEN
                                        Eye = CLOSED

                                        bi-eye-slash = CLOSED EYE
                                    -->

                                    <i class="bi bi-eye-slash"></i>

                                </button>

                            </div>

                        </div>


                        <!-- ==================================================
                             SUBMIT BUTTON
                        =================================================== -->

                        <button
                            type="submit"
                            class="btn
                                   btn-pink
                                   w-100
                                   py-2
                                   mt-3
                                   fw-semibold
                                   shadow-sm"
                        >

                            Sign In &rarr;

                        </button>


                        <!-- ==================================================
                             REGISTER LINK
                        =================================================== -->

                        <p
                            class="text-center
                                   text-muted
                                   small
                                   mt-3
                                   mb-0"
                        >

                            Don't have an account?

                            <a
                                href="reg.php<?php
                                    echo !empty($redirectTarget)
                                        ? '?redirect=' . urlencode($redirectTarget)
                                        : '';
                                ?>"
                                class="join-free-link"
                            >

                                Join free

                            </a>

                        </p>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- ======================================================
         BOOTSTRAP JS
    ======================================================= -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>


    <!-- ======================================================
         JAVASCRIPT
    ======================================================= -->

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {


                /* =================================================
                   PASSWORD VISIBILITY TOGGLE

                   DEFAULT:
                   Password hidden
                   → CLOSED EYE

                   CLICK:
                   Password visible
                   → OPEN EYE

                   CLICK AGAIN:
                   Password hidden
                   → CLOSED EYE
                ================================================= */

                const toggleButtons =
                    document.querySelectorAll(
                        '.toggle-password'
                    );


                toggleButtons.forEach(
                    function (button) {

                        button.addEventListener(
                            'click',
                            function () {

                                const targetId =
                                    this.getAttribute(
                                        'data-target'
                                    );

                                const targetInput =
                                    document.getElementById(
                                        targetId
                                    );

                                const icon =
                                    this.querySelector(
                                        'i'
                                    );


                                if (
                                    !targetInput ||
                                    !icon
                                ) {

                                    return;
                                }


                                /*
                                 * PASSWORD IS CURRENTLY HIDDEN
                                 * --------------------------------
                                 * Change:
                                 *
                                 * password → text
                                 * closed eye → open eye
                                 */

                                if (
                                    targetInput.type ===
                                    'password'
                                ) {

                                    // SHOW PASSWORD
                                    targetInput.type =
                                        'text';


                                    // CLOSED EYE → OPEN EYE
                                    icon.classList.remove(
                                        'bi-eye-slash'
                                    );

                                    icon.classList.add(
                                        'bi-eye'
                                    );


                                    this.setAttribute(
                                        'aria-label',
                                        'Hide password'
                                    );

                                    this.setAttribute(
                                        'title',
                                        'Hide password'
                                    );


                                } else {


                                    /*
                                     * PASSWORD IS CURRENTLY VISIBLE
                                     * --------------------------------
                                     * Change:
                                     *
                                     * text → password
                                     * open eye → closed eye
                                     */

                                    // HIDE PASSWORD
                                    targetInput.type =
                                        'password';


                                    // OPEN EYE → CLOSED EYE
                                    icon.classList.remove(
                                        'bi-eye'
                                    );

                                    icon.classList.add(
                                        'bi-eye-slash'
                                    );


                                    this.setAttribute(
                                        'aria-label',
                                        'Show password'
                                    );

                                    this.setAttribute(
                                        'title',
                                        'Show password'
                                    );

                                }

                            }
                        );

                    }
                );


                /* =================================================
                   MOBILE NAVBAR
                ================================================= */

                const menuToggle =
                    document.getElementById(
                        'menuToggle'
                    );

                const navMenu =
                    document.getElementById(
                        'navMenu'
                    );


                if (
                    menuToggle &&
                    navMenu
                ) {

                    menuToggle.addEventListener(
                        'click',
                        function (event) {

                            event.stopPropagation();

                            navMenu.classList.toggle(
                                'active'
                            );

                        }
                    );


                    document.addEventListener(
                        'click',
                        function (event) {

                            if (
                                !navMenu.contains(
                                    event.target
                                ) &&
                                !menuToggle.contains(
                                    event.target
                                )
                            ) {

                                navMenu.classList.remove(
                                    'active'
                                );

                            }

                        }
                    );

                }


                /* =================================================
                   MOBILE DROPDOWN
                ================================================= */

                const dropdownTriggers =
                    document.querySelectorAll(
                        '.dropdown-trigger, .user-dropdown .btn-profile'
                    );


                dropdownTriggers.forEach(
                    function (trigger) {

                        trigger.addEventListener(
                            'click',
                            function (event) {

                                if (
                                    window.innerWidth <=
                                    992
                                ) {

                                    event.preventDefault();

                                    event.stopPropagation();


                                    const parentDropdown =
                                        this.closest(
                                            '.dropdown'
                                        );


                                    if (
                                        parentDropdown
                                    ) {

                                        parentDropdown.classList.toggle(
                                            'show-mobile-dropdown'
                                        );

                                    }

                                }

                            }
                        );

                    }
                );

            }
        );

    </script>

</body>

</html>

