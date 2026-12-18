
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
| GET USER INFORMATION
|--------------------------------------------------------------------------
*/

$user_stmt = $conn->prepare("
    SELECT
        username,
        body_type
    FROM users
    WHERE user_id = ?
    LIMIT 1
");

if (!$user_stmt) {
    die("Database error.");
}

$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();

$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

$user_stmt->close();

$body_type = $user['body_type'] ?? null;


/*
|--------------------------------------------------------------------------
| GET OUTFIT ID
|--------------------------------------------------------------------------
*/

$outfit_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($outfit_id <= 0) {
    header("Location: recommendation.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| GET OUTFIT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        outfit_id,
        outfit_name,
        category,
        style,
        image,
        description,
        why_suitable,
        style_tip,
        occasion,
        season
    FROM outfits
    WHERE outfit_id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error.");
}

$stmt->bind_param("i", $outfit_id);
$stmt->execute();

$result = $stmt->get_result();
$outfit = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| OUTFIT NOT FOUND
|--------------------------------------------------------------------------
*/

if (!$outfit) {
    header("Location: recommendation.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| MAIN FAVORITE STATUS
|--------------------------------------------------------------------------
|
| favorites.body_type stores the body type that was active
| when the outfit was saved.
|
*/

$is_favorite = false;
$favorite_row = null;

$fav_stmt = $conn->prepare("
    SELECT
        favorite_id,
        body_type
    FROM favorites
    WHERE user_id = ?
      AND outfit_id = ?
    LIMIT 1
");

if ($fav_stmt) {

    $fav_stmt->bind_param(
        "ii",
        $user_id,
        $outfit_id
    );

    $fav_stmt->execute();

    $fav_result = $fav_stmt->get_result();
    $favorite_row = $fav_result->fetch_assoc();

    if ($favorite_row) {
        $is_favorite = true;
    }

    $fav_stmt->close();
}


/*
|--------------------------------------------------------------------------
| OLD BODY TYPE CHECK
|--------------------------------------------------------------------------
*/

$current_body_type = strtolower(
    trim($body_type ?? '')
);

$saved_body_type = '';

if (
    $is_favorite &&
    isset($favorite_row['body_type'])
) {
    $saved_body_type = strtolower(
        trim($favorite_row['body_type'])
    );
}


/*
|--------------------------------------------------------------------------
| IS THIS FAVORITE FROM AN OLD BODY TYPE?
|--------------------------------------------------------------------------
*/

$is_old_body_type_favorite = (
    $is_favorite &&
    $saved_body_type !== '' &&
    $current_body_type !== '' &&
    $saved_body_type !== $current_body_type
);


/*
|--------------------------------------------------------------------------
| PRETTY BODY TYPE NAMES
|--------------------------------------------------------------------------
*/

function formatBodyType($bodyType)
{
    $bodyType = trim($bodyType);

    if ($bodyType === '') {
        return '';
    }

    return ucwords($bodyType);
}


/*
|--------------------------------------------------------------------------
| OLD BODY TYPE DISPLAY VALUES
|--------------------------------------------------------------------------
*/

$saved_body_type_display =
    formatBodyType($saved_body_type);

$current_body_type_display =
    formatBodyType($current_body_type);


/*
|--------------------------------------------------------------------------
| RELATED SECTIONS
|--------------------------------------------------------------------------
|
| If this outfit was saved for an old body type, do not generate
| matching/similar recommendations for it.
|
| The outfit itself remains visible exactly as saved.
|
*/

$show_related_sections = !$is_old_body_type_favorite;


/*
|--------------------------------------------------------------------------
| MATCHING SECTION TITLE
|--------------------------------------------------------------------------
*/

$matching_title = '';
$matching_description = '';

if ($outfit['category'] === 'Top') {

    $matching_title = 'Matching Bottoms';

    $matching_description =
        'Complete your outfit with bottoms that complement this top.';

} elseif ($outfit['category'] === 'Bottom') {

    $matching_title = 'Matching Tops';

    $matching_description =
        'Pair this piece with tops that create a balanced and effortless look.';
}


/*
|--------------------------------------------------------------------------
| SPLIT TEXT INTO POINTS
|--------------------------------------------------------------------------
*/

function splitIntoPoints($text)
{
    $text = trim($text);

    if ($text === '') {
        return [];
    }

    $points = preg_split(
        '/(?<=[.!?])\s+/',
        $text,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    return array_map(
        'trim',
        $points
    );
}


/*
|--------------------------------------------------------------------------
| WHY SUITABLE
|--------------------------------------------------------------------------
*/

$why_suitable_points = splitIntoPoints(
    $outfit['why_suitable']
);


/*
|--------------------------------------------------------------------------
| STYLE TIP
|--------------------------------------------------------------------------
*/

$style_tip_points = splitIntoPoints(
    $outfit['style_tip']
);


/*
|--------------------------------------------------------------------------
| PROLOG DETAIL RECOMMENDATION ENGINE
|--------------------------------------------------------------------------
*/

function getPrologDetailRecommendations(
    $outfit_id,
    $body_type
) {

    $pythonPath = "python";

    $safeId = (int) $outfit_id;

    $safeBodyType = strtolower(
        trim($body_type ?? '')
    );


    /*
    |--------------------------------------------------------------------------
    | VALID BODY TYPES
    |--------------------------------------------------------------------------
    */

    $allowedBodyTypes = [
        'hourglass',
        'pear',
        'rectangle',
        'inverted triangle'
    ];

    if (
        !in_array(
            $safeBodyType,
            $allowedBodyTypes,
            true
        )
    ) {
        $safeBodyType = '';
    }


    /*
    |--------------------------------------------------------------------------
    | PROJECT PATH
    |--------------------------------------------------------------------------
    */

    $projectPath = __DIR__;

    $prologPath =
        $projectPath .
        DIRECTORY_SEPARATOR .
        "prolog";


    /*
    |--------------------------------------------------------------------------
    | SAFE PROLOG PATH
    |--------------------------------------------------------------------------
    */

    $safePrologPath =
        '"' .
        str_replace(
            '"',
            '\\"',
            $prologPath
        ) .
        '"';


    /*
    |--------------------------------------------------------------------------
    | DETAIL.PY
    |--------------------------------------------------------------------------
    */

    $detailScript =
        $projectPath .
        DIRECTORY_SEPARATOR .
        "detail.py";

    $safeDetailScript =
        '"' .
        str_replace(
            '"',
            '\\"',
            $detailScript
        ) .
        '"';


    /*
    |--------------------------------------------------------------------------
    | RUN PYTHON
    |--------------------------------------------------------------------------
    */

    $command =
        'cd /d ' .
        $safePrologPath .
        ' && ' .
        $pythonPath .
        ' ' .
        $safeDetailScript .
        ' ' .
        $safeId .
        ' ' .
        escapeshellarg($safeBodyType) .
        ' 2>&1';

    $output = shell_exec($command);


    /*
    |--------------------------------------------------------------------------
    | NO OUTPUT
    |--------------------------------------------------------------------------
    */

    if (
        $output === null ||
        trim($output) === ''
    ) {

        return [
            'matching' => [],
            'similar' => []
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | DECODE JSON
    |--------------------------------------------------------------------------
    */

    $data = json_decode(
        trim($output),
        true
    );

    if (!is_array($data)) {

        return [
            'matching' => [],
            'similar' => []
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RETURN IDS
    |--------------------------------------------------------------------------
    */

    return [

        'matching' =>
            isset($data['matching']) &&
            is_array($data['matching'])
                ? array_map(
                    'intval',
                    $data['matching']
                )
                : [],

        'similar' =>
            isset($data['similar']) &&
            is_array($data['similar'])
                ? array_map(
                    'intval',
                    $data['similar']
                )
                : []

    ];
}


/*
|--------------------------------------------------------------------------
| GET PROLOG RECOMMENDATIONS
|--------------------------------------------------------------------------
*/

$matching_ids = [];
$similar_ids = [];

if ($show_related_sections) {

    $prolog_recommendations =
        getPrologDetailRecommendations(
            $outfit_id,
            $body_type
        );

    $matching_ids =
        $prolog_recommendations['matching'];

    $similar_ids =
        $prolog_recommendations['similar'];
}


/*
|--------------------------------------------------------------------------
| GET OUTFITS BY IDS
|--------------------------------------------------------------------------
*/

function getOutfitsByIds(
    $conn,
    $ids
) {

    if (empty($ids)) {
        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | CLEAN IDS
    |--------------------------------------------------------------------------
    */

    $ids = array_values(
        array_unique(
            array_map(
                'intval',
                $ids
            )
        )
    );

    $ids = array_values(
        array_filter(
            $ids,
            function ($id) {
                return $id > 0;
            }
        )
    );

    if (empty($ids)) {
        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | PLACEHOLDERS
    |--------------------------------------------------------------------------
    */

    $placeholders = implode(
        ',',
        array_fill(
            0,
            count($ids),
            '?'
        )
    );

    $types = str_repeat(
        'i',
        count($ids)
    );


    /*
    |--------------------------------------------------------------------------
    | QUERY
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT
            outfit_id,
            outfit_name,
            category,
            style,
            image,
            description,
            why_suitable,
            style_tip,
            occasion,
            season
        FROM outfits
        WHERE outfit_id IN ($placeholders)
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return [];
    }

    $stmt->bind_param(
        $types,
        ...$ids
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $outfits = [];

    while ($row = $result->fetch_assoc()) {

        $outfits[
            (int) $row['outfit_id']
        ] = $row;
    }

    $stmt->close();


    /*
    |--------------------------------------------------------------------------
    | KEEP PROLOG ORDER
    |--------------------------------------------------------------------------
    */

    $ordered = [];

    foreach ($ids as $id) {

        if (isset($outfits[$id])) {
            $ordered[] = $outfits[$id];
        }
    }

    return $ordered;
}


/*
|--------------------------------------------------------------------------
| MATCHING OUTFITS
|--------------------------------------------------------------------------
*/

$matching_outfits = [];

if (
    $show_related_sections &&
    $outfit['category'] !== 'Dress' &&
    !empty($matching_ids)
) {

    $matching_outfits =
        getOutfitsByIds(
            $conn,
            $matching_ids
        );
}


/*
|--------------------------------------------------------------------------
| SIMILAR OUTFITS
|--------------------------------------------------------------------------
*/

$similar_outfits = [];

if ($show_related_sections) {

    $similar_outfits =
        getOutfitsByIds(
            $conn,
            $similar_ids
        );
}


/*
|--------------------------------------------------------------------------
| FAVORITED RELATED OUTFITS
|--------------------------------------------------------------------------
*/

$favorite_ids = [];


$related_ids = array_merge(
    array_map(
        'intval',
        $matching_ids
    ),
    array_map(
        'intval',
        $similar_ids
    )
);

$related_ids = array_values(
    array_unique(
        $related_ids
    )
);


/*
|--------------------------------------------------------------------------
| REMOVE CURRENT OUTFIT
|--------------------------------------------------------------------------
*/

$related_ids = array_values(
    array_filter(
        $related_ids,
        function ($id) use ($outfit_id) {

            return $id > 0 &&
                   $id !== $outfit_id;
        }
    )
);


/*
|--------------------------------------------------------------------------
| LOAD FAVORITED RELATED OUTFITS
|--------------------------------------------------------------------------
*/

if (!empty($related_ids)) {

    $placeholders = implode(
        ',',
        array_fill(
            0,
            count($related_ids),
            '?'
        )
    );

    $types = str_repeat(
        'i',
        count($related_ids)
    );

    $favorite_sql = "
        SELECT
            outfit_id
        FROM favorites
        WHERE user_id = ?
          AND outfit_id IN ($placeholders)
    ";

    $favorite_stmt =
        $conn->prepare(
            $favorite_sql
        );

    if ($favorite_stmt) {

        $params = array_merge(
            [$user_id],
            $related_ids
        );

        $bind_types =
            'i' . $types;

        $favorite_stmt->bind_param(
            $bind_types,
            ...$params
        );

        $favorite_stmt->execute();

        $favorite_result =
            $favorite_stmt->get_result();

        while (
            $favorite_row =
            $favorite_result->fetch_assoc()
        ) {

            $favorite_ids[] =
                (int) $favorite_row['outfit_id'];
        }

        $favorite_stmt->close();
    }
}


/*
|--------------------------------------------------------------------------
| CATEGORY
|--------------------------------------------------------------------------
*/

$category_text =
    $outfit['category'];


/*
|--------------------------------------------------------------------------
| IMAGE
|--------------------------------------------------------------------------
*/

$image_path =
    'images/' .
    $outfit['image'];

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
        <?= htmlspecialchars($outfit['outfit_name']) ?> Siloura
    </title>


    <!-- =========================================================
         BOOTSTRAP
    ========================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =========================================================
         BOOTSTRAP ICONS
    ========================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <!-- =========================================================
         GOOGLE FONTS
    ========================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- =========================================================
         GLOBAL NAVBAR
    ========================================================== -->

    <link
        rel="stylesheet"
        href="nav.css"
    >
    <link
        rel = "stylesheet"
        href="style.css"
    >
<style>

/* =========================================================
   OUTFIT DETAIL PAGE ONLY
========================================================= */

.detail-page {

    max-width: 1160px;

    margin: 0 auto;

    padding: 45px 24px 75px;
}


/* =========================================================
   BREADCRUMB NAVIGATION
========================================================= */

.detail-breadcrumb {

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 8px;

    margin-bottom: 25px;

    font-size: 13px;

    line-height: 1.5;
}


/* =========================================================
   BREADCRUMB LINKS
========================================================= */

.breadcrumb-link {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    color: #8f8588;

    text-decoration: none;

    font-weight: 600;

    transition:
        color .2s ease;
}


.breadcrumb-link:hover {

    color: #d95b7d;
}


/* =========================================================
   BREADCRUMB HOME ICON
========================================================= */

.breadcrumb-link i {

    font-size: 13px;
}


/* =========================================================
   BREADCRUMB SEPARATOR
========================================================= */

.breadcrumb-separator {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    color: #c9bdc1;

    font-size: 10px;
}


/* =========================================================
   CURRENT BREADCRUMB
========================================================= */

.breadcrumb-current {

    color: #cb427d;

    font-weight: 800;

    max-width: 350px;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;
}


/* =========================================================
   MAIN CARD
========================================================= */

.detail-card {

    background: #ffffff;

    border: 1px solid #eee1e5;

    border-radius: 28px;

    overflow: hidden;

    display: grid;

    grid-template-columns:
        minmax(400px, .9fr)
        minmax(400px, 1.1fr);

    box-shadow:
        0 20px 50px
        rgba(80,35,50,.07);
}


/* =========================================================
   IMAGE
========================================================= */

.detail-image {

    min-height: 620px;

    background: #f7eff1;

    position: relative;

    overflow: hidden;
}

.detail-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;
}


/* =========================================================
   CONTENT
========================================================= */

.detail-content {

    padding: 50px;

    display: flex;

    flex-direction: column;

    justify-content: center;
}


/* =========================================================
   CATEGORY
========================================================= */

.detail-category {

    color: #d95b7d;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 1.5px;

    text-transform: uppercase;

    margin-bottom: 10px;
}


/* =========================================================
   TITLE
========================================================= */

.detail-title {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: clamp(
        2.35rem,
        4vw,
        3.4rem
    );

    line-height: 1.12;

    font-weight: 500;

    margin: 0 0 12px;
}


/* =========================================================
   STYLE
========================================================= */

.detail-style {

    display: inline-flex;

    align-self: flex-start;

    background: #f9e8ed;

    color: #d95b7d;

    border-radius: 30px;

    padding: 7px 13px;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .8px;

    text-transform: uppercase;

    margin-bottom: 28px;
}


/* =========================================================
   OLD BODY TYPE NOTICE
========================================================= */

.old-body-type-notice {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    background:
        linear-gradient(
            135deg,
            #fff4f7 0%,
            #fffafb 100%
        );

    border: 1px solid #f1d9e1;

    border-radius: 16px;

    padding: 14px 15px;

    margin-bottom: 25px;
}

.old-body-type-icon {

    width: 34px;

    height: 34px;

    flex-shrink: 0;

    border-radius: 50%;

    background: #f9e8ed;

    color: #d95b7d;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 14px;
}

.old-body-type-content {

    flex: 1;
}

.old-body-type-title {

    color: #d95b7d;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .7px;

    text-transform: uppercase;

    margin-bottom: 3px;
}

.old-body-type-text {

    color: #665c60;

    font-size: 12px;

    line-height: 1.6;

    margin: 0;
}

.old-body-type-text strong {

    color: #292225;

    font-weight: 700;
}


/* =========================================================
   INFORMATION
========================================================= */

.info-block {

    margin-bottom: 28px;
}

.info-eyebrow {

    color: #d95b7d;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 1.5px;

    margin-bottom: 5px;
}

.info-heading {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 1.55rem;

    font-weight: 500;

    margin: 0 0 9px;
}

.info-block p {

    color: #8f8588;

    font-size: 14px;

    line-height: 1.85;

    margin: 0;
}


/* =========================================================
   WHY SUITABLE
========================================================= */

.suitable-box {

    position: relative;

    background:
        linear-gradient(
            135deg,
            #fff3f6 0%,
            #fffafb 100%
        );

    border: 1px solid #f2dce3;

    border-radius: 18px;

    padding: 20px 21px;

    margin-bottom: 28px;

    overflow: hidden;
}

.suitable-box::before {

    content: "â™¡";

    position: absolute;

    right: 15px;

    top: 2px;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 65px;

    color:
        rgba(
            217,
            91,
            125,
            .08
        );
}

.suitable-heading {

    position: relative;

    z-index: 1;

    display: flex;

    align-items: center;

    gap: 8px;

    color: #d95b7d;

    font-size: 12px;

    font-weight: 700;

    letter-spacing: 1px;

    text-transform: uppercase;

    margin-bottom: 13px;
}


/* =========================================================
   POINT LIST
========================================================= */

.point-list {

    position: relative;

    z-index: 1;

    display: flex;

    flex-direction: column;

    gap: 10px;
}

.point-item {

    display: flex;

    align-items: flex-start;

    gap: 10px;

    color: #665c60;

    font-size: 14px;

    line-height: 1.75;
}

.point-icon {

    flex-shrink: 0;

    width: 22px;

    height: 22px;

    margin-top: 2px;

    border-radius: 50%;

    background: #f9e8ed;

    color: #d95b7d;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 11px;

    font-weight: 700;
}

.point-text {

    flex: 1;
}


/* =========================================================
   META
========================================================= */

.detail-meta {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    border-top: 1px solid #eee1e5;

    border-bottom: 1px solid #eee1e5;

    margin-bottom: 28px;
}

.meta-item {

    padding: 17px 12px;

    text-align: center;
}

.meta-item + .meta-item {

    border-left: 1px solid #eee1e5;
}

.meta-label {

    display: block;

    color: #8f8588;

    text-transform: uppercase;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 1.3px;

    margin-bottom: 5px;
}

.meta-value {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 15px;

    color: #292225;
}


/* =========================================================
   STYLE TIP
========================================================= */

.tip-box {

    display: flex;

    gap: 13px;

    align-items: flex-start;

    padding-top: 20px;

    border-top: 1px solid #eee1e5;

    margin-bottom: 0;
}

.tip-icon {

    flex-shrink: 0;

    width: 36px;

    height: 36px;

    border-radius: 50%;

    background: #f9e8ed;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 15px;

    color: #d95b7d;
}

.tip-content {

    flex: 1;
}

.tip-label {

    color: #d95b7d;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 1.4px;

    margin-bottom: 3px;
}

.tip-box strong {

    display: block;

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 16px;

    font-weight: 500;

    margin-bottom: 3px;
}

.tip-points {

    margin-top: 12px;
}

.tip-points .point-item {

    font-size: 13px;

    line-height: 1.7;
}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.detail-actions {

    display: grid;

    grid-template-columns: 1fr;

    gap: 10px;

    margin-top: 28px;
}


/* =========================================================
   FAVORITE BUTTON
========================================================= */

.detail-favorite {

    width: min(72%, 340px);

    justify-self: center;

    min-height: 48px;

    border: 2px solid #c4476d;

    border-radius: 50px;

    background: #ffffff;

    color: #c4476d;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    font-size: 14px;

    font-weight: 700;

    box-shadow:
        0 7px 20px
        rgba(217,91,125,.20);

    cursor: pointer;

    transition:
        transform .2s ease,
        background .2s ease,
        opacity .2s ease;
}

.detail-favorite:hover {

    transform: translateY(-2px);

    background: #fff1f5;
}

.detail-favorite.saved {

    background: #bd4567;

    border-color: #bd4567;

    color: #ffffff;

    box-shadow:
        0 7px 20px
        rgba(189,69,103,.30);
}

.detail-favorite.loading {

    opacity: .6;

    pointer-events: none;
}


/* =========================================================
   RELATED SECTIONS
========================================================= */

.related-section {

    margin-top: 58px;
}

.related-header {

    margin-bottom: 18px;
}

.related-eyebrow {

    color: #d95b7d;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 1.4px;

    text-transform: uppercase;

    margin-bottom: 4px;
}

.related-header h2 {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 2rem;

    font-weight: 500;

    margin: 0;
}

.related-header p {

    color: #8f8588;

    font-size: 13px;

    margin: 4px 0 0;
}


/* =========================================================
   SLIDER
========================================================= */

.related-slider {

    position: relative;

    width: 100%;
}

.related-scroll {

    display: flex;

    gap: 16px;

    overflow-x: auto;

    overflow-y: hidden;

    padding:
        4px 4px 18px;

    scroll-behavior: smooth;

    scrollbar-width: thin;

    scrollbar-color:
        #dfb9c4
        transparent;

    scroll-snap-type:
        x proximity;
}

.related-scroll::-webkit-scrollbar {

    height: 5px;
}

.related-scroll::-webkit-scrollbar-track {

    background: transparent;
}

.related-scroll::-webkit-scrollbar-thumb {

    background: #dfb9c4;

    border-radius: 20px;
}


/* =========================================================
   SCROLL ARROWS
========================================================= */

.related-arrow {

    position: absolute;

    top: 45%;

    transform: translateY(-50%);

    width: 40px;

    height: 40px;

    border-radius: 50%;

    border: 1px solid #eee1e5;

    background:
        rgba(
            255,
            255,
            255,
            .96
        );

    color: #d95b7d;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 18px;

    box-shadow:
        0 7px 20px
        rgba(60,32,40,.14);

    z-index: 30;

    cursor: pointer;

    transition:
        opacity .25s ease,
        visibility .25s ease,
        transform .2s ease,
        background .2s ease,
        color .2s ease;
}

.related-arrow:hover {

    background: #d95b7d;

    color: white;

    transform:
        translateY(-50%)
        scale(1.06);
}

.related-arrow.left {

    left: 8px;
}

.related-arrow.right {

    right: 8px;
}


/*
   Arrow completely disappears when not needed.
*/

.related-arrow.hidden {

    opacity: 0;

    visibility: hidden;

    pointer-events: none;
}


/* =========================================================
   RELATED CARD
========================================================= */

.related-card {

    position: relative;

    flex:
        0 0 205px;

    background: white;

    border: 1px solid #eee1e5;

    border-radius: 17px;

    overflow: hidden;

    text-decoration: none;

    color: #292225;

    scroll-snap-align: start;

    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.related-card:hover {

    color: #292225;

    transform:
        translateY(-5px);

    box-shadow:
        0 12px 28px
        rgba(
            80,
            35,
            50,
            .10
        );
}


/* =========================================================
   RELATED IMAGE
========================================================= */

.related-image {

    height: 245px;

    background: #f7eff1;

    overflow: hidden;

    position: relative;
}

.related-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;

    transition:
        transform .4s ease;
}

.related-card:hover
.related-image img {

    transform:
        scale(1.04);
}


/* =========================================================
   RELATED CONTENT
========================================================= */

.related-content {

    padding:
        13px 14px 15px;
}

.related-style {

    color: #d95b7d;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: .8px;

    text-transform: uppercase;

    margin-bottom: 5px;
}

.related-name-row {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 8px;

    margin-bottom: 4px;
}

.related-name {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 1.05rem;

    line-height: 1.3;

    margin: 0;

    flex: 1;
}


/* =========================================================
   RELATED FAVORITE
========================================================= */

.related-favorite {

    flex-shrink: 0;

    width: 34px;

    height: 34px;

    border: 1px solid #eee1e5;

    border-radius: 50%;

    background: white;

    color: #292225;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 15px;

    cursor: pointer;

    z-index: 20;

    transition:
        transform .2s ease,
        color .2s ease,
        border-color .2s ease,
        background .2s ease;
}

.related-favorite:hover {

    transform:
        scale(1.08);

    color: #d95b7d;

    border-color: #d95b7d;
}

.related-favorite.saved {

    color: #d95b7d;

    background: #fff4f7;

    border-color: #f3cbd5;
}

.related-favorite.loading {

    opacity: .6;

    pointer-events: none;
}

.related-category {

    color: #8f8588;

    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: .8px;

    font-weight: 700;
}


/* =========================================================
   NO RELATED
========================================================= */

.no-related {

    color: #8f8588;

    background: white;

    border: 1px solid #eee1e5;

    border-radius: 16px;

    padding: 25px;

    text-align: center;

    font-size: 14px;
}


/* =========================================================
   FAVORITE TOAST
========================================================= */

.favorite-toast {

    position: fixed;

    right: 25px;

    bottom: 25px;

    background: #30252a;

    color: white;

    padding:
        14px 18px;

    border-radius: 14px;

    box-shadow:
        0 10px 30px
        rgba(0,0,0,.18);

    display: flex;

    align-items: center;

    gap: 12px;

    z-index: 9999;

    opacity: 0;

    transform:
        translateY(20px);

    pointer-events: none;

    transition:
        opacity .25s ease,
        transform .25s ease;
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

    background: #fff1f4;

    color: #e8537a;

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
        rgba(
            255,
            255,
            255,
            .65
        );
}

.favorite-toast-link {

    color: white;

    background: #e8537a;

    text-decoration: none;

    padding:
        7px 11px;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 600;

    white-space: nowrap;

    transition:
        .2s ease;
}

.favorite-toast-link:hover {

    background: #d44268;

    color: white;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .detail-card {

        grid-template-columns: 1fr;
    }

    .detail-image {

        min-height: 520px;

        max-height: 600px;
    }

    .detail-content {

        padding:
            38px 32px;
    }
}


@media (max-width: 700px) {

    .detail-page {

        padding:
            30px 18px 55px;
    }


    /* =====================================================
       BREADCRUMB
    ====================================================== */

    .detail-breadcrumb {

        font-size: 12px;

        gap: 6px;

        margin-bottom: 20px;
    }

    .breadcrumb-current {

        max-width: 180px;
    }


    .detail-card {

        border-radius: 23px;
    }

    .detail-image {

        min-height: 480px;

        max-height: 600px;
    }

    .detail-content {

        padding:
            35px 24px;
    }

    .detail-title {

        font-size: 2.2rem;
    }

    .related-scroll {

        gap: 12px;

        margin-right: -18px;

        padding-right: 45px;

        scroll-snap-type:
            x mandatory;
    }

    .related-card {

        flex-basis: 190px;
    }

    .related-image {

        height: 215px;
    }

    .related-arrow {

        width: 35px;

        height: 35px;

        font-size: 16px;
    }

    .related-arrow.left {

        left: 5px;
    }

    .related-arrow.right {

        right: 8px;
    }

    .detail-actions {

        grid-template-columns: 1fr;
    }

    .detail-favorite {

        width: 100%;
    }

    .favorite-toast {

        left: 15px;

        right: 15px;

        bottom: 15px;

        justify-content:
            space-between;
    }
}


@media (max-width: 400px) {

    .detail-page {

        padding:
            25px 14px 45px;
    }


    /* =====================================================
       SMALL MOBILE BREADCRUMB
    ====================================================== */

    .detail-breadcrumb {

        font-size: 11px;

        gap: 5px;
    }

    .breadcrumb-current {

        max-width: 130px;
    }


    .detail-content {

        padding:
            30px 20px;
    }

    .detail-image {

        min-height: 420px;
    }

    .related-card {

        flex-basis: 175px;
    }

    .related-image {

        height: 200px;
    }

    .related-name {

        font-size: 1rem;
    }

    .related-favorite {

        width: 30px;

        height: 30px;

        font-size: .8rem;
    }

    .favorite-toast {

        padding:
            12px 13px;

        gap: 9px;
    }

    .favorite-toast-text {

        display: none;
    }
}

</style>

</head>


<body>


<?php include 'nav.php'; ?>


<main class="detail-page">


    <!-- =====================================================
         BREADCRUMB NAVIGATION
    ====================================================== -->

    <nav
        class="detail-breadcrumb"
        aria-label="Breadcrumb"
    >

        <!-- HOME -->

        <a
            href="index.php"
            class="breadcrumb-link"
        >

            <i class="bi bi-house"></i>

            <span>
                Home
            </span>

        </a>


        <!-- SEPARATOR -->

        <span
            class="breadcrumb-separator"
            aria-hidden="true"
        >

            <i class="bi bi-chevron-right"></i>

        </span>


        <!-- RECOMMENDATION -->

        <a
            href="recommendation.php"
            class="breadcrumb-link"
        >

            <span>
                Recommendation
            </span>

        </a>


        <!-- SEPARATOR -->

        <span
            class="breadcrumb-separator"
            aria-hidden="true"
        >

            <i class="bi bi-chevron-right"></i>

        </span>


        <!-- CURRENT OUTFIT -->

        <span
            class="breadcrumb-current"
            aria-current="page"
            title="<?= htmlspecialchars($outfit['outfit_name']) ?>"
        >

            <?= htmlspecialchars($outfit['outfit_name']) ?>

        </span>

    </nav>


    <!-- =====================================================
         MAIN OUTFIT
    ====================================================== -->

    <article class="detail-card">


        <!-- =================================================
             IMAGE
        ================================================== -->

        <div class="detail-image">

            <img
                src="<?= htmlspecialchars($image_path) ?>"
                alt="<?= htmlspecialchars($outfit['outfit_name']) ?>"
            >

        </div>


        <!-- =================================================
             CONTENT
        ================================================== -->

        <div class="detail-content">


            <!-- =================================================
                 CATEGORY
            ================================================== -->

            <div class="detail-category">

                <?= htmlspecialchars($category_text) ?>

            </div>


            <!-- =================================================
                 OUTFIT NAME
            ================================================== -->

            <h1 class="detail-title">

                <?= htmlspecialchars($outfit['outfit_name']) ?>

            </h1>


            <!-- =================================================
                 STYLE
            ================================================== -->

            <span class="detail-style">

                <?= htmlspecialchars($outfit['style']) ?>

            </span>


            <!-- =================================================
                 OLD BODY TYPE NOTICE
            ================================================== -->

            <?php if ($is_old_body_type_favorite): ?>

                <div class="old-body-type-notice">

                    <div class="old-body-type-icon">

                        <i class="bi bi-heart-fill"></i>

                    </div>


                    <div class="old-body-type-content">

                        <div class="old-body-type-title">

                            Originally saved for
                            <?= htmlspecialchars(
                                $saved_body_type_display
                            ) ?>

                        </div>


                        <p class="old-body-type-text">

                            You saved this outfit when your body
                            type was

                            <strong>
                                <?= htmlspecialchars(
                                    $saved_body_type_display
                                ) ?>
                            </strong>.

                            Your current body type is

                            <strong>
                                <?= htmlspecialchars(
                                    $current_body_type_display
                                ) ?>
                            </strong>.

                        </p>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 DESCRIPTION
            ================================================== -->

            <div class="info-block">

                <div class="info-eyebrow">

                    THE OUTFIT

                </div>


                <h2 class="info-heading">

                    A little something special 

                </h2>


                <p>

                    <?= htmlspecialchars(
                        $outfit['description']
                    ) ?>

                </p>

            </div>


            <!-- =================================================
                 WHY IT SUITS YOU
            ================================================== -->

            <?php if (!empty($why_suitable_points)): ?>

                <div class="suitable-box">

                    <div class="suitable-heading">

                        <span>
                           
                        </span>

                        <span>
                            Why it suits you
                        </span>

                    </div>


                    <div class="point-list">

                        <?php foreach (
                            $why_suitable_points
                            as $point
                        ): ?>

                            <div class="point-item">

                                <span class="point-icon">

                                    <i class="bi bi-check-lg"></i>

                                </span>


                                <span class="point-text">

                                    <?= htmlspecialchars(
                                        $point
                                    ) ?>

                                </span>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 OCCASION / SEASON / STYLE
            ================================================== -->

            <div class="detail-meta">


                <div class="meta-item">

                    <span class="meta-label">
                        Occasion
                    </span>

                    <span class="meta-value">

                        <?= htmlspecialchars(
                            $outfit['occasion']
                        ) ?>

                    </span>

                </div>


                <div class="meta-item">

                    <span class="meta-label">
                        Season
                    </span>

                    <span class="meta-value">

                        <?= htmlspecialchars(
                            $outfit['season']
                        ) ?>

                    </span>

                </div>


                <div class="meta-item">

                    <span class="meta-label">
                        Style
                    </span>

                    <span class="meta-value">

                        <?= htmlspecialchars(
                            $outfit['style']
                        ) ?>

                    </span>

                </div>


            </div>


            <!-- =================================================
                 STYLE TIP
            ================================================== -->

            <?php if (!empty($style_tip_points)): ?>

                <div class="tip-box">


                    <div class="tip-icon">

                        <i class="bi bi-stars"></i>

                    </div>


                    <div class="tip-content">


                        <div class="tip-label">

                            STYLE TIP

                        </div>


                        <strong>

                            Make it your own 

                        </strong>


                        <div class="point-list tip-points">

                            <?php foreach (
                                $style_tip_points
                                as $point
                            ): ?>

                                <div class="point-item">

                                    <span class="point-icon">

                                        <i class="bi bi-check-lg"></i>

                                    </span>


                                    <span class="point-text">

                                        <?= htmlspecialchars(
                                            $point
                                        ) ?>

                                    </span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 ACTIONS
            ================================================== -->

            <div class="detail-actions">


                <!-- SAVE FAVORITE -->

                <button
                    type="button"
                    class="detail-favorite favorite-button <?= $is_favorite ? 'saved' : '' ?>"
                    data-outfit-id="<?= (int) $outfit['outfit_id'] ?>"
                    title="<?= $is_favorite
                        ? 'Remove from favorites'
                        : 'Save to favorites' ?>"
                    aria-label="<?= $is_favorite
                        ? 'Remove from favorites'
                        : 'Save to favorites' ?>"
                >

                    <i class="bi <?= $is_favorite
                        ? 'bi-heart-fill'
                        : 'bi-heart' ?>"></i>


                    <span class="favorite-button-text">

                        <?= $is_favorite
                            ? 'Saved to Favorite'
                            : 'Save to Favorite' ?>

                    </span>

                </button>


            </div>


        </div>

    </article>


    <!-- =====================================================
         MATCHING PIECES
    ====================================================== -->

    <?php if (
        $show_related_sections &&
        $outfit['category'] !== 'Dress'
    ): ?>


        <?php if (!empty($matching_outfits)): ?>

            <section class="related-section">


                <div class="related-header">

                    <div>

                        <div class="related-eyebrow">

                           COMPLETE YOUR STYLE

                        </div>


                        <h2>

                            <?= htmlspecialchars(
                                $matching_title
                            ) ?>

                        </h2>


                        <p>

                            <?= htmlspecialchars(
                                $matching_description
                            ) ?>

                        </p>

                    </div>

                </div>


                <div
                    class="related-slider"
                    data-slider="matching"
                >


                    <button
                        type="button"
                        class="related-arrow left hidden"
                        data-scroll-target="matchingScroll"
                        aria-label="Scroll left"
                    >

                        <i class="bi bi-chevron-left"></i>

                    </button>


                    <div
                        class="related-scroll"
                        id="matchingScroll"
                    >

                        <?php foreach (
                            $matching_outfits
                            as $match
                        ): ?>

                            <?php

                            $match_id =
                                (int) $match['outfit_id'];

                            $match_is_favorite =
                                in_array(
                                    $match_id,
                                    $favorite_ids,
                                    true
                                );

                            ?>


                            <a
                                href="outfit_detail.php?id=<?= $match_id ?>"
                                class="related-card"
                            >


                                <div class="related-image">

                                    <img
                                        src="images/<?= htmlspecialchars(
                                            $match['image']
                                        ) ?>"
                                        alt="<?= htmlspecialchars(
                                            $match['outfit_name']
                                        ) ?>"
                                        loading="lazy"
                                    >

                                </div>


                                <div class="related-content">


                                    <div class="related-style">

                                        <?= htmlspecialchars(
                                            $match['style']
                                        ) ?>

                                    </div>


                                    <div class="related-name-row">

                                        <h3 class="related-name">

                                            <?= htmlspecialchars(
                                                $match['outfit_name']
                                            ) ?>

                                        </h3>


                                        <button
                                            type="button"
                                            class="related-favorite favorite-button <?= $match_is_favorite ? 'saved' : '' ?>"
                                            data-outfit-id="<?= $match_id ?>"
                                            title="<?= $match_is_favorite
                                                ? 'Remove from favorites'
                                                : 'Save to favorites' ?>"
                                            aria-label="<?= $match_is_favorite
                                                ? 'Remove from favorites'
                                                : 'Save to favorites' ?>"
                                        >

                                            <i class="bi <?= $match_is_favorite
                                                ? 'bi-heart-fill'
                                                : 'bi-heart' ?>"></i>

                                        </button>

                                    </div>


                                    <div class="related-category">

                                        <?= htmlspecialchars(
                                            $match['category']
                                        ) ?>

                                    </div>


                                </div>

                            </a>

                        <?php endforeach; ?>


                    </div>


                    <button
                        type="button"
                        class="related-arrow right hidden"
                        data-scroll-target="matchingScroll"
                        aria-label="Scroll right"
                    >

                        <i class="bi bi-chevron-right"></i>

                    </button>


                </div>

            </section>

        <?php endif; ?>


    <?php endif; ?>


    <!-- =====================================================
         SIMILAR OUTFITS
    ====================================================== -->

    <?php if ($show_related_sections): ?>


        <section class="related-section">


            <div class="related-header">

                <div>

                    <div class="related-eyebrow">

                      YOU MAY ALSO LOVE

                    </div>


                    <h2>

                        More pieces to love 

                    </h2>


                    <p>

                        Explore similar styles that share
                        the same aesthetic.

                    </p>

                </div>

            </div>


            <?php if (!empty($similar_outfits)): ?>


                <div
                    class="related-slider"
                    data-slider="similar"
                >


                    <button
                        type="button"
                        class="related-arrow left hidden"
                        data-scroll-target="similarScroll"
                        aria-label="Scroll left"
                    >

                        <i class="bi bi-chevron-left"></i>

                    </button>


                    <div
                        class="related-scroll"
                        id="similarScroll"
                    >

                        <?php foreach (
                            $similar_outfits
                            as $similar
                        ): ?>

                            <?php

                            $similar_id =
                                (int) $similar['outfit_id'];

                            $similar_is_favorite =
                                in_array(
                                    $similar_id,
                                    $favorite_ids,
                                    true
                                );

                            ?>


                            <a
                                href="outfit_detail.php?id=<?= $similar_id ?>"
                                class="related-card"
                            >


                                <div class="related-image">

                                    <img
                                        src="images/<?= htmlspecialchars(
                                            $similar['image']
                                        ) ?>"
                                        alt="<?= htmlspecialchars(
                                            $similar['outfit_name']
                                        ) ?>"
                                        loading="lazy"
                                    >

                                </div>


                                <div class="related-content">


                                    <div class="related-style">

                                        <?= htmlspecialchars(
                                            $similar['style']
                                        ) ?>

                                    </div>


                                    <div class="related-name-row">

                                        <h3 class="related-name">

                                            <?= htmlspecialchars(
                                                $similar['outfit_name']
                                            ) ?>

                                        </h3>


                                        <button
                                            type="button"
                                            class="related-favorite favorite-button <?= $similar_is_favorite ? 'saved' : '' ?>"
                                            data-outfit-id="<?= $similar_id ?>"
                                            title="<?= $similar_is_favorite
                                                ? 'Remove from favorites'
                                                : 'Save to favorites' ?>"
                                            aria-label="<?= $similar_is_favorite
                                                ? 'Remove from favorites'
                                                : 'Save to favorites' ?>"
                                        >

                                            <i class="bi <?= $similar_is_favorite
                                                ? 'bi-heart-fill'
                                                : 'bi-heart' ?>"></i>

                                        </button>

                                    </div>


                                    <div class="related-category">

                                        <?= htmlspecialchars(
                                            $similar['category']
                                        ) ?>

                                    </div>


                                </div>

                            </a>

                        <?php endforeach; ?>


                    </div>


                    <button
                        type="button"
                        class="related-arrow right hidden"
                        data-scroll-target="similarScroll"
                        aria-label="Scroll right"
                    >

                        <i class="bi bi-chevron-right"></i>

                    </button>


                </div>


            <?php else: ?>


                <div class="no-related">

                    <i class="bi bi-stars me-1"></i>

                    No similar pieces are available yet.

                </div>


            <?php endif; ?>


        </section>


    <?php endif; ?>


</main>


<!-- =========================================================
     FAVORITE TOAST
========================================================= -->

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


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {


        /* =====================================================
           FAVORITE TOAST
        ===================================================== */

        let favoriteToastTimer = null;


        function showFavoriteToast()
        {

            const toast =
                document.getElementById(
                    'favoriteToast'
                );


            if (!toast) {
                return;
            }


            if (favoriteToastTimer) {

                clearTimeout(
                    favoriteToastTimer
                );

            }


            toast.classList.add(
                'show'
            );


            favoriteToastTimer =
                setTimeout(
                    function () {

                        toast.classList.remove(
                            'show'
                        );

                    },
                    4000
                );
        }


        /* =====================================================
           UPDATE ALL BUTTONS WITH SAME OUTFIT ID
        ===================================================== */

        function updateFavoriteButtons(
            outfitId,
            saved
        )
        {

            const buttons =
                document.querySelectorAll(
                    '.favorite-button'
                );


            buttons.forEach(
                function (button)
                {

                    if (
                        button.dataset.outfitId !==
                        String(outfitId)
                    ) {

                        return;

                    }


                    const icon =
                        button.querySelector(
                            'i'
                        );


                    const text =
                        button.querySelector(
                            '.favorite-button-text'
                        );


                    if (saved) {

                        button.classList.add(
                            'saved'
                        );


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


                        if (text) {

                            text.textContent =
                                'Saved to Favorite';

                        }

                    }

                    else {

                        button.classList.remove(
                            'saved'
                        );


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


                        if (text) {

                            text.textContent =
                                'Save to Favorite';

                        }

                    }

                }
            );

        }


        /* =====================================================
           FAVORITE BUTTONS
        ===================================================== */

        const favoriteButtons =
            document.querySelectorAll(
                '.favorite-button'
            );


        favoriteButtons.forEach(
            function (button)
            {

                button.addEventListener(
                    'click',
                    function (event)
                    {

                        event.preventDefault();

                        event.stopPropagation();


                        const outfitId =
                            button.getAttribute(
                                'data-outfit-id'
                            );


                        if (
                            !outfitId ||
                            outfitId === '0'
                        ) {

                            console.error(
                                'Invalid outfit ID:',
                                outfitId
                            );

                            return;

                        }


                        if (
                            button.classList.contains(
                                'loading'
                            )
                        ) {

                            return;

                        }


                        button.classList.add(
                            'loading'
                        );


                        const formData =
                            new FormData();


                        formData.append(
                            'outfit_id',
                            outfitId
                        );


                        fetch(
                            'save_favorite.php',
                            {

                                method: 'POST',

                                body: formData,

                                credentials:
                                    'same-origin',

                                headers: {

                                    'Accept':
                                        'application/json'

                                }

                            }
                        )

                        .then(
                            function (response)
                            {

                                return response
                                    .text()
                                    .then(
                                        function (text)
                                        {

                                            if (
                                                !response.ok
                                            ) {

                                                throw new Error(
                                                    'Unable to update favorite.'
                                                );

                                            }


                                            let data;


                                            try {

                                                data =
                                                    JSON.parse(
                                                        text
                                                    );

                                            }

                                            catch (error) {

                                                console.error(
                                                    'Invalid JSON:',
                                                    text
                                                );

                                                throw new Error(
                                                    'Invalid response from favorite system.'
                                                );

                                            }


                                            return data;

                                        }
                                    );

                            }
                        )

                        .then(
                            function (data)
                            {

                                if (
                                    data.status ===
                                    'saved'
                                ) {

                                    updateFavoriteButtons(
                                        outfitId,
                                        true
                                    );


                                    showFavoriteToast();

                                }

                                else if (
                                    data.status ===
                                    'removed'
                                ) {

                                    updateFavoriteButtons(
                                        outfitId,
                                        false
                                    );

                                }

                                else {

                                    throw new Error(
                                        data.message ||
                                        'Unable to update favorite.'
                                    );

                                }

                            }
                        )

                        .catch(
                            function (error)
                            {

                                console.error(
                                    'Favorite error:',
                                    error
                                );


                                alert(
                                    error.message ||
                                    'Unable to update favorites.'
                                );

                            }
                        )

                        .finally(
                            function ()
                            {

                                button.classList.remove(
                                    'loading'
                                );

                            }
                        );

                    }
                );

            }
        );


        /* =====================================================
           RELATED HORIZONTAL SCROLL
        ===================================================== */

        const sliders =
            document.querySelectorAll(
                '.related-slider'
            );


        sliders.forEach(
            function (slider)
            {

                const scrollArea =
                    slider.querySelector(
                        '.related-scroll'
                    );


                const leftArrow =
                    slider.querySelector(
                        '.related-arrow.left'
                    );


                const rightArrow =
                    slider.querySelector(
                        '.related-arrow.right'
                    );


                if (
                    !scrollArea ||
                    !leftArrow ||
                    !rightArrow
                ) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | UPDATE ARROWS
                |--------------------------------------------------------------------------
                */

                function updateScrollArrows()
                {

                    const maxScroll =
                        scrollArea.scrollWidth -
                        scrollArea.clientWidth;


                    /*
                    |--------------------------------------------------------------------------
                    | NO OVERFLOW
                    |--------------------------------------------------------------------------
                    */

                    if (
                        maxScroll <= 5
                    ) {

                        leftArrow.classList.add(
                            'hidden'
                        );

                        rightArrow.classList.add(
                            'hidden'
                        );

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | LEFT ARROW
                    |--------------------------------------------------------------------------
                    */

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


                    /*
                    |--------------------------------------------------------------------------
                    | RIGHT ARROW
                    |--------------------------------------------------------------------------
                    */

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


                /*
                |--------------------------------------------------------------------------
                | ARROW CLICK
                |--------------------------------------------------------------------------
                */

                leftArrow.addEventListener(
                    'click',
                    function ()
                    {

                        scrollArea.scrollBy({

                            left:
                                -(scrollArea.clientWidth * .75),

                            behavior:
                                'smooth'

                        });

                    }
                );


                rightArrow.addEventListener(
                    'click',
                    function ()
                    {

                        scrollArea.scrollBy({

                            left:
                                scrollArea.clientWidth * .75,

                            behavior:
                                'smooth'

                        });

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | SCROLL EVENT
                |--------------------------------------------------------------------------
                */

                scrollArea.addEventListener(
                    'scroll',
                    updateScrollArrows
                );


                /*
                |--------------------------------------------------------------------------
                | INITIAL CHECK
                |--------------------------------------------------------------------------
                */

                updateScrollArrows();


                /*
                |--------------------------------------------------------------------------
                | WINDOW RESIZE
                |--------------------------------------------------------------------------
                */

                window.addEventListener(
                    'resize',
                    updateScrollArrows
                );

            }
        );


        /* =====================================================
           IMAGE LOAD
           Re-check arrows after images finish loading.
        ===================================================== */

        document
            .querySelectorAll(
                '.related-scroll img'
            )
            .forEach(
                function (image)
                {

                    image.addEventListener(
                        'load',
                        function ()
                        {

                            image
                                .closest(
                                    '.related-slider'
                                )
                                ?.querySelector(
                                    '.related-scroll'
                                )
                                ?.dispatchEvent(
                                    new Event(
                                        'scroll'
                                    )
                                );

                        }
                    );

                }
            );


    }
);

</script>


<?php include 'footer.php'; ?>


<!-- MOBILE NAVIGATION DROPDOWN -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (!menuToggle || !navMenu) return;

    menuToggle.addEventListener('click', function (event) {
        event.stopPropagation();
        navMenu.classList.toggle('active');
    });

    document.querySelectorAll(
        '.dropdown-trigger, .user-dropdown .btn-profile'
    ).forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            if (window.innerWidth <= 992) {
                event.preventDefault();
                event.stopPropagation();

                const dropdown = this.closest('.dropdown');

                if (dropdown) {
                    dropdown.classList.toggle('show-mobile-dropdown');
                }
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (
            !navMenu.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            navMenu.classList.remove('active');

            navMenu.querySelectorAll('.show-mobile-dropdown')
                .forEach(function (dropdown) {
                    dropdown.classList.remove('show-mobile-dropdown');
                });
        }
    });
});
</script>


</body>

</html>
