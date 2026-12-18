<?php

session_start();
require_once 'db.php';


/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$user_id = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| FETCH CURRENT USER PROFILE
|--------------------------------------------------------------------------
|
| body_type comes from users table.
| This is the user's CURRENT body type.
|
*/

$username  = '';
$email     = '';
$body_type = null;


$stmt = $conn->prepare("
    SELECT
        username,
        email,
        body_type
    FROM users
    WHERE user_id = ?
    LIMIT 1
");


if ($stmt) {

    $stmt->bind_param(
        "i",
        $user_id
    );

    $stmt->execute();

    $stmt->bind_result(
        $username,
        $email,
        $body_type
    );

    $stmt->fetch();

    $stmt->close();

}


/*
|--------------------------------------------------------------------------
| UPDATE SESSION WITH CURRENT USER DATA
|--------------------------------------------------------------------------
*/

$_SESSION['username']  = $username;
$_SESSION['email']     = $email;
$_SESSION['body_type'] = $body_type;


$user_body_type = $body_type;


/*
|--------------------------------------------------------------------------
| FETCH LATEST MEASUREMENTS
|--------------------------------------------------------------------------
|
| predict.php inserts a new record every time the user
| completes a successful body-type calculation.
|
| Therefore the newest record is the CURRENT measurement.
|
*/

$measurements = null;


$m_stmt = $conn->prepare("
    SELECT
        shoulder,
        bust,
        waist,
        hip,
        height
    FROM user_measurements
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 1
");


if ($m_stmt) {

    $m_stmt->bind_param(
        "i",
        $user_id
    );

    $m_stmt->execute();

    $res = $m_stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        $measurements = $row;

    }

    $m_stmt->close();

}


/*
|--------------------------------------------------------------------------
| BODY TYPE INFORMATION
|--------------------------------------------------------------------------
*/

$body_info = [

    'Hourglass' => [

        'icon' => '⏳',

        'desc' =>
            'Your bust and hip measurements are balanced, with a beautifully defined waistline. Focus on styles that accentuate your natural waist curve.'

    ],

    'Pear' => [

        'icon' => '🍐',

        'desc' =>
            'Your hips are wider than your shoulders and bust, creating a charming focal point. Draw attention upward with statement tops and structured shoulders.'

    ],

    'Rectangle' => [

        'icon' => '▮',

        'desc' =>
            'Your shoulders, bust, and hips are aligned with a subtle waistline. Create stunning curves using belts, peplum tops, and layered textures.'

    ],

    'Inverted Triangle' => [

        'icon' => '🔻',

        'desc' =>
            'Your shoulders or bust are broader than your hips. Balance your proportions by adding volume to your lower body with flared skirts or wide-leg pants.'

    ]

];


$current_info =

    $body_info[$user_body_type]

    ??

    [

        'icon' => '✨',

        'desc' =>
            'Your body type highlights a unique set of balanced proportions tailored for personalized styling.'

    ];

?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Siloura - Profile</title>


    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <link
        rel="stylesheet"
        href="nav.css"
    >


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: var(--font-sans);

            background-color:
                var(--bg-pink, #fbf0f3);

            color:
                var(--text-dark);

            min-height: 100vh;

        }


        .container {

            max-width: 680px;

            margin: 3rem auto;

            background: #ffffff;

            border-radius: 28px;

            padding: 2.5rem;

            box-shadow:
                0 12px 32px
                rgba(220, 140, 160, 0.12);

            border:
                1px solid var(--border-color);

        }


        h1 {

            font-family:
                var(--font-serif);

            margin-bottom:
                1.5rem;

            color:
                var(--text-dark);

            font-size:
                2rem;

        }


        .info-card {

            background:
                var(--soft-pink-bg, #fdf2f4);

            padding:
                1.2rem;

            border-radius:
                14px;

            margin-bottom:
                1.2rem;

            border:
                1px solid
                rgba(232, 83, 122, 0.1);

        }


        .info-card label {

            font-size:
                0.75rem;

            text-transform:
                uppercase;

            font-weight:
                700;

            color:
                var(--primary-pink);

            display:
                block;

            margin-bottom:
                0.3rem;

            letter-spacing:
                0.5px;

        }


        .info-card p {

            font-size:
                1.1rem;

            font-weight:
                600;

            margin:
                0;

            color:
                var(--text-dark);

        }


        .result-section {

            background:
                #ffffff;

            border-radius:
                20px;

            padding:
                2rem 1.5rem;

            text-align:
                center;

            border:
                1px solid
                var(--border-color);

            margin-top:
                1.5rem;

        }


        .tag-badge {

            display:
                inline-block;

            font-size:
                0.72rem;

            letter-spacing:
                1.5px;

            text-transform:
                uppercase;

            color:
                var(--primary-pink);

            font-weight:
                700;

            background:
                var(--soft-pink-bg, #fdf2f4);

            padding:
                0.35rem 1rem;

            border-radius:
                50px;

            margin-bottom:
                1rem;

        }


        .symbol-circle {

            width:
                90px;

            height:
                90px;

            background:
                var(--soft-pink-bg, #fdf2f4);

            border-radius:
                50%;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            margin:
                0 auto 1.2rem auto;

            font-size:
                2.8rem;

            border:
                2px dashed
                rgba(232, 83, 122, 0.3);

        }


        .result-section h2 {

            font-family:
                var(--font-serif);

            font-size:
                1.8rem;

            font-weight:
                700;

            color:
                var(--text-dark);

            margin-bottom:
                0.6rem;

        }


        .result-section h2 span {

            color:
                var(--primary-pink);

            font-style:
                italic;

        }


        .type-description {

            color:
                var(--text-muted);

            font-size:
                0.92rem;

            line-height:
                1.6;

            margin-bottom:
                1.8rem;

        }


        /*
        |--------------------------------------------------------------------------
        | MEASUREMENTS
        |--------------------------------------------------------------------------
        */

        .measurements-container {

            background:
                var(--soft-pink-bg, #fdf2f4);

            border:
                1px solid
                var(--border-color);

            border-radius:
                18px;

            padding:
                1.4rem;

            margin-bottom:
                1.5rem;

        }


        .measurements-title {

            font-size:
                0.78rem;

            font-weight:
                700;

            color:
                var(--primary-pink);

            letter-spacing:
                1px;

            text-transform:
                uppercase;

            margin-bottom:
                1rem;

        }


        .measurements-grid {

            display:
                grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap:
                0.8rem;

        }


        .measurement-item {

            display:
                flex;

            flex-direction:
                column;

            align-items:
                center;

            padding:
                0.5rem 0;

        }


        .measurement-label {

            font-size:
                0.72rem;

            color:
                var(--text-muted);

            font-weight:
                600;

            margin-bottom:
                0.25rem;

        }


        .measurement-value {

            font-size:
                1rem;

            font-weight:
                700;

            color:
                var(--text-dark);

        }


        .action-buttons {

            display:
                flex;

            gap:
                1rem;

            justify-content:
                center;

            align-items:
                center;

            margin-top:
                1.5rem;

        }


        .btn-update {

            text-decoration:
                none;

            background-color:
                transparent;

            color:
                var(--text-dark);

            border:
                1.5px solid
                var(--border-color);

            padding:
                0.8rem 1.5rem;

            border-radius:
                50px;

            font-weight:
                600;

            font-size:
                0.9rem;

            transition:
                all 0.2s ease;

        }


        .btn-update:hover {

            background-color:
                var(--soft-pink-bg, #fdf2f4);

            border-color:
                rgba(232, 83, 122, 0.3);

            color:
                var(--primary-pink);

        }


        .btn-save {

            text-decoration:
                none;

            background-color:
                var(--primary-pink);

            color:
                #ffffff !important;

            padding:
                0.8rem 1.6rem;

            border-radius:
                50px;

            font-weight:
                600;

            font-size:
                0.9rem;

            box-shadow:
                0 4px 14px
                rgba(232, 83, 122, 0.3);

            transition:
                all 0.2s ease;

        }


        .btn-save:hover {

            background-color:
                var(--primary-hover);

            transform:
                translateY(-2px);

        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 768px) {

            .container {

                margin:
                    1.5rem 1rem;

                padding:
                    1.5rem;

            }


            .measurements-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .action-buttons {

                flex-direction:
                    column;

                gap:
                    0.8rem;

            }


            .btn-update,
            .btn-save {

                width:
                    100%;

                text-align:
                    center;

            }

        }

    </style>

</head>


<body>


    <?php include 'nav.php'; ?>


    <div class="container">


        <h1>My Profile</h1>


        <!-- USERNAME -->

        <div class="info-card">

            <label>Username</label>

            <p>
                <?php
                echo htmlspecialchars($username);
                ?>
            </p>

        </div>


        <!-- EMAIL -->

        <div class="info-card">

            <label>Email Address</label>

            <p>
                <?php
                echo htmlspecialchars($email);
                ?>
            </p>

        </div>


        <!-- BODY TYPE -->

        <div
            class="result-section"
            id="body-type"
        >


            <span class="tag-badge">
                YOUR BODY TYPE ASSESSMENT
            </span>


            <?php if ($user_body_type): ?>


                <div class="symbol-circle">

                    <?php
                    echo $current_info['icon'];
                    ?>

                </div>


                <h2>

                    Your Body Shape:

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $user_body_type
                        );
                        ?>
                    </span>

                </h2>


                <p class="type-description">

                    <?php
                    echo htmlspecialchars(
                        $current_info['desc']
                    );
                    ?>

                </p>


                <!--
                |--------------------------------------------------------------------------
                | CURRENT MEASUREMENTS
                |--------------------------------------------------------------------------
                -->

                <?php if ($measurements): ?>


                    <div class="measurements-container">


                        <div class="measurements-title">

                            Your Current Measurements

                        </div>


                        <div class="measurements-grid">


                            <div class="measurement-item">

                                <span class="measurement-label">
                                    Shoulder
                                </span>

                                <span class="measurement-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $measurements['shoulder']
                                    );
                                    ?>

                                    cm

                                </span>

                            </div>


                            <div class="measurement-item">

                                <span class="measurement-label">
                                    Bust
                                </span>

                                <span class="measurement-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $measurements['bust']
                                    );
                                    ?>

                                    cm

                                </span>

                            </div>


                            <div class="measurement-item">

                                <span class="measurement-label">
                                    Waist
                                </span>

                                <span class="measurement-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $measurements['waist']
                                    );
                                    ?>

                                    cm

                                </span>

                            </div>


                            <div class="measurement-item">

                                <span class="measurement-label">
                                    Hip
                                </span>

                                <span class="measurement-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $measurements['hip']
                                    );
                                    ?>

                                    cm

                                </span>

                            </div>


                            <div class="measurement-item">

                                <span class="measurement-label">
                                    Height
                                </span>

                                <span class="measurement-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $measurements['height']
                                    );
                                    ?>

                                    cm

                                </span>

                            </div>


                        </div>

                    </div>


                <?php else: ?>


                    <div class="measurements-container">

                        <div class="measurements-title">
                            Your Current Measurements
                        </div>

                        <p
                            style="
                                color: var(--text-muted);
                                font-size: 0.9rem;
                            "
                        >
                            No measurements have been recorded yet.
                        </p>

                    </div>


                <?php endif; ?>


            <?php else: ?>


                <h2>

                    <span>
                        No Body Shape Calculated Yet
                    </span>

                </h2>


                <p class="type-description">

                    Complete your body shape measurement
                    to receive custom fashion recommendations.

                </p>


            <?php endif; ?>


            <!-- ACTION BUTTONS -->

            <div class="action-buttons">


                <a
                    href="measurement.php?from=profile"
                    class="btn-update"
                >
                    🔄 Update Your Body Type
                </a>


                <a
                    href="favorites.php"
                    class="btn-save"
                >
                    ❤️ Saved Outfits
                </a>


            </div>


        </div>


    </div>


    <script>

        document.addEventListener(
            'DOMContentLoaded',
            () => {

                const menuToggle =
                    document.getElementById(
                        'menuToggle'
                    );

                const navMenu =
                    document.getElementById(
                        'navMenu'
                    );


                /*
                |--------------------------------------------------------------------------
                | MOBILE NAVIGATION
                |--------------------------------------------------------------------------
                */

                if (
                    menuToggle &&
                    navMenu
                ) {

                    menuToggle.addEventListener(
                        'click',
                        (e) => {

                            e.stopPropagation();

                            navMenu.classList.toggle(
                                'active'
                            );

                        }
                    );


                    document.addEventListener(
                        'click',
                        (e) => {

                            if (
                                !navMenu.contains(e.target) &&
                                !menuToggle.contains(e.target)
                            ) {

                                navMenu.classList.remove(
                                    'active'
                                );

                            }

                        }
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | PROFILE DROPDOWN
                |--------------------------------------------------------------------------
                */

                const dropdownTriggers =
                    document.querySelectorAll(
                        '.dropdown-trigger, .user-dropdown .btn-profile'
                    );


                dropdownTriggers.forEach(
                    trigger => {

                        trigger.addEventListener(
                            'click',
                            function(e) {

                                if (
                                    window.innerWidth <= 992
                                ) {

                                    e.preventDefault();

                                    e.stopPropagation();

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
<?php include 'footer.php'; ?>

</body>

</html>