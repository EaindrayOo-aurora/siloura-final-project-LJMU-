
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* =========================================================
       CSRF CHECK
    ========================================================= */

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $errors['general'] = "Invalid session token. Please refresh and try again.";
    }

    /* =========================================================
       GET FORM DATA
    ========================================================= */

    $username = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    /* =========================================================
       USERNAME VALIDATION
    ========================================================= */

    if (empty($username)) {

        $errors['full_name'] = "Username is required.";

    } elseif (!preg_match("/^[a-zA-Z0-9\s'-]+$/", $username)) {

        $errors['full_name'] = "Username contains invalid characters.";
    }

    /* =========================================================
       EMAIL VALIDATION
    ========================================================= */

    if (empty($email)) {

        $errors['email'] = "Email address is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors['email'] = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $errors['email'] = "This email is already registered.";
            }

            $stmt->close();

        } else {

            $errors['general'] =
                "Database error. Please try again later.";
        }
    }

    /* =========================================================
       PASSWORD VALIDATION
    ========================================================= */

    if (empty($password)) {

        $errors['password'] = "Password is required.";

    } elseif (strlen($password) < 8) {

        $errors['password'] =
            "Password must be at least 8 characters long.";
    }

    /* =========================================================
       CONFIRM PASSWORD VALIDATION
    ========================================================= */

    if (empty($confirm_password)) {

        $errors['confirm_password'] =
            "Please confirm your password.";

    } elseif ($password !== $confirm_password) {

        $errors['confirm_password'] =
            "Passwords do not match.";
    }

    /* =========================================================
       REGISTER USER
    ========================================================= */

    if (empty($errors)) {

        $hashed_password =
            password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password)
             VALUES (?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "sss",
                $username,
                $email,
                $hashed_password
            );

            if ($stmt->execute()) {

                $stmt->close();

                $redirectParam =
                    isset($_GET['redirect'])
                        ? '&redirect=' .
                          urlencode($_GET['redirect'])
                        : '';

                header(
                    "Location: login.php?registered=1" .
                    $redirectParam
                );

                exit();

            } else {

                $errors['general'] =
                    "An error occurred during registration. Please try again.";
            }

            $stmt->close();

        } else {

            $errors['general'] =
                "Database error. Please try again later.";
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

    <title>Siloura - Join Siloura</title>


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

    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    <!-- NAVBAR -->

    <link
        rel="stylesheet"
        href="nav.css"
    >


    <style>

        /* =====================================================
           VARIABLES
        ====================================================== */

        :root {

            --primary-pink: #e8537a;
            --primary-hover: #d44268;
            --bg-aesthetic-pink: #fbf0f3;
            --card-bg: #ffffff;
            --text-dark: #231d20;
            --text-muted: #8c8286;
            --border-color: #f1e6e9;
            --input-bg: #fffcfd;

            --font-serif:
                'Playfair Display',
                Georgia,
                serif;

            --font-sans:
                'Plus Jakarta Sans',
                sans-serif;

            --success-green: #2ecc71;
            --error-red: #d93856;
        }


        /* =====================================================
           GLOBAL
        ====================================================== */

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family:
                var(--font-sans);

            background:
                var(--bg-aesthetic-pink);

            color:
                var(--text-dark);

            min-height: 100vh;

            overflow-x: hidden;
        }


        /* =====================================================
           MAIN CONTAINER
        ====================================================== */

        .main-container {

            display: flex;

            min-height:
                calc(100vh - 65px);
        }


        /* =====================================================
           HERO
        ====================================================== */

        .hero-section {

            flex: 1.1;

            background:
                linear-gradient(
                    135deg,
                    rgba(80, 20, 40, 0.5),
                    rgba(200, 70, 110, 0.4)
                ),
                url(
                    'Index images/reg.jpg'
                )
                center/cover no-repeat;

            padding: 4rem;

            display: flex;

            flex-direction: column;

            justify-content: flex-end;

            color: white;

            position: relative;
        }


        .hero-content {

            max-width: 520px;

            margin-bottom: 2rem;

            animation:
                fadeInUp 0.8s ease-out;
        }


        .hero-tag {

            display: inline-flex;

            align-items: center;

            gap: 0.4rem;

            background:
                rgba(255,255,255,0.18);

            backdrop-filter:
                blur(10px);

            padding:
                0.4rem 1rem;

            border-radius: 50px;

            font-size: 0.8rem;

            font-weight: 600;

            letter-spacing: 0.5px;

            margin-bottom: 1.5rem;

            border:
                1px solid
                rgba(255,255,255,0.25);
        }


        .hero-title {

            font-family:
                var(--font-serif);

            font-size:
                3.5rem;

            line-height:
                1.15;

            margin-bottom:
                1.5rem;

            font-weight:
                500;
        }


        .hero-title em {
            font-style: italic;
        }


        .hero-description {

            font-size:
                1.05rem;

            line-height:
                1.5;

            color:
                #f7ebef;

            max-width:
                440px;

            margin-bottom:
                2rem;
        }


        /* =====================================================
           SOCIAL PROOF
        ====================================================== */

        .social-proof {

            display: flex;

            align-items: center;

            gap: 1rem;

            animation:
                fadeInUp 1s ease-out;
        }


        .avatar-group {

            display: flex;
        }


        .avatar-group img {

            width: 36px;

            height: 36px;

            border-radius: 50%;

            border:
                2px solid white;

            margin-left: -10px;

            object-fit: cover;
        }


        .avatar-group img:first-child {
            margin-left: 0;
        }


        .social-proof span {

            font-size:
                0.9rem;

            font-weight:
                500;

            color:
                #f7ebef;
        }


        /* =====================================================
           FORM SECTION
        ====================================================== */

        .form-section {

            flex: 0.9;

            background:
                var(--bg-aesthetic-pink);

            display: flex;

            align-items: center;

            justify-content: center;

            padding:
                2.5rem 2rem;
        }


        .form-card-frame {

            width: 100%;

            max-width:
                460px;

            background:
                var(--card-bg);

            border-radius:
                24px;

            padding:
                2.2rem;

            box-shadow:
                0 16px 40px
                rgba(220,140,160,0.18);

            border:
                1px solid
                rgba(241,230,233,0.9);

            animation:
                fadeInUp 0.7s ease-out;
        }


        /* =====================================================
           HEADER
        ====================================================== */

        .form-header {

            margin-bottom:
                1.2rem;
        }


        .sub-header {

            text-transform:
                uppercase;

            font-size:
                0.75rem;

            letter-spacing:
                1.5px;

            color:
                var(--text-muted);

            font-weight:
                700;

            margin-bottom:
                0.4rem;

            display:
                block;
        }


        .form-title {

            font-family:
                var(--font-serif);

            font-size:
                2.2rem;

            color:
                var(--text-dark);

            font-weight:
                600;
        }


        /* =====================================================
           FORM GROUP
        ====================================================== */

        .form-group {

            margin-bottom:
                1rem;

            position:
                relative;
        }


        .form-group label {

            display:
                block;

            text-transform:
                uppercase;

            font-size:
                0.72rem;

            letter-spacing:
                1px;

            font-weight:
                700;

            color:
                var(--text-muted);

            margin-bottom:
                0.4rem;
        }


        /* =====================================================
           INPUT CONTROL
        ====================================================== */

        .input-control {

            position:
                relative;

            display:
                flex;

            align-items:
                center;
        }


        .input-control input {

            width: 100%;

            padding:
                0.8rem
                3rem
                0.8rem
                2.7rem;

            border:
                1.5px solid
                var(--border-color);

            background:
                var(--input-bg);

            border-radius:
                12px;

            font-family:
                var(--font-sans);

            font-size:
                0.95rem;

            color:
                var(--text-dark);

            outline: none;

            transition:
                all 0.25s ease;
        }


        .input-control input:focus {

            border-color:
                var(--primary-pink);

            box-shadow:
                0 0 0 4px
                rgba(232,83,122,0.1);

            background:
                white;
        }


        /* =====================================================
           LEFT INPUT ICON
        ====================================================== */

        .input-icon {

            position:
                absolute;

            left:
                1rem;

            color:
                var(--text-muted);

            pointer-events:
                none;

            display:
                flex;

            align-items:
                center;

            z-index: 2;
        }


        /* =====================================================
           ERROR INPUT
        ====================================================== */

        .input-control.has-error input {

            border-color:
                var(--error-red) !important;

            animation:
                shake 0.3s ease-in-out;
        }


        /* =====================================================
           PASSWORD TOGGLE
        ====================================================== */

        .toggle-password {

            position:
                absolute;

            right:
                0.85rem;

            top:
                50%;

            transform:
                translateY(-50%);

            width:
                32px;

            height:
                32px;

            border: none;

            background:
                transparent;

            color:
                var(--text-muted);

            cursor:
                pointer;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            padding: 0;

            z-index: 5;

            transition:
                color 0.2s ease;
        }


        .toggle-password:hover {

            color:
                var(--primary-pink);
        }


        .toggle-password i {

            font-size:
                1rem;
        }


        /* =====================================================
           ERROR MESSAGE
        ====================================================== */

        .error-msg {

            color:
                var(--error-red);

            font-size:
                0.78rem;

            margin-top:
                0.25rem;

            display:
                block;

            font-weight:
                500;

            min-height:
                0;
        }


        /* =====================================================
           PASSWORD RULE
        ====================================================== */

        .password-rules-list {

            list-style:
                none;

            margin:
                0.4rem 0 0;

            padding:
                0.4rem 0.6rem;

            background:
                #fdf8f9;

            border-radius:
                8px;

            border:
                1px solid
                var(--border-color);
        }


        .password-rules-list li {

            font-size:
                0.72rem;

            font-weight:
                500;

            color:
                var(--text-muted);

            display:
                flex;

            align-items:
                center;

            gap:
                0.4rem;

            transition:
                color 0.25s ease;
        }


        .password-rules-list li .rule-icon {

            width:
                10px;

            height:
                10px;

            border-radius:
                50%;

            border:
                1.5px solid
                var(--text-muted);

            display:
                inline-block;

            transition:
                all 0.25s ease;
        }


        .password-rules-list li.valid {

            color:
                var(--text-dark);

            font-weight:
                600;
        }


        .password-rules-list li.valid .rule-icon {

            background:
                var(--success-green);

            border-color:
                var(--success-green);

            box-shadow:
                0 0 0 2px
                rgba(46,204,113,0.15);
        }


        /* =====================================================
           SUBMIT
        ====================================================== */

        .btn-submit {

            width: 100%;

            padding:
                0.9rem;

            background:
                var(--primary-pink);

            color:
                white;

            border: none;

            border-radius:
                50px;

            font-family:
                var(--font-sans);

            font-size:
                0.95rem;

            font-weight:
                600;

            cursor:
                pointer;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            gap:
                0.5rem;

            transition:
                all 0.25s ease;

            margin-top:
                1rem;

            box-shadow:
                0 4px 15px
                rgba(232,83,122,0.25);
        }


        .btn-submit:hover {

            background:
                var(--primary-hover);

            transform:
                translateY(-2px);

            box-shadow:
                0 6px 20px
                rgba(232,83,122,0.35);
        }


        /* =====================================================
           SIGN IN
        ====================================================== */

        .signin-text {

            text-align:
                center;

            margin-top:
                1rem;

            font-size:
                0.88rem;

            color:
                var(--text-muted);
        }


        .signin-text a {

            color:
                var(--primary-pink);

            text-decoration:
                none;

            font-weight:
                600;
        }


        .signin-text a:hover {

            text-decoration:
                underline;
        }


        /* =====================================================
           ANIMATIONS
        ====================================================== */

        @keyframes fadeInUp {

            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        @keyframes shake {

            0%, 100% {
                transform: translateX(0);
            }

            20%, 60% {
                transform: translateX(-5px);
            }

            40%, 80% {
                transform: translateX(5px);
            }
        }


        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 992px) {

            .hero-section {
                display: none;
            }

            .main-container {
                min-height: auto;
            }

            .form-section {

                min-height:
                    calc(100vh - 65px);

                padding:
                    2rem 1rem;
            }

            .form-card-frame {
                max-width:
                    460px;
            }
        }


        @media (max-width: 500px) {

            .form-card-frame {

                padding:
                    1.7rem 1.3rem;

                border-radius:
                    20px;
            }

            .form-title {

                font-size:
                    2rem;
            }
        }

    </style>

</head>


<body>


<!-- =====================================================
     NAVBAR
====================================================== -->

<?php include 'nav.php'; ?>


<!-- =====================================================
     MAIN
====================================================== -->

<div class="main-container">


    <!-- =================================================
         HERO
    ================================================== -->

    <div class="hero-section">

        <div class="hero-content">

            <div class="hero-tag">

                ✨ Personalized fashion awaits

            </div>


            <h1 class="hero-title">

                Your wardrobe,
                <em>perfected.</em>

            </h1>


            <p class="hero-description">

                Create your free account to unlock
                your personal body-type analysis and
                curated outfit recommendations built
                just for your silhouette.

            </p>

        </div>


        <div class="social-proof">

            <div class="avatar-group">

                <img
                    src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=100&auto=format&fit=crop"
                    alt="User"
                >

                <img
                    src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=100&auto=format&fit=crop"
                    alt="User"
                >

                <img
                    src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=100&auto=format&fit=crop"
                    alt="User"
                >

            </div>


            <span>
                Joined by 12,400+ style lovers
            </span>

        </div>

    </div>


    <!-- =================================================
         FORM SECTION
    ================================================== -->

    <div class="form-section">

        <div class="form-card-frame">


            <!-- =============================================
                 HEADER
            ============================================== -->

            <div class="form-header">

                <span class="sub-header">
                    Create Account
                </span>

                <h2 class="form-title">
                    Join Forma
                </h2>

            </div>


            <!-- =============================================
                 GENERAL ERROR
            ============================================== -->

            <?php if (isset($errors['general'])): ?>

                <div
                    class="error-msg"
                    id="generalError"
                    style="margin-bottom: 0.7rem;"
                >
                    <?= htmlspecialchars($errors['general']) ?>
                </div>

            <?php endif; ?>


            <!-- =============================================
                 FORM
            ============================================== -->

            <form
                action="reg.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>"
                method="POST"
                id="regForm"
                novalidate
            >


                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                >


                <!-- =========================================
                     USERNAME
                ========================================== -->

                <div class="form-group">

                    <label for="full_name">
                        Username
                    </label>


                    <div
                        class="input-control <?= isset($errors['full_name']) ? 'has-error' : '' ?>"
                    >

                        <span class="input-icon">

                            <i class="bi bi-person"></i>

                        </span>


                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="e.g. JaneDoe"
                            value="<?= htmlspecialchars($username ?? '') ?>"
                            autocomplete="username"
                            required
                        >

                    </div>


                    <span
                        class="error-msg"
                        id="err_full_name"
                    ><?= htmlspecialchars($errors['full_name'] ?? '') ?></span>

                </div>


                <!-- =========================================
                     EMAIL
                ========================================== -->

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>


                    <div
                        class="input-control <?= isset($errors['email']) ? 'has-error' : '' ?>"
                    >

                        <span class="input-icon">

                            <i class="bi bi-envelope"></i>

                        </span>


                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            value="<?= htmlspecialchars($email ?? '') ?>"
                            autocomplete="email"
                            required
                        >

                    </div>


                    <span
                        class="error-msg"
                        id="err_email"
                    ><?= htmlspecialchars($errors['email'] ?? '') ?></span>

                </div>


                <!-- =========================================
                     PASSWORD
                ========================================== -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>


                    <div
                        class="input-control <?= isset($errors['password']) ? 'has-error' : '' ?>"
                    >

                        <span class="input-icon">

                            <i class="bi bi-lock"></i>

                        </span>


                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="At least 8 characters"
                            autocomplete="new-password"
                            required
                        >


                        <!--
                            HIDDEN PASSWORD
                            = EYE CLOSED
                        -->

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Show password"
                            title="Show password"
                        >

                            <i class="bi bi-eye-slash"></i>

                        </button>

                    </div>


                    <!-- PASSWORD RULE -->

                    <ul class="password-rules-list">

                        <li id="rule_length">

                            <span class="rule-icon"></span>

                            Minimum 8 characters

                        </li>

                    </ul>


                    <span
                        class="error-msg"
                        id="err_password"
                    ><?= htmlspecialchars($errors['password'] ?? '') ?></span>

                </div>


                <!-- =========================================
                     CONFIRM PASSWORD
                ========================================== -->

                <div class="form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>


                    <div
                        class="input-control <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>"
                    >

                        <span class="input-icon">

                            <i class="bi bi-shield-lock"></i>

                        </span>


                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Re-enter password"
                            autocomplete="new-password"
                            required
                        >


                        <!--
                            HIDDEN PASSWORD
                            = EYE CLOSED
                        -->

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="confirm_password"
                            aria-label="Show password"
                            title="Show password"
                        >

                            <i class="bi bi-eye-slash"></i>

                        </button>

                    </div>


                    <span
                        class="error-msg"
                        id="err_confirm_password"
                    ><?= htmlspecialchars($errors['confirm_password'] ?? '') ?></span>

                </div>


                <!-- =========================================
                     SUBMIT
                ========================================== -->

                <button
                    type="submit"
                    class="btn-submit"
                >

                    Create account
                    <span>&rarr;</span>

                </button>


                <!-- =========================================
                     SIGN IN
                ========================================== -->

                <p class="signin-text">

                    Already have an account?

                    <a
                        href="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>"
                    >
                        Sign in
                    </a>

                </p>


            </form>

        </div>

    </div>

</div>


<!-- =====================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =====================================================
       MOBILE NAVBAR
    ====================================================== */

    const menuToggle =
        document.getElementById('menuToggle');

    const navMenu =
        document.getElementById('navMenu');


    if (menuToggle && navMenu) {

        menuToggle.addEventListener(
            'click',
            function (e) {

                e.stopPropagation();

                navMenu.classList.toggle('active');
            }
        );


        document.addEventListener(
            'click',
            function (e) {

                if (
                    !navMenu.contains(e.target) &&
                    !menuToggle.contains(e.target)
                ) {

                    navMenu.classList.remove('active');
                }
            }
        );
    }


    /* =====================================================
       MOBILE DROPDOWN
    ====================================================== */

    const dropdownTriggers =
        document.querySelectorAll(
            '.dropdown-trigger, .user-dropdown .btn-profile'
        );


    dropdownTriggers.forEach(
        function (trigger) {

            trigger.addEventListener(
                'click',
                function (e) {

                    if (window.innerWidth <= 992) {

                        e.preventDefault();
                        e.stopPropagation();

                        const parentDropdown =
                            this.closest('.dropdown');

                        if (parentDropdown) {

                            parentDropdown.classList.toggle(
                                'show-mobile-dropdown'
                            );
                        }
                    }
                }
            );
        }
    );


    /* =====================================================
       PASSWORD EYE TOGGLE
       
       HIDDEN  -> eye-slash
       VISIBLE -> eye
    ====================================================== */

    document
        .querySelectorAll('.toggle-password')
        .forEach(function (button) {


            button.addEventListener(
                'click',
                function () {

                    const targetId =
                        this.getAttribute('data-target');

                    const targetInput =
                        document.getElementById(targetId);

                    const icon =
                        this.querySelector('i');


                    if (!targetInput || !icon) {
                        return;
                    }


                    /* =====================================
                       PASSWORD IS CURRENTLY HIDDEN
                    ====================================== */

                    if (
                        targetInput.type === 'password'
                    ) {

                        /* Show password */

                        targetInput.type =
                            'text';


                        /* Eye OPEN */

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

                    }


                    /* =====================================
                       PASSWORD IS CURRENTLY VISIBLE
                    ====================================== */

                    else {

                        /* Hide password */

                        targetInput.type =
                            'password';


                        /* Eye CLOSED */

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

        });


    /* =====================================================
       ERROR MESSAGE HANDLING
       
       IMPORTANT:
       When user edits an input:
       - Remove old PHP error
       - Remove red border
       - Remove error animation
    ====================================================== */

    const inputs = [

        {
            id: 'full_name',
            errorId: 'err_full_name'
        },

        {
            id: 'email',
            errorId: 'err_email'
        },

        {
            id: 'password',
            errorId: 'err_password'
        },

        {
            id: 'confirm_password',
            errorId: 'err_confirm_password'
        }

    ];


    inputs.forEach(function (item) {


        const input =
            document.getElementById(item.id);

        const error =
            document.getElementById(item.errorId);


        if (!input) {
            return;
        }


        input.addEventListener(
            'input',
            function () {


                /* =========================================
                   REMOVE ORIGINAL ERROR MESSAGE
                ========================================== */

                if (error) {

                    error.textContent = '';

                }


                /* =========================================
                   REMOVE RED INPUT BORDER
                ========================================== */

                const control =
                    input.closest('.input-control');


                if (control) {

                    control.classList.remove(
                        'has-error'
                    );
                }


                /* =========================================
                   REMOVE GENERAL ERROR
                ========================================== */

                const generalError =
                    document.getElementById(
                        'generalError'
                    );


                if (generalError) {

                    generalError.textContent = '';
                }


                /* =========================================
                   CONFIRM PASSWORD CHECK
                ========================================== */

                if (
                    item.id === 'password' ||
                    item.id === 'confirm_password'
                ) {

                    const password =
                        document.getElementById(
                            'password'
                        );

                    const confirmPassword =
                        document.getElementById(
                            'confirm_password'
                        );

                    const confirmError =
                        document.getElementById(
                            'err_confirm_password'
                        );

                    const confirmControl =
                        confirmPassword.closest(
                            '.input-control'
                        );


                    if (
                        confirmPassword.value.length > 0 &&
                        password.value !==
                        confirmPassword.value
                    ) {

                        confirmError.textContent =
                            'Passwords do not match.';

                        confirmControl.classList.add(
                            'has-error'
                        );

                    } else {

                        confirmError.textContent = '';

                        confirmControl.classList.remove(
                            'has-error'
                        );
                    }
                }

            }
        );

    });


    /* =====================================================
       PASSWORD LENGTH RULE
    ====================================================== */

    const passwordInput =
        document.getElementById('password');

    const ruleLength =
        document.getElementById('rule_length');


    if (passwordInput && ruleLength) {

        passwordInput.addEventListener(
            'input',
            function () {

                ruleLength.classList.toggle(
                    'valid',
                    this.value.length >= 8
                );

            }
        );


        /* Run once if browser restores value */

        ruleLength.classList.toggle(
            'valid',
            passwordInput.value.length >= 8
        );
    }


    /* =====================================================
       FORM SUBMIT VALIDATION
       
       This prevents old PHP errors from being shown
       unnecessarily when the user fixes the form.
    ====================================================== */

    const form =
        document.getElementById('regForm');


    if (form) {

        form.addEventListener(
            'submit',
            function (event) {


                let valid = true;


                /* =========================================
                   USERNAME
                ========================================== */

                const username =
                    document.getElementById(
                        'full_name'
                    );

                const usernameError =
                    document.getElementById(
                        'err_full_name'
                    );


                if (
                    !username.value.trim()
                ) {

                    usernameError.textContent =
                        'Username is required.';

                    username
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;
                }


                /* =========================================
                   EMAIL
                ========================================== */

                const email =
                    document.getElementById(
                        'email'
                    );

                const emailError =
                    document.getElementById(
                        'err_email'
                    );


                if (!email.value.trim()) {

                    emailError.textContent =
                        'Email address is required.';

                    email
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;

                } else if (
                    !email.validity.valid
                ) {

                    emailError.textContent =
                        'Please enter a valid email address.';

                    email
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;
                }


                /* =========================================
                   PASSWORD
                ========================================== */

                const password =
                    document.getElementById(
                        'password'
                    );

                const passwordError =
                    document.getElementById(
                        'err_password'
                    );


                if (!password.value) {

                    passwordError.textContent =
                        'Password is required.';

                    password
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;

                } else if (
                    password.value.length < 8
                ) {

                    passwordError.textContent =
                        'Password must be at least 8 characters long.';

                    password
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;
                }


                /* =========================================
                   CONFIRM PASSWORD
                ========================================== */

                const confirmPassword =
                    document.getElementById(
                        'confirm_password'
                    );

                const confirmError =
                    document.getElementById(
                        'err_confirm_password'
                    );


                if (!confirmPassword.value) {

                    confirmError.textContent =
                        'Please confirm your password.';

                    confirmPassword
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;

                } else if (
                    password.value !==
                    confirmPassword.value
                ) {

                    confirmError.textContent =
                        'Passwords do not match.';

                    confirmPassword
                        .closest('.input-control')
                        .classList.add(
                            'has-error'
                        );

                    valid = false;
                }


                if (!valid) {

                    event.preventDefault();

                }

            }
        );

    }

});

</script>


</body>
</html>
