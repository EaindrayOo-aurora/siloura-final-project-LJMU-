<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$errors = [];

$shoulder = "";
$bust     = "";
$waist    = "";
$hip      = "";
$height   = "";

$is_update_mode = isset($_GET['from']) && $_GET['from'] === 'profile';


/* =========================================================
   VALIDATION FUNCTIONS
========================================================= */

function clean_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function validate_measurement($value, $min, $max, $name)
{
    if ($value === "") {
        return "$name is required.";
    }

    /*
     * Accept only numbers such as:
     * 90
     * 90.5
     * 90.0
     */
    if (!preg_match('/^\d+(\.\d+)?$/', $value)) {
        return "Numbers only.";
    }

    $number = (float)$value;

    if ($number <= 0) {
        return "Please enter a positive number.";
    }

    if ($number < $min || $number > $max) {
        return "Enter a value between {$min} and {$max} cm.";
    }

    return "";
}


/* =========================================================
   FORM SUBMISSION
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $shoulder = clean_input($_POST["shoulder"] ?? "");
    $bust     = clean_input($_POST["bust"] ?? "");
    $waist    = clean_input($_POST["waist"] ?? "");
    $hip      = clean_input($_POST["hip"] ?? "");
    $height   = clean_input($_POST["height"] ?? "");


    /* -----------------------------------------------------
       INDIVIDUAL VALIDATION
    ----------------------------------------------------- */

    $errors["shoulder"] = validate_measurement(
        $shoulder,
        50,
        160,
        "Shoulder circumference"
    );

    $errors["bust"] = validate_measurement(
        $bust,
        50,
        180,
        "Bust circumference"
    );

    $errors["waist"] = validate_measurement(
        $waist,
        40,
        180,
        "Waist circumference"
    );

    $errors["hip"] = validate_measurement(
        $hip,
        50,
        200,
        "Hip circumference"
    );

    $errors["height"] = validate_measurement(
        $height,
        120,
        220,
        "Height"
    );


    /* -----------------------------------------------------
       REMOVE EMPTY ERROR MESSAGES
    ----------------------------------------------------- */

    $errors = array_filter($errors);


    /* -----------------------------------------------------
       MEASUREMENT RELATIONSHIP CHECKS
    ----------------------------------------------------- */

    if (
        empty($errors["shoulder"]) &&
        empty($errors["waist"])
    ) {

        if ((float)$waist >= (float)$shoulder) {

            $errors["waist"] =
                "Waist circumference should be smaller than shoulder circumference.";
        }
    }


    if (
        empty($errors["waist"]) &&
        empty($errors["hip"])
    ) {

        if ((float)$waist >= (float)$hip) {

            $errors["waist"] =
                "Waist circumference should be smaller than hip circumference.";
        }
    }


    /* -----------------------------------------------------
       SUCCESS
    ----------------------------------------------------- */

    if (empty($errors)) {

        header(
            "Location: predict.php?" .
            "shoulder=" . urlencode($shoulder) .
            "&bust=" . urlencode($bust) .
            "&waist=" . urlencode($waist) .
            "&hip=" . urlencode($hip) .
            "&height=" . urlencode($height)
        );

        exit();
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

    <title>
        <?= $is_update_mode
            ? 'Update Measurements — Siloura'
            : 'Body Measurements — Siloura'
        ?>
    </title>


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
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- =====================================================
         FONT AWESOME
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >


    <!-- =====================================================
         NAVBAR CSS
    ====================================================== -->

    <link rel="stylesheet" href="nav.css">


    <style>

        /* =====================================================
           VARIABLES
        ====================================================== */

        :root {

            --background: #fbf0f3;
            --white: #ffffff;
            --text: #2c221e;
            --muted: #6f625e;
            --accent: #8c7048;
            --pink: #c76b82;
            --pink-dark: #b4576f;
            --soft-pink: #fff5f7;
            --border: #ead9de;
            --input-border: #d9c6cc;
            --error: #c53f4e;
            --error-bg: #fff4f4;
        }


        /* =====================================================
           RESET
        ====================================================== */

        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =====================================================
           BODY
        ====================================================== */

        body {

            font-family:
                'Plus Jakarta Sans',
                Arial,
                sans-serif;

            background:
                var(--background);

            color:
                var(--text);

            min-height:
                100vh;

            line-height:
                1.5;

            overflow-x:
                hidden;
        }


        /* =====================================================
           MAIN PAGE
        ====================================================== */

        .measurement-page {

            width:
                100%;

            max-width:
                1250px;

            margin:
                0 auto;

            padding:
                42px 30px 70px;
        }


        /* =====================================================
           INTRO
        ====================================================== */

        .page-intro {

            text-align:
                center;

            max-width:
                720px;

            margin:
                0 auto 32px;
        }


        .page-label {

            display:
                inline-block;

            color:
                var(--accent);

            font-size:
                13px;

            font-weight:
                700;

            letter-spacing:
                2px;

            text-transform:
                uppercase;

            margin-bottom:
                10px;
        }


        .page-title {

            font-family:
                'Playfair Display',
                serif;

            font-size:
                44px;

            font-weight:
                500;

            line-height:
                1.15;
        }


        .page-title em {

            color:
                var(--pink);

            font-weight:
                400;
        }


        .page-description {

            margin-top:
                12px;

            color:
                var(--muted);

            font-size:
                15px;

            line-height:
                1.7;
        }


        /* =====================================================
           MAIN CARD
        ====================================================== */

        .measurement-card {

            display:
                grid;

            grid-template-columns:
                minmax(0, 1.55fr)
                minmax(320px, 0.85fr);

            background:
                var(--white);

            border:
                1px solid var(--border);

            border-radius:
                22px;

            overflow:
                hidden;

            box-shadow:
                0 16px 45px rgba(100, 55, 65, 0.08);
        }


        /* =====================================================
           FORM SIDE
        ====================================================== */

        .form-side {

            padding:
                34px 38px 38px;
        }


        .form-header {

            margin-bottom:
                22px;
        }


        .form-heading {

            font-size:
                21px;

            font-weight:
                700;

            margin-bottom:
                5px;
        }


        .form-subheading {

            color:
                var(--muted);

            font-size:
                14px;
        }


        /* =====================================================
           CONVERTER
        ====================================================== */

        .converter {

            background:
                var(--soft-pink);

            border:
                1px solid var(--border);

            border-radius:
                15px;

            padding:
                17px;

            margin-bottom:
                27px;
        }


        .converter-top {

            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;

            gap:
                15px;

            margin-bottom:
                13px;
        }


        .converter-title {

            display:
                flex;

            align-items:
                center;

            gap:
                9px;

            font-size:
                15px;

            font-weight:
                700;
        }


        .converter-title i {

            color:
                var(--pink);

            font-size:
                15px;
        }


        .converter-help {

            color:
                var(--muted);

            font-size:
                12px;
        }


        .converter-fields {

            display:
                grid;

            grid-template-columns:
                1fr
                35px
                1fr;

            align-items:
                center;

            gap:
                10px;
        }


        .converter-input-wrap {

            position:
                relative;
        }


        .converter-input {

            width:
                100%;

            height:
                44px;

            padding:
                0 72px 0 13px;

            border:
                1px solid var(--input-border);

            border-radius:
                9px;

            background:
                var(--white);

            font-family:
                inherit;

            font-size:
                14px;

            outline:
                none;

            color:
                var(--text);

            transition:
                border-color 0.2s,
                box-shadow 0.2s;
        }


        .converter-input:hover {

            border-color:
                #cdb2ba;
        }


        .converter-input:focus {

            border-color:
                var(--pink);

            box-shadow:
                0 0 0 3px
                rgba(199, 107, 130, 0.10);
        }


        .converter-input.has-error {

            border-color:
                var(--error);

            background:
                var(--error-bg);
        }


        .converter-unit {

            position:
                absolute;

            right:
                12px;

            top:
                50%;

            transform:
                translateY(-50%);

            color:
                var(--muted);

            font-size:
                12px;

            font-weight:
                700;

            pointer-events:
                none;
        }


        .converter-arrow {

            text-align:
                center;

            color:
                var(--pink);

            font-size:
                16px;
        }


        .converter-result {

            height:
                44px;

            display:
                flex;

            align-items:
                center;

            padding:
                0 13px;

            border:
                1px solid var(--input-border);

            border-radius:
                9px;

            background:
                var(--white);

            color:
                var(--muted);

            font-size:
                14px;
        }


        .converter-result strong {

            color:
                var(--pink);

            font-weight:
                700;
        }


        .converter-actions {

            display:
                flex;

            gap:
                9px;

            margin-top:
                10px;
        }


        .converter-button {

            height:
                40px;

            padding:
                0 17px;

            border-radius:
                9px;

            font-family:
                inherit;

            font-size:
                12px;

            font-weight:
                700;

            cursor:
                pointer;

            transition:
                0.2s ease;
        }


        .calculate-converter {

            background:
                var(--pink);

            border:
                1px solid var(--pink);

            color:
                white;
        }


        .calculate-converter:hover {

            background:
                var(--pink-dark);

            border-color:
                var(--pink-dark);
        }


        .clear-converter {

            background:
                white;

            border:
                1px solid var(--border);

            color:
                var(--muted);
        }


        .clear-converter:hover {

            border-color:
                var(--pink);

            color:
                var(--pink);
        }


        .converter-error {

            min-height:
                18px;

            margin-top:
                6px;

            color:
                var(--error);

            font-size:
                11px;

            font-weight:
                600;
        }


        /* =====================================================
           MEASUREMENT GRID
        ====================================================== */

        .measurement-grid {

            display:
                grid;

            grid-template-columns:
                1fr 1fr;

            column-gap:
                20px;

            row-gap:
                18px;
        }


        /* =====================================================
           FIELD
        ====================================================== */

        .field {

            min-width:
                0;
        }


        .field.full {

            grid-column:
                1 / -1;
        }


        .field-label {

            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;

            gap:
                10px;

            margin-bottom:
                6px;
        }


        .field-name {

            font-size:
                14px;

            font-weight:
                700;
        }


        .field-description {

            color:
                var(--muted);

            font-size:
                12px;

            line-height:
                1.55;

            min-height:
                38px;

            margin-bottom:
                7px;
        }


        /* =====================================================
           INPUT
        ====================================================== */

        .input-wrap {

            position:
                relative;
        }


        .measurement-input {

            width:
                100%;

            height:
                48px;

            padding:
                0 48px 0 14px;

            border:
                1px solid var(--input-border);

            border-radius:
                10px;

            background:
                var(--white);

            color:
                var(--text);

            font-family:
                inherit;

            font-size:
                15px;

            outline:
                none;

            transition:
                border-color 0.2s,
                box-shadow 0.2s;
        }


        .measurement-input:hover {

            border-color:
                #cdb2ba;
        }


        .measurement-input:focus {

            border-color:
                var(--pink);

            box-shadow:
                0 0 0 3px
                rgba(199, 107, 130, 0.10);
        }


        .measurement-input.has-error {

            border-color:
                var(--error);

            background:
                var(--error-bg);
        }


        .input-unit {

            position:
                absolute;

            right:
                14px;

            top:
                50%;

            transform:
                translateY(-50%);

            color:
                var(--muted);

            font-size:
                12px;

            font-weight:
                700;

            pointer-events:
                none;
        }


        /* Remove number spinner */

        .measurement-input::-webkit-outer-spin-button,
        .measurement-input::-webkit-inner-spin-button {

            opacity:
                0.6;
        }


        /* =====================================================
           FIELD ERROR
        ====================================================== */

        .field-error {

            display:
                block;

            min-height:
                19px;

            margin-top:
                5px;

            color:
                var(--error);

            font-size:
                11px;

            font-weight:
                600;

            line-height:
                1.4;
        }


        /* =====================================================
           SUBMIT AREA
        ====================================================== */

        .submit-area {

            margin-top:
                18px;
        }


        /* =====================================================
           MAIN SUBMIT BUTTON
        ====================================================== */

        .submit-button {

            width:
                100%;

            min-height:
                50px;

            border:
                none;

            border-radius:
                10px;

            background:
                var(--pink);

            color:
                white;

            font-family:
                inherit;

            font-size:
                14px;

            font-weight:
                700;

            cursor:
                pointer;

            transition:
                0.2s ease;

            box-shadow:
                0 8px 20px
                rgba(199, 107, 130, 0.18);
        }


        .submit-button:hover {

            background:
                var(--pink-dark);

            transform:
                translateY(-1px);
        }


        .submit-button i {

            margin-left:
                7px;
        }


        /* =====================================================
           RETURN TO PROFILE BUTTON
        ====================================================== */

        .return-profile-button {

            width:
                100%;

            min-height:
                50px;

            margin-top:
                10px;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            gap:
                7px;

            border:
                1px solid var(--border);

            border-radius:
                10px;

            background:
                #ffffff;

            color:
                var(--muted);

            font-family:
                'Plus Jakarta Sans',
                Arial,
                sans-serif;

            font-size:
                14px;

            font-weight:
                700;

            text-decoration:
                none;

            cursor:
                pointer;

            transition:
                background 0.2s ease,
                border-color 0.2s ease,
                color 0.2s ease,
                transform 0.2s ease;
        }


        .return-profile-button:hover {

            background:
                var(--soft-pink);

            border-color:
                var(--pink);

            color:
                var(--pink);

            transform:
                translateY(-1px);
        }


        .return-profile-button i {

            font-size:
                13px;
        }


        /* =====================================================
           SUBMIT LOADING SPINNER
        ====================================================== */

        .submit-button.loading {

            pointer-events:
                none;

            opacity:
                0.85;

            cursor:
                wait;
        }


        .submit-button .loading-spinner {

            display:
                inline-block;

            width:
                15px;

            height:
                15px;

            margin-left:
                8px;

            border:
                2px solid
                rgba(255, 255, 255, 0.45);

            border-top-color:
                white;

            border-radius:
                50%;

            vertical-align:
                -2px;

            animation:
                buttonSpin 0.7s linear infinite;
        }


        @keyframes buttonSpin {

            to {

                transform:
                    rotate(360deg);
            }
        }


        /* =====================================================
           GUIDE SIDE
        ====================================================== */

        .guide-side {

            background:
                #fcf7f8;

            border-left:
                1px solid var(--border);

            padding:
                34px 30px;
        }


        .guide-label {

            color:
                var(--accent);

            font-size:
                11px;

            font-weight:
                700;

            letter-spacing:
                1.8px;

            text-transform:
                uppercase;

            margin-bottom:
                7px;
        }


        .guide-title {

            font-family:
                'Playfair Display',
                serif;

            font-size:
                29px;

            font-weight:
                500;

            margin-bottom:
                7px;
        }


        .guide-intro {

            color:
                var(--muted);

            font-size:
                12px;

            line-height:
                1.65;

            margin-bottom:
                18px;
        }


        /* =====================================================
           GUIDE LIST
        ====================================================== */

        .guide-list {

            display:
                flex;

            flex-direction:
                column;
        }


        .guide-item {

            display:
                grid;

            grid-template-columns:
                34px 1fr;

            gap:
                11px;

            padding:
                13px 0;

            border-top:
                1px solid #eadde0;
        }


        .guide-number {

            width:
                30px;

            height:
                30px;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            border-radius:
                50%;

            background:
                white;

            border:
                1px solid var(--border);

            color:
                var(--pink);

            font-size:
                10px;

            font-weight:
                700;
        }


        .guide-item h3 {

            font-size:
                13px;

            font-weight:
                700;

            margin-bottom:
                3px;
        }


        .guide-item p {

            color:
                var(--muted);

            font-size:
                11px;

            line-height:
                1.6;
        }


        /* =====================================================
           GUIDE NOTE
        ====================================================== */

        .guide-note {

            margin-top:
                17px;

            padding:
                13px;

            border-radius:
                10px;

            background:
                white;

            border:
                1px solid var(--border);

            color:
                var(--muted);

            font-size:
                11px;

            line-height:
                1.6;
        }


        .guide-note strong {

            color:
                var(--text);
        }


        /* =====================================================
           TABLET
        ====================================================== */

        @media (max-width: 950px) {

            .measurement-page {

                padding:
                    32px 22px 55px;
            }


            .measurement-card {

                grid-template-columns:
                    1fr;
            }


            .guide-side {

                border-left:
                    none;

                border-top:
                    1px solid var(--border);
            }


            .guide-list {

                display:
                    grid;

                grid-template-columns:
                    1fr 1fr;

                column-gap:
                    28px;
            }


            .guide-item:nth-child(1),
            .guide-item:nth-child(2) {

                border-top:
                    none;
            }

        }


        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 650px) {

            .measurement-page {

                padding:
                    25px 14px 45px;
            }


            .page-intro {

                margin-bottom:
                    24px;
            }


            .page-label {

                font-size:
                    11px;
            }


            .page-title {

                font-size:
                    34px;
            }


            .page-description {

                font-size:
                    13px;
            }


            .form-side {

                padding:
                    24px 18px 25px;
            }


            .form-heading {

                font-size:
                    19px;
            }


            .form-subheading {

                font-size:
                    13px;
            }


            .converter {

                padding:
                    15px;

                margin-bottom:
                    23px;
            }


            .converter-top {

                align-items:
                    flex-start;

                flex-direction:
                    column;

                gap:
                    3px;
            }


            .converter-title {

                font-size:
                    14px;
            }


            .converter-help {

                font-size:
                    11px;
            }


            .converter-fields {

                grid-template-columns:
                    1fr;

                gap:
                    7px;
            }


            .converter-arrow {

                display:
                    none;
            }


            .converter-input,
            .converter-result {

                height:
                    46px;

                font-size:
                    14px;
            }


            .converter-actions {

                width:
                    100%;
            }


            .converter-button {

                flex:
                    1;

                font-size:
                    12px;
            }


            .measurement-grid {

                grid-template-columns:
                    1fr;

                row-gap:
                    15px;
            }


            .field.full {

                grid-column:
                    1;
            }


            .field-name {

                font-size:
                    14px;
            }


            .field-description {

                font-size:
                    11px;

                min-height:
                    auto;

                margin-bottom:
                    6px;
            }


            .measurement-input {

                height:
                    48px;

                font-size:
                    15px;
            }


            .field-error {

                font-size:
                    11px;
            }


            .guide-side {

                padding:
                    25px 18px;
            }


            .guide-title {

                font-size:
                    27px;
            }


            .guide-intro {

                font-size:
                    12px;
            }


            .guide-list {

                grid-template-columns:
                    1fr;
            }


            .guide-item:nth-child(2) {

                border-top:
                    1px solid #eadde0;
            }


            .guide-item h3 {

                font-size:
                    13px;
            }


            .guide-item p {

                font-size:
                    11px;
            }

        }


        /* =====================================================
           SMALL MOBILE
        ====================================================== */

        @media (max-width: 380px) {

            .measurement-page {

                padding-left:
                    10px;

                padding-right:
                    10px;
            }


            .page-title {

                font-size:
                    30px;
            }


            .form-side {

                padding-left:
                    14px;

                padding-right:
                    14px;
            }


            .converter-fields {

                gap:
                    6px;
            }

        }

    </style>

</head>


<body>


    <!-- =====================================================
         NAVIGATION
    ====================================================== -->

    <?php include 'nav.php'; ?>


    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main class="measurement-page">


        <!-- =================================================
             PAGE INTRO
        ================================================== -->

        <section class="page-intro">

            <span class="page-label">
                BODY ASSESSMENT
            </span>


            <h1 class="page-title">

                Discover your
                <em>body shape.</em>

            </h1>


            <p class="page-description">

                Enter your measurements below to discover
                the body shape that best matches your proportions.

            </p>

        </section>


        <!-- =================================================
             MAIN CARD
        ================================================== -->

        <section class="measurement-card">


            <!-- =================================================
                 FORM
            ================================================== -->

            <div class="form-side">


                <div class="form-header">

                    <h2 class="form-heading">
                        Enter your measurements
                    </h2>

                    <p class="form-subheading">
                        All measurements must be entered in centimetres (cm).
                    </p>

                </div>


                <!-- =================================================
                     INCH TO CM CONVERTER
                ================================================== -->

                <div class="converter">

                    <div class="converter-top">

                        <div class="converter-title">

                            <i class="fa-solid fa-ruler"></i>

                            Inch to centimetre converter

                        </div>


                        <div class="converter-help">

                            1 inch = 2.54 cm

                        </div>

                    </div>


                    <div class="converter-fields">


                        <!-- INCH INPUT -->

                        <div class="converter-input-wrap">

                            <input
                                type="number"
                                id="inchInput"
                                class="converter-input"
                                placeholder="Enter inches"
                                min="0"
                                max="100"
                                step="0.1"
                                inputmode="decimal"
                            >

                            <span class="converter-unit">
                                inches
                            </span>

                        </div>


                        <!-- ARROW -->

                        <div class="converter-arrow">

                            <i class="fa-solid fa-arrow-right"></i>

                        </div>


                        <!-- CM RESULT -->

                        <div
                            id="cmResult"
                            class="converter-result"
                        >
                            cm
                        </div>


                    </div>


                    <div class="converter-actions">

                        <button
                            type="button"
                            id="calculateConverter"
                            class="converter-button calculate-converter"
                        >
                            Calculate
                        </button>


                        <button
                            type="button"
                            id="clearConverter"
                            class="converter-button clear-converter"
                        >
                            Clear
                        </button>

                    </div>


                    <div
                        id="converterError"
                        class="converter-error"
                    ></div>

                </div>


                <!-- =================================================
                     MEASUREMENT FORM
                ================================================== -->

                <form
                    method="POST"
                    id="measurementForm"
                    novalidate
                >


                    <div class="measurement-grid">


                        <!-- =================================================
                             SHOULDER
                        ================================================== -->

                        <div class="field">

                            <div class="field-label">

                                <span class="field-name">
                                    Shoulder Circumference
                                </span>

                            </div>


                            <p class="field-description">

                                Measure around the shoulder area.
                                This is shoulder <strong>circumference</strong>,
                                not shoulder width.

                            </p>


                            <div class="input-wrap">

                                <input
                                    type="number"
                                    name="shoulder"
                                    id="shoulder"
                                    class="measurement-input <?= isset($errors['shoulder']) ? 'has-error' : '' ?>"
                                    value="<?= htmlspecialchars($shoulder) ?>"
                                    placeholder="e.g. 95"
                                    min="50"
                                    max="160"
                                    step="0.1"
                                    inputmode="decimal"
                                    required
                                >

                                <span class="input-unit">
                                    cm
                                </span>

                            </div>


                            <span class="field-error">
                                <?= $errors["shoulder"] ?? "" ?>
                            </span>

                        </div>


                        <!-- =================================================
                             BUST
                        ================================================== -->

                        <div class="field">

                            <div class="field-label">

                                <span class="field-name">
                                    Bust Circumference
                                </span>

                            </div>


                            <p class="field-description">

                                Measure around the fullest part
                                of your bust.

                            </p>


                            <div class="input-wrap">

                                <input
                                    type="number"
                                    name="bust"
                                    id="bust"
                                    class="measurement-input <?= isset($errors['bust']) ? 'has-error' : '' ?>"
                                    value="<?= htmlspecialchars($bust) ?>"
                                    placeholder="e.g. 92"
                                    min="50"
                                    max="180"
                                    step="0.1"
                                    inputmode="decimal"
                                    required
                                >

                                <span class="input-unit">
                                    cm
                                </span>

                            </div>


                            <span class="field-error">
                                <?= $errors["bust"] ?? "" ?>
                            </span>

                        </div>


                        <!-- =================================================
                             WAIST
                        ================================================== -->

                        <div class="field">

                            <div class="field-label">

                                <span class="field-name">
                                    Waist Circumference
                                </span>

                            </div>


                            <p class="field-description">

                                Measure around your natural waist
                                without pulling the tape tightly.

                            </p>


                            <div class="input-wrap">

                                <input
                                    type="number"
                                    name="waist"
                                    id="waist"
                                    class="measurement-input <?= isset($errors['waist']) ? 'has-error' : '' ?>"
                                    value="<?= htmlspecialchars($waist) ?>"
                                    placeholder="e.g. 68"
                                    min="40"
                                    max="180"
                                    step="0.1"
                                    inputmode="decimal"
                                    required
                                >

                                <span class="input-unit">
                                    cm
                                </span>

                            </div>


                            <span class="field-error">
                                <?= $errors["waist"] ?? "" ?>
                            </span>

                        </div>


                        <!-- =================================================
                             HIP
                        ================================================== -->

                        <div class="field">

                            <div class="field-label">

                                <span class="field-name">
                                    Hip Circumference
                                </span>

                            </div>


                            <p class="field-description">

                                Measure around the fullest part
                                of your hips and seat.

                            </p>


                            <div class="input-wrap">

                                <input
                                    type="number"
                                    name="hip"
                                    id="hip"
                                    class="measurement-input <?= isset($errors['hip']) ? 'has-error' : '' ?>"
                                    value="<?= htmlspecialchars($hip) ?>"
                                    placeholder="e.g. 98"
                                    min="50"
                                    max="200"
                                    step="0.1"
                                    inputmode="decimal"
                                    required
                                >

                                <span class="input-unit">
                                    cm
                                </span>

                            </div>


                            <span class="field-error">
                                <?= $errors["hip"] ?? "" ?>
                            </span>

                        </div>


                        <!-- =================================================
                             HEIGHT
                        ================================================== -->

                        <div class="field full">

                            <div class="field-label">

                                <span class="field-name">
                                    Height
                                </span>

                            </div>


                            <p class="field-description">

                                Stand straight without shoes and measure
                                from the floor to the top of your head.

                            </p>


                            <div class="input-wrap">

                                <input
                                    type="number"
                                    name="height"
                                    id="height"
                                    class="measurement-input <?= isset($errors['height']) ? 'has-error' : '' ?>"
                                    value="<?= htmlspecialchars($height) ?>"
                                    placeholder="e.g. 168"
                                    min="120"
                                    max="220"
                                    step="0.1"
                                    inputmode="decimal"
                                    required
                                >

                                <span class="input-unit">
                                    cm
                                </span>

                            </div>


                            <span class="field-error">
                                <?= $errors["height"] ?? "" ?>
                            </span>

                        </div>


                    </div>


                    <!-- =================================================
                         SUBMIT BUTTONS
                    ================================================== -->

                    <div class="submit-area">

                        <?php if ($is_update_mode): ?>

                            <!-- UPDATE BODY TYPE -->

                            <button
                                type="submit"
                                class="submit-button"
                            >

                                Update Your Body Type

                                <i class="fa-solid fa-arrow-right"></i>

                            </button>


                            <!-- RETURN TO PROFILE -->

                            <a
                                href="profile.php"
                                class="return-profile-button"
                            >

                                <i class="fa-solid fa-arrow-left"></i>

                                Return to Profile

                            </a>


                        <?php else: ?>

                            <!-- NORMAL CALCULATION -->

                            <button
                                type="submit"
                                class="submit-button"
                            >

                                Calculate My Body Type

                                <i class="fa-solid fa-arrow-right"></i>

                            </button>

                        <?php endif; ?>

                    </div>


                </form>


            </div>


            <!-- =================================================
                 HOW TO MEASURE
            ================================================== -->

            <aside class="guide-side">


                <div class="guide-label">
                    Measurement Guide
                </div>


                <h2 class="guide-title">
                    How to measure
                </h2>


                <p class="guide-intro">

                    For the most accurate result, use a flexible
                    measuring tape and keep it comfortably fitted,
                    not tight.

                </p>


                <div class="guide-list">


                    <!-- SHOULDER -->

                    <div class="guide-item">

                        <div class="guide-number">
                            01
                        </div>

                        <div>

                            <h3>
                                Shoulder Circumference
                            </h3>

                            <p>

                                Wrap the tape around the shoulder
                                area to measure the full circumference.
                                Do not measure straight across.

                            </p>

                        </div>

                    </div>


                    <!-- BUST -->

                    <div class="guide-item">

                        <div class="guide-number">
                            02
                        </div>

                        <div>

                            <h3>
                                Bust Circumference
                            </h3>

                            <p>

                                Measure around the fullest part
                                of your bust while keeping the tape level.

                            </p>

                        </div>

                    </div>


                    <!-- WAIST -->

                    <div class="guide-item">

                        <div class="guide-number">
                            03
                        </div>

                        <div>

                            <h3>
                                Waist Circumference
                            </h3>

                            <p>

                                Measure around your natural waist.
                                Keep the tape comfortable rather than tight.

                            </p>

                        </div>

                    </div>


                    <!-- HIP -->

                    <div class="guide-item">

                        <div class="guide-number">
                            04
                        </div>

                        <div>

                            <h3>
                                Hip Circumference
                            </h3>

                            <p>

                                Measure around the fullest part
                                of your hips and seat.

                            </p>

                        </div>

                    </div>


                    <!-- HEIGHT -->

                    <div class="guide-item">

                        <div class="guide-number">
                            05
                        </div>

                        <div>

                            <h3>
                                Height
                            </h3>

                            <p>

                                Stand straight without shoes and
                                measure from the floor to the top
                                of your head.

                            </p>

                        </div>

                    </div>


                </div>


                <div class="guide-note">

                    <strong>Tip:</strong>
                    Keep the measuring tape parallel to the floor
                    when taking circumference measurements.

                </div>


            </aside>


        </section>


    </main>


    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>


        /* =====================================================
           INCH → CM CONVERTER
        ====================================================== */

        const inchInput =
            document.getElementById("inchInput");

        const cmResult =
            document.getElementById("cmResult");

        const converterError =
            document.getElementById("converterError");

        const calculateConverter =
            document.getElementById("calculateConverter");

        const clearConverter =
            document.getElementById("clearConverter");


        /* =====================================================
           CONVERTER VALIDATION
        ====================================================== */

        function validateConverter() {

            const value =
                inchInput.value.trim();

            let message = "";


            /* EMPTY */

            if (value === "") {

                message =
                    "Measurement is required.";
            }


            /* NUMBER */

            else if (
                !/^\d+(\.\d+)?$/.test(value)
            ) {

                message =
                    "Numbers only.";
            }


            else {

                const number =
                    Number(value);


                /* POSITIVE */

                if (number <= 0) {

                    message =
                        "Please enter a positive number.";
                }


                /* RANGE */

                else if (
                    number > 100
                ) {

                    message =
                        "Enter a value between 0 and 100 inches.";
                }

            }


            /* SHOW ERROR */

            if (message !== "") {

                inchInput.classList.add(
                    "has-error"
                );

                converterError.textContent =
                    message;

                cmResult.textContent =
                    "cm";

                return false;
            }


            /* NO ERROR */

            inchInput.classList.remove(
                "has-error"
            );

            converterError.textContent =
                "";

            return true;
        }


        /* =====================================================
           CALCULATE CONVERTER
        ====================================================== */

        calculateConverter.addEventListener(
            "click",
            function () {

                if (!validateConverter()) {
                    return;
                }


                const inches =
                    Number(
                        inchInput.value.trim()
                    );


                const centimetres =
                    inches * 2.54;


                cmResult.innerHTML =
                    "<strong>" +
                    centimetres.toFixed(1) +
                    " cm</strong>";

            }
        );


        /* =====================================================
           CLEAR CONVERTER
        ====================================================== */

        clearConverter.addEventListener(
            "click",
            function () {

                inchInput.value =
                    "";

                cmResult.textContent =
                    "cm";

                converterError.textContent =
                    "";

                inchInput.classList.remove(
                    "has-error"
                );

                inchInput.focus();

            }
        );


        /* =====================================================
           CONVERTER TYPING VALIDATION
        ====================================================== */

        inchInput.addEventListener(
            "input",
            function () {

                const value =
                    this.value;


                /* NEGATIVE NUMBER */

                if (value.includes("-")) {

                    converterError.textContent =
                        "Positive numbers only.";

                    inchInput.classList.add(
                        "has-error"
                    );

                    this.value =
                        value.replace(/-/g, "");

                    return;
                }


                /* INVALID CHARACTERS */

                if (
                    !/^\d*\.?\d*$/.test(value)
                ) {

                    converterError.textContent =
                        "Numbers only.";

                    inchInput.classList.add(
                        "has-error"
                    );

                    return;
                }


                /* VALID NUMBER */

                if (value !== "") {

                    inchInput.classList.remove(
                        "has-error"
                    );

                    converterError.textContent =
                        "";

                }

            }
        );


        /* =====================================================
           BLOCK -, +, e, E
        ====================================================== */

        inchInput.addEventListener(
            "keydown",
            function (event) {

                const key =
                    event.key;


                /* MINUS */

                if (key === "-") {

                    event.preventDefault();

                    converterError.textContent =
                        "Positive numbers only.";

                    inchInput.classList.add(
                        "has-error"
                    );

                    return;
                }


                /* PLUS */

                if (key === "+") {

                    event.preventDefault();

                    converterError.textContent =
                        "Numbers only.";

                    inchInput.classList.add(
                        "has-error"
                    );

                    return;
                }


                /* E */

                if (
                    key === "e" ||
                    key === "E"
                ) {

                    event.preventDefault();

                    converterError.textContent =
                        "Numbers only.";

                    inchInput.classList.add(
                        "has-error"
                    );

                    return;
                }

            }
        );


        /* =====================================================
           FORM VALIDATION
        ====================================================== */

        const measurementForm =
            document.getElementById(
                "measurementForm"
            );


        const rules = {

            shoulder: {
                min: 50,
                max: 160,
                required:
                    "Shoulder circumference is required."
            },

            bust: {
                min: 50,
                max: 180,
                required:
                    "Bust circumference is required."
            },

            waist: {
                min: 40,
                max: 180,
                required:
                    "Waist circumference is required."
            },

            hip: {
                min: 50,
                max: 200,
                required:
                    "Hip circumference is required."
            },

            height: {
                min: 120,
                max: 220,
                required:
                    "Height is required."
            }

        };


        measurementForm.addEventListener(
            "submit",
            function (event) {

                let valid =
                    true;


                /* ---------------------------------------------
                   INDIVIDUAL FIELDS
                ---------------------------------------------- */

                Object.keys(rules).forEach(
                    function (id) {

                        const input =
                            document.getElementById(id);

                        const field =
                            input.closest(".field");

                        const error =
                            field.querySelector(
                                ".field-error"
                            );

                        const value =
                            input.value.trim();

                        const rule =
                            rules[id];

                        let message =
                            "";


                        /* EMPTY */

                        if (value === "") {

                            message =
                                rule.required;
                        }


                        /* NUMBER */

                        else if (
                            !/^\d+(\.\d+)?$/.test(value)
                        ) {

                            message =
                                "Numbers only.";
                        }


                        else {

                            const number =
                                Number(value);


                            /* POSITIVE */

                            if (number <= 0) {

                                message =
                                    "Please enter a positive number greater than 0.";
                            }


                            /* RANGE */

                            else if (
                                number < rule.min ||
                                number > rule.max
                            ) {

                                message =
                                    "Enter a value between " +
                                    rule.min +
                                    " and " +
                                    rule.max +
                                    " cm.";
                            }

                        }


                        /* SHOW ERROR */

                        if (message !== "") {

                            input.classList.add(
                                "has-error"
                            );

                            error.textContent =
                                message;

                            valid =
                                false;

                        }


                        /* NO ERROR */

                        else {

                            input.classList.remove(
                                "has-error"
                            );

                            error.textContent =
                                "";
                        }

                    }
                );


                /* ---------------------------------------------
                   RELATIONSHIP CHECK
                ---------------------------------------------- */

                const shoulder =
                    Number(
                        document.getElementById(
                            "shoulder"
                        ).value
                    );


                const waist =
                    Number(
                        document.getElementById(
                            "waist"
                        ).value
                    );


                const hip =
                    Number(
                        document.getElementById(
                            "hip"
                        ).value
                    );


                const waistInput =
                    document.getElementById(
                        "waist"
                    );


                const waistField =
                    waistInput.closest(
                        ".field"
                    );


                const waistError =
                    waistField.querySelector(
                        ".field-error"
                    );


                if (
                    !isNaN(waist) &&
                    waist > 0
                ) {

                    if (
                        !isNaN(shoulder) &&
                        shoulder > 0 &&
                        waist >= shoulder
                    ) {

                        waistInput.classList.add(
                            "has-error"
                        );

                        waistError.textContent =
                            "Waist circumference should be smaller than shoulder circumference.";

                        valid =
                            false;
                    }


                    else if (
                        !isNaN(hip) &&
                        hip > 0 &&
                        waist >= hip
                    ) {

                        waistInput.classList.add(
                            "has-error"
                        );

                        waistError.textContent =
                            "Waist circumference should be smaller than hip circumference.";

                        valid =
                            false;
                    }

                }


                /* ---------------------------------------------
                   STOP SUBMISSION
                ---------------------------------------------- */

                if (!valid) {

                    event.preventDefault();


                    const firstError =
                        document.querySelector(
                            ".measurement-input.has-error"
                        );


                    if (firstError) {

                        firstError.focus();

                    }

                }


                /* ---------------------------------------------
                   SHOW LOADING SPINNER
                   ONLY IF FORM IS VALID
                ---------------------------------------------- */

                else {

                    const submitButton =
                        measurementForm.querySelector(
                            ".submit-button"
                        );


                    submitButton.classList.add(
                        "loading"
                    );


                    <?php if ($is_update_mode): ?>

                    submitButton.innerHTML =
                        'Updating <span class="loading-spinner"></span>';

                    <?php else: ?>

                    submitButton.innerHTML =
                        'Calculating <span class="loading-spinner"></span>';

                    <?php endif; ?>

                }

            }
        );


        /* =====================================================
           MEASUREMENT INPUT VALIDATION
        ====================================================== */

        document
            .querySelectorAll(
                ".measurement-input"
            )
            .forEach(
                function (input) {

                    const errorBox =
                        input
                            .closest(".field")
                            .querySelector(".field-error");


                    /* -----------------------------------------
                       BLOCK INVALID KEYS
                    ------------------------------------------ */

                    input.addEventListener(
                        "keydown",
                        function (event) {

                            const key =
                                event.key;


                            /* MINUS */

                            if (key === "-") {

                                event.preventDefault();

                                errorBox.textContent =
                                    "Positive numbers only.";

                                input.classList.add(
                                    "has-error"
                                );

                                return;
                            }


                            /* PLUS */

                            if (key === "+") {

                                event.preventDefault();

                                errorBox.textContent =
                                    "Numbers only.";

                                input.classList.add(
                                    "has-error"
                                );

                                return;
                            }


                            /* E */

                            if (
                                key === "e" ||
                                key === "E"
                            ) {

                                event.preventDefault();

                                errorBox.textContent =
                                    "Numbers only.";

                                input.classList.add(
                                    "has-error"
                                );

                                return;
                            }

                        }
                    );


                    /* -----------------------------------------
                       CHECK TYPED / PASTED VALUES
                    ------------------------------------------ */

                    input.addEventListener(
                        "input",
                        function () {

                            const value =
                                this.value;


                            /* NEGATIVE NUMBER */

                            if (
                                value.includes("-")
                            ) {

                                errorBox.textContent =
                                    "Positive numbers only.";

                                input.classList.add(
                                    "has-error"
                                );

                                this.value =
                                    value.replace(
                                        /-/g,
                                        ""
                                    );

                                return;
                            }


                            /* INVALID CHARACTERS */

                            if (
                                !/^\d*\.?\d*$/.test(value)
                            ) {

                                errorBox.textContent =
                                    "Numbers only.";

                                input.classList.add(
                                    "has-error"
                                );

                                return;
                            }


                            /* VALID VALUE */

                            if (
                                value !== ""
                            ) {

                                errorBox.textContent =
                                    "";

                                input.classList.remove(
                                    "has-error"
                                );

                            }

                        }
                    );

                }
            );


        /* =====================================================
           MOBILE NAVIGATION
        ====================================================== */

        document.addEventListener(
            "DOMContentLoaded",
            function () {

                const menuToggle =
                    document.getElementById(
                        "menuToggle"
                    );

                const navMenu =
                    document.getElementById(
                        "navMenu"
                    );


                /* MOBILE MENU */

                if (
                    menuToggle &&
                    navMenu
                ) {

                    menuToggle.addEventListener(
                        "click",
                        function (event) {

                            event.stopPropagation();

                            navMenu.classList.toggle(
                                "active"
                            );

                        }
                    );


                    document.addEventListener(
                        "click",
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
                                    "active"
                                );

                            }

                        }
                    );

                }


                /* MOBILE DROPDOWNS */

                const dropdownTriggers =
                    document.querySelectorAll(
                        ".dropdown-trigger, .user-dropdown .btn-profile"
                    );


                dropdownTriggers.forEach(
                    function (trigger) {

                        trigger.addEventListener(
                            "click",
                            function (event) {

                                if (
                                    window.innerWidth <= 992
                                ) {

                                    event.preventDefault();

                                    event.stopPropagation();


                                    const parentDropdown =
                                        this.closest(
                                            ".dropdown"
                                        );


                                    if (
                                        parentDropdown
                                    ) {

                                        parentDropdown.classList.toggle(
                                            "show-mobile-dropdown"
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