
<?php

session_start();

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];


/* =========================================================
   GET USER INFORMATION
========================================================= */

$stmt = $conn->prepare("
    SELECT username, body_type
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

$user_name = $user['username'] ?? 'there';
$body_type = $user['body_type'] ?? null;


/* =========================================================
   CHECK BODY TYPE
========================================================= */

if (empty($body_type)) {
    header("Location: measurement.php");
    exit();
}


/* =========================================================
   FILTERS
========================================================= */

$selected_style = $_GET['style'] ?? 'All';
$selected_category = $_GET['category'] ?? 'All';


/* =========================================================
   BODY TYPE INFORMATION
========================================================= */

$body_descriptions = [

    'Hourglass' => [
        'title' => 'Balanced & beautifully defined',
        'description' =>
            'Your shoulders and hips are naturally balanced with a defined waist. These recommendations focus on fitted silhouettes, waist definition and pieces that celebrate your natural proportions.'
    ],

    'Pear' => [
        'title' => 'Elegant balance from top to bottom',
        'description' =>
            'Your lower body is naturally fuller than your upper body. These recommendations bring attention upward while creating beautiful balance through your overall silhouette.'
    ],

    'Rectangle' => [
        'title' => 'Effortless & naturally streamlined',
        'description' =>
            'Your shoulders, waist and hips have a similar proportion. These recommendations add shape and definition through interesting textures, layers and waist-focused silhouettes.'
    ],

    'Inverted Triangle' => [
        'title' => 'Strong shoulders with graceful balance',
        'description' =>
            'Your upper body is naturally broader than your lower body. These recommendations add visual interest and volume to the lower half while keeping the overall silhouette balanced.'
    ]

];

$body_info = $body_descriptions[$body_type] ?? [

    'title' => 'Made for your unique silhouette',

    'description' =>
        'These recommendations are selected according to your saved body type and proportions.'
];


/* =========================================================
   RUN PYTHON RECOMMENDATION ENGINE
========================================================= */

function getPrologRecommendations($body_type)
{
    $pythonPath = "python";

    $safeBodyType = strtolower(trim($body_type));

    $allowedBodyTypes = [
        'hourglass',
        'pear',
        'rectangle',
        'inverted triangle'
    ];

    if (!in_array(
        $safeBodyType,
        $allowedBodyTypes,
        true
    )) {
        return [];
    }

    $projectPath = __DIR__;

    $recommendScript =
        $projectPath .
        DIRECTORY_SEPARATOR .
        "recommend.py";

    $safeScriptPath =
        '"' .
        str_replace(
            '"',
            '\\"',
            $recommendScript
        ) .
        '"';

    $command =
        $pythonPath .
        ' ' .
        $safeScriptPath .
        ' ' .
        escapeshellarg($safeBodyType) .
        ' 2>&1';

    $output = shell_exec($command);

    if (
        $output === null ||
        trim($output) === ''
    ) {
        return [];
    }

    $data = json_decode(
        trim($output),
        true
    );

    if (
        !is_array($data) ||
        ($data['status'] ?? '') !== 'success'
    ) {
        return [];
    }

    $ids = $data['outfit_ids'] ?? [];

    if (!is_array($ids)) {
        return [];
    }

    $ids = array_map(
        'intval',
        $ids
    );

    return array_values(
        array_unique($ids)
    );
}


/* =========================================================
   GET RECOMMENDED OUTFIT IDS
========================================================= */

$prolog_ids =
    getPrologRecommendations($body_type);


/* =========================================================
   GET OUTFITS FROM MYSQL
========================================================= */

$outfits = [];

if (!empty($prolog_ids)) {

    $placeholders = implode(
        ',',
        array_fill(
            0,
            count($prolog_ids),
            '?'
        )
    );

    $types = str_repeat(
        'i',
        count($prolog_ids)
    );

    $sql = "
        SELECT
            outfit_id,
            outfit_name,
            category,
            style,
            image
        FROM outfits
        WHERE outfit_id IN ($placeholders)
        ORDER BY outfit_id
    ";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            $types,
            ...$prolog_ids
        );

        $stmt->execute();

        $result =
            $stmt->get_result();

        while (
            $row =
            $result->fetch_assoc()
        ) {

            if (
                $selected_style !== 'All' &&
                $row['style'] !== $selected_style
            ) {
                continue;
            }

            if (
                $selected_category !== 'All' &&
                $row['category'] !== $selected_category
            ) {
                continue;
            }

            $outfits[] = $row;
        }

        $stmt->close();
    }
}


/* =========================================================
   GET USER FAVORITES
========================================================= */

$favorite_ids = [];

$fav_stmt = $conn->prepare("
    SELECT outfit_id
    FROM favorites
    WHERE user_id = ?
");

if ($fav_stmt) {

    $fav_stmt->bind_param(
        "i",
        $user_id
    );

    $fav_stmt->execute();

    $fav_result =
        $fav_stmt->get_result();

    while (
        $fav =
        $fav_result->fetch_assoc()
    ) {

        $favorite_ids[] =
            (int)$fav['outfit_id'];
    }

    $fav_stmt->close();
}


/* =========================================================
   ORGANIZE OUTFITS BY CATEGORY
========================================================= */

$recommended = [
    'Dress' => [],
    'Top' => [],
    'Bottom' => []
];

foreach ($outfits as $outfit) {

    $category =
        $outfit['category'];

    if (
        isset(
            $recommended[$category]
        )
    ) {

        $recommended[$category][] =
            $outfit;
    }
}


/* =========================================================
   CATEGORY TITLES
========================================================= */

$category_names = [
    'Dress' => 'Recommended Dresses',
    'Top' => 'Recommended Tops',
    'Bottom' => 'Recommended Bottoms'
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

<title>Siloura — Your Recommendations</title>


<!-- =====================================================
     BOOTSTRAP
====================================================== -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet"
>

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
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="nav.css"
>


<style>

/* =========================================================
   ROOT
========================================================= */

:root {

    --pink: #d95b7d;

    --pink-dark: #bd4567;

    --pink-light: #f9e8ed;

    --background: #fdf7f7;

    --white: #ffffff;

    --dark: #292225;

    --muted: #8f8588;

    --border: #eee1e5;

    --serif: 'Playfair Display', Georgia, serif;

    --sans: 'DM Sans', sans-serif;
}


/* =========================================================
   GLOBAL
========================================================= */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {

    margin: 0;

    background:
        linear-gradient(
            180deg,
            #fffafb 0%,
            #fdf6f7 100%
        );

    color: var(--dark);

    font-family: var(--sans);

    line-height: 1.6;

    overflow-x: hidden;
}


/* =========================================================
   HERO
========================================================= */

.recommendation-hero {

    max-width: 1160px;

    margin: 0 auto;

    padding:
        50px
        24px
        28px;
}

.hero-card {

    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            120deg,
            #ffffff 0%,
            #fff8f9 100%
        );

    border:
        1px solid
        var(--border);

    border-radius: 30px;

    padding:
        48px
        52px;

    box-shadow:
        0 20px 50px
        rgba(94, 44, 58, 0.07);
}

.hero-card::before {

    content: "";

    position: absolute;

    width: 310px;
    height: 310px;

    border-radius: 50%;

    background:
        rgba(217, 91, 125, 0.08);

    right: -120px;
    top: -140px;
}

.hero-card::after {

    content: "";

    position: absolute;

    width: 130px;
    height: 130px;

    border-radius: 50%;

    background:
        rgba(217, 91, 125, 0.05);

    right: 180px;
    bottom: -90px;
}

.hero-content {

    position: relative;

    z-index: 2;
}

.hero-tag {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    background:
        var(--pink-light);

    color:
        var(--pink);

    padding:
        7px
        14px;

    border-radius: 30px;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 1.3px;

    text-transform: uppercase;

    margin-bottom: 18px;
}

.hero-card h1 {

    font-family:
        var(--serif);

    font-size:
        clamp(
            2.2rem,
            5vw,
            3.4rem
        );

    font-weight: 500;

    line-height: 1.15;

    margin:
        0 0 15px;

    max-width: 760px;
}

.hero-card h1 span {

    color:
        var(--pink);

    font-style: italic;
}

.hero-subtitle {

    font-family:
        var(--serif);

    color:
        var(--pink);

    font-size: 1rem;

    margin-bottom: 8px;
}

.hero-description {

    max-width: 730px;

    color:
        var(--muted);

    font-size: 0.92rem;

    line-height: 1.8;

    margin: 0;
}


/* =========================================================
   FILTER
========================================================= */

.filter-section {

    max-width: 1160px;

    margin: 0 auto;

    padding:
        0
        24px
        30px;
}

.filter-card {

    background:
        var(--white);

    border:
        1px solid
        var(--border);

    border-radius: 18px;

    padding:
        12px
        14px;

    display: flex;

    align-items: center;

    gap: 10px;

    flex-wrap: wrap;

    box-shadow:
        0 8px 25px
        rgba(60, 32, 40, 0.04);
}

.filter-label {

    font-size: 11px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 1.2px;

    color:
        var(--muted);

    padding-left: 8px;
}

.filter-select {

    border:
        1px solid
        var(--border);

    border-radius: 10px;

    padding:
        9px
        38px
        9px
        13px;

    font-family:
        var(--sans);

    font-size: 13px;

    color:
        var(--dark);

    min-width: 170px;

    background-color:
        #fff;
}

.filter-select:focus {

    border-color:
        var(--pink);

    box-shadow:
        0 0 0 3px
        rgba(217, 91, 125, 0.10);
}

.filter-button {

    border: none;

    background:
        var(--pink);

    color: white;

    border-radius: 10px;

    padding:
        10px
        19px;

    font-size: 13px;

    font-weight: 600;

    transition:
        all 0.2s ease;
}

.filter-button:hover {

    background:
        var(--pink-dark);

    transform:
        translateY(-1px);
}

.clear-filter {

    color:
        var(--muted);

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    padding: 8px;
}

.clear-filter:hover {

    color:
        var(--pink);
}


/* =========================================================
   CATEGORY
========================================================= */

.recommendation-section {

    max-width: 1160px;

    margin: 0 auto;

    padding:
        20px
        24px
        25px;
}

.section-heading {

    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    margin-bottom: 17px;
}

.heading-left {

    display: flex;

    align-items: center;

    gap: 13px;
}

.category-number {

    width: 38px;

    height: 38px;

    flex:
        0 0 38px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        var(--pink-light);

    color:
        var(--pink);

    font-family:
        var(--serif);

    font-size: 16px;
}

.section-heading h2 {

    font-family:
        var(--serif);

    font-size: 1.7rem;

    font-weight: 500;

    margin: 0;
}

.section-heading p {

    color:
        var(--muted);

    font-size: 12px;

    margin:
        3px
        0
        0;
}

.item-count {

    color:
        var(--muted);

    font-size: 12px;

    font-weight: 600;
}


/* =========================================================
   HORIZONTAL SCROLL WRAPPER
========================================================= */

.outfit-scroll-wrapper {

    position: relative;

    width: 100%;
}


/* =========================================================
   HORIZONTAL SCROLL
========================================================= */

.outfit-scroll {

    display: flex;

    gap: 18px;

    overflow-x: auto;

    overflow-y: hidden;

    padding:
        3px
        4px
        15px;

    scroll-snap-type:
        x mandatory;

    scrollbar-width: thin;

    scrollbar-color:
        #e4c5ce
        transparent;

    scroll-behavior: smooth;
}

.outfit-scroll::-webkit-scrollbar {

    height: 6px;
}

.outfit-scroll::-webkit-scrollbar-track {

    background:
        transparent;
}

.outfit-scroll::-webkit-scrollbar-thumb {

    background:
        #e4c5ce;

    border-radius: 20px;
}


/* =========================================================
   CLICKABLE LEFT / RIGHT SCROLL ARROWS
========================================================= */

.scroll-arrow {

    position: absolute;

    top: 45%;

    transform:
        translateY(-50%);

    width: 40px;

    height: 40px;

    border-radius: 50%;

    border:
        1px solid
        var(--border);

    background:
        rgba(255, 255, 255, 0.96);

    color:
        var(--pink);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 18px;

    box-shadow:
        0 7px 20px
        rgba(60, 32, 40, 0.14);

    z-index: 30;

    cursor: pointer;

    transition:
        opacity 0.25s ease,
        visibility 0.25s ease,
        transform 0.2s ease,
        background 0.2s ease,
        color 0.2s ease;
}

.scroll-arrow:hover {

    background:
        var(--pink);

    color:
        white;

    transform:
        translateY(-50%)
        scale(1.06);
}

.scroll-arrow-left {

    left: 8px;
}

.scroll-arrow-right {

    right: 8px;
}

.scroll-arrow.hidden {

    opacity: 0;

    visibility: hidden;

    pointer-events: none;
}


/* =========================================================
   OUTFIT CARD
========================================================= */

.outfit-card {

    background:
        var(--white);

    border:
        1px solid
        var(--border);

    border-radius: 18px;

    overflow: hidden;

    position: relative;

    flex:
        0 0 235px;

    scroll-snap-align:
        start;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;

    cursor: pointer;
}

.outfit-card:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 15px 35px
        rgba(80, 35, 50, 0.10);
}


/* =========================================================
   OUTFIT IMAGE
========================================================= */

.outfit-image {

    height: 235px;

    position: relative;

    overflow: hidden;

    background:
        #f7eff1;
}

.outfit-image img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

    transition:
        transform 0.45s ease;
}

.outfit-card:hover
.outfit-image img {

    transform:
        scale(1.035);
}


/* =========================================================
   CONTENT
========================================================= */

.outfit-content {

    padding:
        14px
        15px
        16px;
}


/* =========================================================
   STYLE TAG
   MATCHED TO OUTFIT DETAIL CARD
========================================================= */

.style-tag {

    display: inline-block;

    color:
        var(--pink);

    background:
        var(--pink-light);

    border-radius: 30px;

    padding:
        4px
        9px;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 0.8px;

    margin-bottom: 7px;
}


/* =========================================================
   OUTFIT NAME + HEART
========================================================= */

.outfit-title-row {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    margin-bottom: 5px;
}


/* =========================================================
   OUTFIT NAME
   MATCHED TO OUTFIT DETAIL CARD
========================================================= */

.outfit-name {

    font-family:
        var(--serif);

    font-size: 1.08rem;

    font-weight: 500;

    line-height: 1.3;

    margin: 0;

    flex: 1;

    min-width: 0;
}


/* =========================================================
   FAVORITE BUTTON
========================================================= */

.favorite-button {

    width: 34px;

    height: 34px;

    flex:
        0 0 34px;

    border:
        1px solid
        var(--border);

    border-radius: 50%;

    background:
        #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    color:
        var(--dark);

    font-size: 0.9rem;

    cursor: pointer;

    transition:
        transform 0.2s ease,
        color 0.2s ease,
        background 0.2s ease,
        border-color 0.2s ease;

    z-index: 20;
}

.favorite-button:hover {

    transform:
        scale(1.08);

    color:
        var(--pink);

    border-color:
        var(--pink);
}

.favorite-button.saved {

    color:
        var(--pink);

    background:
        #fff1f4;

    border-color:
        #f3cbd5;
}

.favorite-button.loading {

    opacity: 0.6;

    pointer-events: none;
}


/* =========================================================
   OUTFIT TYPE
   MATCHED TO OUTFIT DETAIL CARD
========================================================= */

.outfit-type {

    font-size: 9px;

    color:
        var(--muted);

    text-transform: uppercase;

    letter-spacing: 1px;

    font-weight: 700;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-card {

    background:
        white;

    border:
        1px solid
        var(--border);

    border-radius: 18px;

    padding:
        40px
        25px;

    text-align: center;

    color:
        var(--muted);
}

.empty-card i {

    display: block;

    color:
        var(--pink);

    font-size: 28px;

    margin-bottom: 10px;
}

.empty-card strong {

    color:
        var(--dark);

    font-size: 14px;
}

.empty-card p {

    font-size: 12px;
}


/* =========================================================
   FAVORITES BANNER
========================================================= */

.favorites-link {

    max-width: 1160px;

    margin:
        25px
        auto
        65px;

    padding:
        0
        24px;
}

.favorites-banner {

    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            120deg,
            #30252a,
            #443139
        );

    color: white;

    border-radius: 22px;

    padding:
        28px
        32px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}

.favorites-banner h3 {

    font-family:
        var(--serif);

    font-weight: 500;

    font-size: 1.45rem;

    margin:
        0
        0
        5px;
}

.favorites-banner p {

    color:
        rgba(255,255,255,0.68);

    font-size: 12px;

    margin: 0;
}

.favorites-banner a {

    position: relative;

    z-index: 2;

    color: white;

    background:
        var(--pink);

    text-decoration: none;

    padding:
        10px
        17px;

    border-radius: 10px;

    font-size: 12px;

    font-weight: 600;

    white-space: nowrap;
}

.favorites-banner a:hover {

    background:
        var(--pink-dark);

    color: white;
}


/* =========================================================
   SAVED FAVORITE TOAST
========================================================= */

.favorite-toast {

    position: fixed;

    right: 25px;

    bottom: 25px;

    background:
        #30252a;

    color: white;

    padding:
        14px
        18px;

    border-radius: 14px;

    box-shadow:
        0 10px 30px
        rgba(0,0,0,0.18);

    display: flex;

    align-items: center;

    gap: 12px;

    z-index: 9999;

    opacity: 0;

    transform:
        translateY(20px);

    pointer-events: none;

    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}

.favorite-toast.show {

    opacity: 1;

    transform:
        translateY(0);

    pointer-events: auto;
}

.favorite-toast-icon {

    width: 34px;

    height: 34px;

    border-radius: 50%;

    background:
        #fff1f4;

    color:
        var(--pink);

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;
}

.favorite-toast-content {

    display: flex;

    flex-direction: column;

    gap: 2px;
}

.favorite-toast-title {

    font-size: 13px;

    font-weight: 700;
}

.favorite-toast-text {

    font-size: 11px;

    color:
        rgba(255,255,255,0.65);
}

.favorite-toast-link {

    color: white;

    background:
        var(--pink);

    text-decoration: none;

    padding:
        7px
        11px;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 600;

    white-space: nowrap;

    transition:
        0.2s ease;
}

.favorite-toast-link:hover {

    background:
        var(--pink-dark);

    color: white;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .recommendation-hero {

        padding-top: 35px;
    }

    .hero-card {

        padding:
            40px
            35px;
    }
}


@media (max-width: 700px) {

    .recommendation-hero {

        padding:
            30px
            18px
            20px;
    }

    .hero-card {

        padding:
            35px
            24px;

        border-radius: 23px;
    }

    .hero-card h1 {

        font-size: 2.2rem;
    }

    .hero-description {

        font-size: 0.88rem;
    }


    /* FILTER */

    .filter-section {

        padding:
            0
            18px
            25px;
    }

    .filter-card {

        flex-direction: column;

        align-items: stretch;

        padding: 15px;
    }

    .filter-label {

        padding: 0;
    }

    .filter-select,
    .filter-button {

        width: 100%;
    }


    /* CATEGORY */

    .recommendation-section {

        padding:
            18px
            18px
            25px;
    }

    .section-heading {

        align-items: flex-start;
    }

    .item-count {

        display: none;
    }


    /* HORIZONTAL SCROLL */

    .outfit-scroll {

        gap: 12px;

        margin-right: -18px;

        padding-right: 45px;

        scroll-snap-type:
            x mandatory;
    }

    .outfit-card {

        flex-basis: 190px;
    }

    .outfit-image {

        height: 215px;
    }


    /* CLICKABLE ARROWS */

    .scroll-arrow {

        width: 35px;

        height: 35px;

        font-size: 16px;
    }

    .scroll-arrow-left {

        left: 5px;
    }

    .scroll-arrow-right {

        right: 8px;
    }


    /* FAVORITE */

    .favorite-button {

        width: 32px;

        height: 32px;

        flex-basis: 32px;
    }


    /* FAVORITES BANNER */

    .favorites-link {

        margin:
            20px
            auto
            45px;

        padding:
            0
            18px;
    }

    .favorites-banner {

        flex-direction: column;

        align-items: flex-start;

        padding: 25px;
    }

    .favorites-banner a {

        width: 100%;

        text-align: center;
    }


    /* TOAST */

    .favorite-toast {

        left: 15px;

        right: 15px;

        bottom: 15px;

        justify-content:
            space-between;
    }
}


@media (max-width: 400px) {

    .outfit-card {

        flex-basis: 175px;
    }

    .outfit-image {

        height: 200px;
    }

    .outfit-name {

        font-size: 1rem;
    }

    .favorite-button {

        width: 30px;

        height: 30px;

        flex-basis: 30px;

        font-size: 0.8rem;
    }
}

</style>

</head>


<body>


<?php include 'nav.php'; ?>


<!-- ======================================================
     FAVORITE TOAST
======================================================= -->

<div
    id="favoriteToast"
    class="favorite-toast"
>

    <div class="favorite-toast-icon">

        <i class="bi bi-heart-fill"></i>

    </div>


    <div class="favorite-toast-content">

        <div class="favorite-toast-title">
            Saved to Favorites
        </div>

        <div class="favorite-toast-text">
            This outfit has been added to your collection.
        </div>

    </div>


    <a
        href="favorites.php"
        class="favorite-toast-link"
    >
        View Favorites
    </a>

</div>


<!-- ======================================================
     HERO
======================================================= -->

<section class="recommendation-hero">

    <div class="hero-card">

        <div class="hero-content">

            <span class="hero-tag">

                <i class="bi bi-stars"></i>

                Personalized for you

            </span>


            <h1>

                Style that works with your

                <span>

                    <?= htmlspecialchars($body_type) ?>

                </span>

                shape.

            </h1>


            <div class="hero-subtitle">

                <?= htmlspecialchars(
                    $body_info['title']
                ) ?>

            </div>


            <p class="hero-description">

                <?= htmlspecialchars(
                    $body_info['description']
                ) ?>

            </p>

        </div>

    </div>

</section>


<!-- ======================================================
     FILTERS
======================================================= -->

<section class="filter-section">

    <form
        method="GET"
        action="recommendation.php"
    >

        <div class="filter-card">

            <span class="filter-label">
                Filter by
            </span>


            <select
                name="category"
                class="form-select filter-select"
            >

                <option
                    value="All"
                    <?= $selected_category === 'All'
                        ? 'selected'
                        : '' ?>
                >
                    All Categories
                </option>


                <option
                    value="Dress"
                    <?= $selected_category === 'Dress'
                        ? 'selected'
                        : '' ?>
                >
                    Dresses
                </option>


                <option
                    value="Top"
                    <?= $selected_category === 'Top'
                        ? 'selected'
                        : '' ?>
                >
                    Tops
                </option>


                <option
                    value="Bottom"
                    <?= $selected_category === 'Bottom'
                        ? 'selected'
                        : '' ?>
                >
                    Bottoms
                </option>

            </select>


            <select
                name="style"
                class="form-select filter-select"
            >

                <option
                    value="All"
                    <?= $selected_style === 'All'
                        ? 'selected'
                        : '' ?>
                >
                    All Styles
                </option>


                <option
                    value="Casual Chic"
                    <?= $selected_style === 'Casual Chic'
                        ? 'selected'
                        : '' ?>
                >
                    Casual Chic
                </option>


                <option
                    value="Minimalist"
                    <?= $selected_style === 'Minimalist'
                        ? 'selected'
                        : '' ?>
                >
                    Minimalist
                </option>


                <option
                    value="Old Money"
                    <?= $selected_style === 'Old Money'
                        ? 'selected'
                        : '' ?>
                >
                    Old Money
                </option>


                <option
                    value="Streetwear"
                    <?= $selected_style === 'Streetwear'
                        ? 'selected'
                        : '' ?>
                >
                    Streetwear
                </option>

            </select>


            <button
                type="submit"
                class="filter-button"
            >

                <i class="bi bi-sliders2 me-1"></i>

                Apply Filters

            </button>


            <a
                href="recommendation.php"
                class="clear-filter"
            >
                Clear
            </a>

        </div>

    </form>

</section>


<!-- ======================================================
     RECOMMENDATIONS
======================================================= -->

<?php $section_number = 1; ?>


<?php foreach (
    $category_names
    as $category => $category_title
): ?>


    <?php

    if (
        $selected_category !== 'All' &&
        $selected_category !== $category
    ) {
        continue;
    }

    $items =
        $recommended[$category];

    ?>


    <section class="recommendation-section">


        <div class="section-heading">


            <div class="heading-left">


                <div class="category-number">

                    <?= $section_number ?>

                </div>


                <div>

                    <h2>

                        <?= htmlspecialchars(
                            $category_title
                        ) ?>

                    </h2>


                    <p>

                        Curated for your

                        <?= htmlspecialchars(
                            $body_type
                        ) ?>

                        proportions

                    </p>

                </div>

            </div>


            <?php if (!empty($items)): ?>

                <div class="item-count">

                    <?= count($items) ?>

                    <?= count($items) === 1
                        ? 'look'
                        : 'looks' ?>

                </div>

            <?php endif; ?>


        </div>


        <?php if (!empty($items)): ?>


            <!-- ==================================================
                 HORIZONTAL SCROLL WRAPPER
            =================================================== -->

            <div class="outfit-scroll-wrapper">


                <!-- ==================================================
                     LEFT ARROW
                =================================================== -->

                <?php if (count($items) > 3): ?>

                    <button
                        type="button"
                        class="scroll-arrow scroll-arrow-left"
                        aria-label="Scroll left"
                    >

                        <i class="bi bi-chevron-left"></i>

                    </button>

                <?php endif; ?>


                <!-- ==================================================
                     OUTFIT SCROLL
                =================================================== -->

                <div class="outfit-scroll">


                    <?php foreach ($items as $outfit): ?>


                        <?php

                        $outfit_id =
                            (int)$outfit['outfit_id'];

                        $is_favorite =
                            in_array(
                                $outfit_id,
                                $favorite_ids,
                                true
                            );

                        ?>


                        <!-- ==================================================
                             OUTFIT CARD
                        =================================================== -->

                        <article
                            class="outfit-card"
                            data-outfit-id="<?= $outfit_id ?>"
                            tabindex="0"
                            role="link"
                            aria-label="View <?= htmlspecialchars(
                                $outfit['outfit_name']
                            ) ?>"
                        >


                            <!-- IMAGE -->

                            <div class="outfit-image">

                                <img
                                    src="images/<?= htmlspecialchars(
                                        $outfit['image']
                                    ) ?>"
                                    alt="<?= htmlspecialchars(
                                        $outfit['outfit_name']
                                    ) ?>"
                                    loading="lazy"
                                >

                            </div>


                            <!-- CONTENT -->

                            <div class="outfit-content">


                                <span class="style-tag">

                                    <?= htmlspecialchars(
                                        $outfit['style']
                                    ) ?>

                                </span>


                                <!-- NAME + HEART -->

                                <div class="outfit-title-row">


                                    <h3 class="outfit-name">

                                        <?= htmlspecialchars(
                                            $outfit['outfit_name']
                                        ) ?>

                                    </h3>


                                    <!-- FAVORITE BUTTON -->

                                    <button
                                        type="button"
                                        class="favorite-button <?= $is_favorite
                                            ? 'saved'
                                            : '' ?>"
                                        data-outfit-id="<?= $outfit_id ?>"
                                        title="<?= $is_favorite
                                            ? 'Remove from favorites'
                                            : 'Save to favorites' ?>"
                                        aria-label="<?= $is_favorite
                                            ? 'Remove from favorites'
                                            : 'Save to favorites' ?>"
                                    >


                                        <i
                                            class="bi <?= $is_favorite
                                                ? 'bi-heart-fill'
                                                : 'bi-heart' ?>"
                                        ></i>


                                    </button>


                                </div>


                                <div class="outfit-type">

                                    <?= htmlspecialchars(
                                        $outfit['category']
                                    ) ?>

                                </div>


                            </div>


                        </article>


                    <?php endforeach; ?>


                </div>


                <!-- ==================================================
                     RIGHT ARROW
                =================================================== -->

                <?php if (count($items) > 3): ?>

                    <button
                        type="button"
                        class="scroll-arrow scroll-arrow-right"
                        aria-label="Scroll right"
                    >

                        <i class="bi bi-chevron-right"></i>

                    </button>

                <?php endif; ?>


            </div>


        <?php else: ?>


            <div class="empty-card">

                <i class="bi bi-stars"></i>


                <strong>
                    No recommendations found.
                </strong>


                <p class="mb-0 mt-1">

                    Try another fashion style or category.

                </p>

            </div>


        <?php endif; ?>


    </section>


    <?php $section_number++; ?>


<?php endforeach; ?>


<!-- ======================================================
     FAVORITES BANNER
======================================================= -->

<div class="favorites-link">


    <div class="favorites-banner">


        <div>

            <h3>
                Your saved style collection
            </h3>


            <p>
                Keep the looks you love in one beautiful collection.
            </p>

        </div>


        <a href="favorites.php">

            <i class="bi bi-heart-fill me-1"></i>

            View Favorites

        </a>


    </div>


</div>


<!-- ======================================================
     JAVASCRIPT
======================================================= -->

<script>

/* =========================================================
   SHOW FAVORITE TOAST
========================================================= */

let favoriteToastTimer = null;

function showFavoriteToast() {

    const toast = document.getElementById('favoriteToast');

    if (!toast) {
        return;
    }

    if (favoriteToastTimer) {
        clearTimeout(favoriteToastTimer);
    }

    toast.classList.add('show');

    favoriteToastTimer = setTimeout(function () {

        toast.classList.remove('show');

    }, 4000);
}


/* =========================================================
   DOM READY
========================================================= */

document.addEventListener('DOMContentLoaded', function () {


    /* =====================================================
       FAVORITE BUTTONS
    ===================================================== */

    const favoriteButtons =
        document.querySelectorAll('.favorite-button');

    favoriteButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            /* Prevent outfit card click */
            event.preventDefault();
            event.stopPropagation();


            const outfitId =
                button.getAttribute('data-outfit-id');


            console.log(
                'Sending outfit ID:',
                outfitId
            );


            /* =================================================
               VALIDATE ID
            ================================================= */

            if (!outfitId || outfitId === '0') {

                console.error(
                    'Invalid outfit ID:',
                    outfitId
                );

                return;
            }


            /* =================================================
               PREVENT DOUBLE CLICK
            ================================================= */

            if (button.classList.contains('loading')) {
                return;
            }

            button.classList.add('loading');


            /* =================================================
               CREATE POST DATA
            ================================================= */

            const formData = new FormData();

            formData.append(
                'outfit_id',
                outfitId
            );


            /* =================================================
               SEND REQUEST
            ================================================= */

            fetch(
                'save_favorite.php',
                {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',

                    headers: {
                        'Accept': 'application/json'
                    }
                }
            )

            .then(function (response) {

                return response.text()
                    .then(function (text) {

                        console.log(
                            'save_favorite.php:',
                            text
                        );


                        if (!response.ok) {

                            throw new Error(
                                'HTTP ' +
                                response.status +
                                ': ' +
                                text
                            );
                        }


                        let data;

                        try {

                            data = JSON.parse(text);

                        }
                        catch (error) {

                            throw new Error(
                                'Invalid JSON response: ' +
                                text
                            );
                        }


                        return data;

                    });

            })


            .then(function (data) {

                const icon =
                    button.querySelector('i');


                /* =============================================
                   SAVED
                ============================================== */

                if (data.status === 'saved') {

                    button.classList.add('saved');


                    if (icon) {

                        icon.classList.remove(
                            'bi-heart'
                        );

                        icon.classList.add(
                            'bi-heart-fill'
                        );

                    }


                    button.title =
                        'Remove from favorites';


                    button.setAttribute(
                        'aria-label',
                        'Remove from favorites'
                    );


                    showFavoriteToast();


                    console.log(
                        'Outfit saved:',
                        outfitId
                    );

                }


                /* =============================================
                   REMOVED
                ============================================== */

                else if (data.status === 'removed') {

                    button.classList.remove('saved');


                    if (icon) {

                        icon.classList.remove(
                            'bi-heart-fill'
                        );

                        icon.classList.add(
                            'bi-heart'
                        );

                    }


                    button.title =
                        'Save to favorites';


                    button.setAttribute(
                        'aria-label',
                        'Save to favorites'
                    );


                    console.log(
                        'Outfit removed:',
                        outfitId
                    );

                }


                /* =============================================
                   ERROR
                ============================================== */

                else {

                    throw new Error(
                        data.message ||
                        'Unknown server response'
                    );

                }

            })


            .catch(function (error) {

                console.error(
                    'Favorite error:',
                    error
                );

            })


            .finally(function () {

                button.classList.remove(
                    'loading'
                );

            });

        });

    });


    /* =========================================================
       OUTFIT CARD CLICK
    ========================================================= */

    document
        .querySelectorAll('.outfit-card')
        .forEach(function (card) {

            card.addEventListener(
                'click',
                function (event) {

                    /*
                     * Do not navigate if heart button clicked.
                     */

                    if (
                        event.target.closest(
                            '.favorite-button'
                        )
                    ) {

                        return;
                    }


                    const outfitId =
                        card.getAttribute(
                            'data-outfit-id'
                        );


                    if (
                        outfitId &&
                        outfitId !== '0'
                    ) {

                        window.location.href =
                            'outfit_detail.php?id=' +
                            encodeURIComponent(
                                outfitId
                            );

                    }

                }
            );


            /* ===============================================
               KEYBOARD ACCESSIBILITY
            =============================================== */

            card.addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key === 'Enter' ||
                        event.key === ' '
                    ) {

                        event.preventDefault();

                        card.click();

                    }

                }
            );

        });


    /* =========================================================
       HORIZONTAL SCROLL ARROWS
    ========================================================= */

    document
        .querySelectorAll('.outfit-scroll-wrapper')
        .forEach(function (wrapper) {


            const scrollArea =
                wrapper.querySelector(
                    '.outfit-scroll'
                );


            const leftArrow =
                wrapper.querySelector(
                    '.scroll-arrow-left'
                );


            const rightArrow =
                wrapper.querySelector(
                    '.scroll-arrow-right'
                );


            if (
                !scrollArea ||
                !leftArrow ||
                !rightArrow
            ) {

                return;
            }


            /* =================================================
               UPDATE ARROW VISIBILITY
            ================================================= */

            function updateScrollArrows() {

                const maxScroll =
                    scrollArea.scrollWidth -
                    scrollArea.clientWidth;


                /* No scrolling required */

                if (maxScroll <= 5) {

                    leftArrow.classList.add(
                        'hidden'
                    );

                    rightArrow.classList.add(
                        'hidden'
                    );

                    return;
                }


                /* Hide LEFT arrow at beginning */

                if (
                    scrollArea.scrollLeft <= 5
                ) {

                    leftArrow.classList.add(
                        'hidden'
                    );

                }
                else {

                    leftArrow.classList.remove(
                        'hidden'
                    );

                }


                /* Hide RIGHT arrow at end */

                if (
                    scrollArea.scrollLeft >=
                    maxScroll - 5
                ) {

                    rightArrow.classList.add(
                        'hidden'
                    );

                }
                else {

                    rightArrow.classList.remove(
                        'hidden'
                    );

                }

            }


            /* =================================================
               SCROLL LEFT
            ================================================= */

            leftArrow.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();
                    event.stopPropagation();


                    scrollArea.scrollBy({

                        left: -500,

                        behavior: 'smooth'

                    });

                }
            );


            /* =================================================
               SCROLL RIGHT
            ================================================= */

            rightArrow.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();
                    event.stopPropagation();


                    scrollArea.scrollBy({

                        left: 500,

                        behavior: 'smooth'

                    });

                }
            );


            /* =================================================
               UPDATE AFTER SCROLL
            ================================================= */

            scrollArea.addEventListener(
                'scroll',
                updateScrollArrows
            );


            /* =================================================
               UPDATE AFTER RESIZE
            ================================================= */

            window.addEventListener(
                'resize',
                updateScrollArrows
            );


            /* =================================================
               INITIAL STATE
            ================================================= */

            updateScrollArrows();

        });


    /* =========================================================
       MOBILE NAVBAR
    ========================================================= */

    const menuToggle =
        document.getElementById('menuToggle');


    const navMenu =
        document.getElementById('navMenu');


    if (menuToggle && navMenu) {


        /* =====================================================
           OPEN / CLOSE MOBILE MENU
        ===================================================== */

        menuToggle.addEventListener(
            'click',
            function (event) {

                event.preventDefault();
                event.stopPropagation();


                navMenu.classList.toggle('active');


                /* Update accessibility */

                const isOpen =
                    navMenu.classList.contains('active');


                menuToggle.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );

            }
        );


        /* =====================================================
           MOBILE DROPDOWN TRIGGERS
           
           IMPORTANT:
           CSS expects:
           
           .show-mobile-dropdown
           
           So JS MUST use the same class.
        ===================================================== */

        const dropdownTriggers =
            document.querySelectorAll(
                '.dropdown-trigger, .user-dropdown .btn-profile'
            );


        dropdownTriggers.forEach(
            function (trigger) {

                trigger.addEventListener(
                    'click',
                    function (event) {

                        /*
                         * Profile and Explore are NOT links.
                         * On mobile we use click to open them.
                         */

                        if (
                            window.innerWidth <= 992
                        ) {

                            event.preventDefault();
                            event.stopPropagation();


                            const parentDropdown =
                                trigger.closest(
                                    '.dropdown'
                                );


                            if (!parentDropdown) {
                                return;
                            }


                            /*
                             * Close other dropdowns first
                             */

                            document
                                .querySelectorAll(
                                    '.navbar .dropdown.show-mobile-dropdown'
                                )
                                .forEach(
                                    function (dropdown) {

                                        if (
                                            dropdown !==
                                            parentDropdown
                                        ) {

                                            dropdown.classList.remove(
                                                'show-mobile-dropdown'
                                            );

                                        }

                                    }
                                );


                            /*
                             * Toggle current dropdown
                             */

                            parentDropdown.classList.toggle(
                                'show-mobile-dropdown'
                            );

                        }

                    }
                );

            }
        );


        /* =====================================================
           CLOSE MOBILE MENU WHEN CLICKING OUTSIDE
        ===================================================== */

        document.addEventListener(
            'click',
            function (event) {

                /*
                 * If click is completely outside navbar menu
                 */

                if (
                    !navMenu.contains(event.target) &&
                    !menuToggle.contains(event.target)
                ) {

                    navMenu.classList.remove(
                        'active'
                    );


                    menuToggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );


                    /*
                     * Close all mobile dropdowns
                     */

                    document
                        .querySelectorAll(
                            '.navbar .dropdown.show-mobile-dropdown'
                        )
                        .forEach(
                            function (dropdown) {

                                dropdown.classList.remove(
                                    'show-mobile-dropdown'
                                );

                            }
                        );

                }

            }
        );


        /* =====================================================
           CLOSE DROPDOWN WHEN CLICKING A LINK
        ===================================================== */

        navMenu
            .querySelectorAll(
                '.dropdown-menu a'
            )
            .forEach(
                function (link) {

                    link.addEventListener(
                        'click',
                        function () {

                            /*
                             * Close mobile dropdown
                             */

                            const parentDropdown =
                                link.closest(
                                    '.dropdown'
                                );


                            if (parentDropdown) {

                                parentDropdown.classList.remove(
                                    'show-mobile-dropdown'
                                );

                            }


                            /*
                             * Close whole mobile navbar
                             */

                            if (
                                window.innerWidth <= 992
                            ) {

                                navMenu.classList.remove(
                                    'active'
                                );


                                menuToggle.setAttribute(
                                    'aria-expanded',
                                    'false'
                                );

                            }

                        }
                    );

                }
            );


        /* =====================================================
           CLOSE MOBILE MENU AFTER NORMAL NAV LINK
        ===================================================== */

        navMenu
            .querySelectorAll(
                '.nav-links > li > a:not(.dropdown-menu a)'
            )
            .forEach(
                function (link) {

                    link.addEventListener(
                        'click',
                        function () {

                            if (
                                window.innerWidth <= 992
                            ) {

                                navMenu.classList.remove(
                                    'active'
                                );


                                menuToggle.setAttribute(
                                    'aria-expanded',
                                    'false'
                                );

                            }

                        }
                    );

                }
            );


        /* =====================================================
           HANDLE WINDOW RESIZE
        ===================================================== */

        window.addEventListener(
            'resize',
            function () {

                /*
                 * When returning to desktop,
                 * remove mobile-only states.
                 */

                if (
                    window.innerWidth > 992
                ) {

                    navMenu.classList.remove(
                        'active'
                    );


                    menuToggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );


                    document
                        .querySelectorAll(
                            '.navbar .dropdown.show-mobile-dropdown'
                        )
                        .forEach(
                            function (dropdown) {

                                dropdown.classList.remove(
                                    'show-mobile-dropdown'
                                );

                            }
                        );

                }

            }
        );

    }


});

</script>


<!-- ======================================================
     BOOTSTRAP JS
======================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
<?php include 'footer.php'; ?>
</body>

</html>