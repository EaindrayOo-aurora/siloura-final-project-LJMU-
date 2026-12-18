<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================================================
   GET BODY TYPE
========================================================= */

// Get body type from session first
$user_body_type = $_SESSION['body_type'] ?? '';

// If session does not have body type, get it from database
if (empty($user_body_type)) {
    $u_stmt = $conn->prepare("
        SELECT body_type 
        FROM users 
        WHERE user_id = ?
    ");

    if ($u_stmt) {
        $u_stmt->bind_param("i", $user_id);
        $u_stmt->execute();
        $u_stmt->bind_result($db_body_type);

        if ($u_stmt->fetch() && !empty($db_body_type)) {
            $user_body_type = $db_body_type;
            $_SESSION['body_type'] = $db_body_type;
        }

        $u_stmt->close();
    }
}

// Fallback
if (empty($user_body_type)) {
    $user_body_type = 'Hourglass';
}


/* =========================================================
   GET CURRENT MEASUREMENTS
========================================================= */

$measurements = $_SESSION['current_measurements'] ?? null;

if (!$measurements) {

    $m_stmt = $conn->prepare("
        SELECT shoulder, bust, waist, hip, height
        FROM user_measurements
        WHERE user_id = ?
        ORDER BY id DESC
        LIMIT 1
    ");

    if ($m_stmt) {
        $m_stmt->bind_param("i", $user_id);
        $m_stmt->execute();

        $res = $m_stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            $measurements = $row;
        }

        $m_stmt->close();
    }
}


/* =========================================================
   BODY TYPE INFORMATION
========================================================= */

$body_info = [

    'Hourglass' => [
        'icon' => '⏳',
        'desc' => 'Your bust and hip measurements are balanced, with a beautifully defined waistline. Focus on styles that accentuate your natural waist curve.'
    ],

    'Pear' => [
        'icon' => '🍐',
        'desc' => 'Your hips are wider than your shoulders and bust, creating a charming focal point. Draw attention upward with statement tops and structured shoulders.'
    ],

    'Rectangle' => [
        'icon' => '▮',
        'desc' => 'Your shoulders, bust, and hips are aligned with a subtle waistline. Create stunning curves using belts, peplum tops, and layered textures.'
    ],

    'Inverted Triangle' => [
        'icon' => '🔻',
        'desc' => 'Your shoulders or bust are broader than your hips. Balance your proportions by adding volume to your lower body with flared skirts or wide-leg pants.'
    ]
];

$current_info = $body_info[$user_body_type] ?? [
    'icon' => '✨',
    'desc' => 'Your body type highlights a unique set of balanced proportions tailored for personalized styling.'
];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Siloura - Your Body Shape Result</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="nav.css">


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: var(--font-sans);
        }

        body {
            background-color: var(--bg-pink);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        .result-card {
            max-width: 680px;
            width: 100%;
            background: #ffffff;
            border-radius: 28px;
            padding: 3rem 2.5rem;
            text-align: center;

            box-shadow:
                0 15px 35px rgba(232, 83, 122, 0.08);

            border: 1px solid var(--border-color);
        }

        .tag-badge {
            display: inline-block;

            font-size: 0.75rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;

            color: var(--primary-pink);
            font-weight: 700;

            background: var(--soft-pink-bg, #fbf0f3);

            padding: 0.4rem 1.2rem;

            border-radius: 50px;

            margin-bottom: 1.5rem;
        }

        .symbol-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            margin: 0 auto 1.5rem auto;

            width: fit-content;
        }

        .symbol-circle {
            width: 100px;
            height: 100px;

            background: var(--soft-pink-bg, #fbf0f3);

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 0.5rem;

            font-size: 2.8rem;

            border: 2px dashed rgba(232, 83, 122, 0.3);
        }

        .symbol-text-label {
            font-size: 0.85rem;

            font-weight: 700;

            color: var(--primary-pink);

            letter-spacing: 1px;

            text-transform: uppercase;
        }

        .result-card h1 {
            font-family: var(--font-serif);

            font-size: 2.2rem;

            font-weight: 700;

            color: var(--text-dark);

            margin-bottom: 0.8rem;
        }

        .result-card h1 span {
            color: var(--primary-pink);

            font-style: italic;
        }

        .type-description {
            color: var(--text-muted);

            font-size: 0.98rem;

            line-height: 1.6;

            margin-bottom: 1.8rem;

            padding: 0 1rem;
        }

        .measurements-container {
            background: var(--soft-pink-bg, #fbf0f3);

            border: 1px solid var(--border-color);

            border-radius: 18px;

            padding: 1.2rem;

            margin-bottom: 2rem;
        }

        .measurements-title {
            font-size: 0.8rem;

            font-weight: 700;

            color: var(--primary-pink);

            letter-spacing: 1px;

            text-transform: uppercase;

            margin-bottom: 0.8rem;
        }

        .measurements-grid {
            display: flex;

            justify-content: space-around;

            flex-wrap: wrap;

            gap: 0.8rem;
        }

        .measurement-item {
            display: flex;

            flex-direction: column;

            align-items: center;
        }

        .measurement-label {
            font-size: 0.78rem;

            color: var(--text-muted);

            font-weight: 600;
        }

        .measurement-value {
            font-size: 1.05rem;

            font-weight: 700;

            color: var(--text-dark);

            margin-top: 2px;
        }

        /* =====================================================
           TWO BUTTONS
        ===================================================== */

        .btn-group {
            display: flex;

            gap: 0.8rem;

            justify-content: center;

            align-items: center;

            flex-wrap: wrap;
        }

        .btn-secondary,
        .btn-primary {
            text-decoration: none;

            padding: 0.75rem 1.4rem;

            border-radius: 50px;

            font-weight: 600;

            font-size: 0.88rem;

            transition: all 0.2s ease;

            cursor: pointer;

            display: inline-block;
        }

        /* Recalculate */

        .btn-secondary {
            background-color: transparent;

            color: var(--text-dark);

            border: 1.5px solid var(--border-color);
        }

        .btn-secondary:hover {
            background-color: var(--soft-pink-bg, #fbf0f3);

            border-color: rgba(232, 83, 122, 0.3);

            color: var(--primary-pink);
        }

        /* See Recommendation */

        .btn-primary {
            background-color: var(--primary-pink);

            color: #ffffff !important;

            border: none;

            box-shadow:
                0 4px 14px rgba(232, 83, 122, 0.3);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);

            transform: translateY(-2px);

            box-shadow:
                0 6px 18px rgba(232, 83, 122, 0.4);
        }

        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 600px) {

            .page-wrapper {
                padding: 2rem 1rem;
            }

            .result-card {
                padding: 2rem 1.2rem;
            }

            .result-card h1 {
                font-size: 1.8rem;
            }

            .type-description {
                padding: 0;
            }

            .btn-group {
                flex-direction: column;

                width: 100%;
            }

            .btn-secondary,
            .btn-primary {
                width: 100%;

                text-align: center;
            }

        }

    </style>

</head>


<body>

    <?php include 'nav.php'; ?>


    <div class="page-wrapper">

        <div class="result-card">

            <span class="tag-badge">
                ASSESSMENT COMPLETE
            </span>


            <!-- BODY TYPE ICON -->

            <div class="symbol-container">

                <div class="symbol-circle">
                    <?php echo $current_info['icon']; ?>
                </div>

                <span class="symbol-text-label">
                    <?php echo htmlspecialchars($user_body_type); ?>
                </span>

            </div>


            <!-- BODY TYPE RESULT -->

            <h1>
                Your Body Shape:
                <span>
                    <?php echo htmlspecialchars($user_body_type); ?>
                </span>
            </h1>


            <p class="type-description">
                <?php echo htmlspecialchars($current_info['desc']); ?>
            </p>


            <!-- MEASUREMENTS -->

            <?php if ($measurements): ?>

                <div class="measurements-container">

                    <div class="measurements-title">
                        Your Recorded Measurements
                    </div>

                    <div class="measurements-grid">

                        <div class="measurement-item">

                            <span class="measurement-label">
                                Shoulder
                            </span>

                            <span class="measurement-value">
                                <?php echo htmlspecialchars($measurements['shoulder']); ?> cm
                            </span>

                        </div>


                        <div class="measurement-item">

                            <span class="measurement-label">
                                Bust
                            </span>

                            <span class="measurement-value">
                                <?php echo htmlspecialchars($measurements['bust']); ?> cm
                            </span>

                        </div>


                        <div class="measurement-item">

                            <span class="measurement-label">
                                Waist
                            </span>

                            <span class="measurement-value">
                                <?php echo htmlspecialchars($measurements['waist']); ?> cm
                            </span>

                        </div>


                        <div class="measurement-item">

                            <span class="measurement-label">
                                Hip
                            </span>

                            <span class="measurement-value">
                                <?php echo htmlspecialchars($measurements['hip']); ?> cm
                            </span>

                        </div>


                        <div class="measurement-item">

                            <span class="measurement-label">
                                Height
                            </span>

                            <span class="measurement-value">
                                <?php echo htmlspecialchars($measurements['height']); ?> cm
                            </span>

                        </div>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 ONLY TWO BUTTONS
            ================================================== -->

            <div class="btn-group">

                <!-- 1. RECALCULATE -->

                <a href="measurement.php"
                   class="btn-secondary">
                    🔄 Recalculate
                </a>


                <!-- 2. SEE RECOMMENDATION -->

                <a href="recommendation.php"
                   class="btn-primary">
                    ✨ See Recommendation
                </a>

            </div>

        </div>

    </div>

</body>

</html>