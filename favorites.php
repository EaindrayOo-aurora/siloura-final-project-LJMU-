<?php

session_start();
require_once 'db.php';


/* =========================================================
   CHECK LOGIN
========================================================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();
}

$user_id = (int) $_SESSION['user_id'];


/* =========================================================
   GET USER INFORMATION
========================================================= */

$stmt = $conn->prepare("
    SELECT username, body_type
    FROM users
    WHERE user_id = ?
    LIMIT 1
");

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();


$user_name =
    $user['username'] ?? 'there';

$current_body_type =
    $user['body_type'] ?? null;


/* =========================================================
   GET FAVORITE OUTFITS
========================================================= */

$outfits = [];

$stmt = $conn->prepare("
    SELECT
        o.outfit_id,
        o.outfit_name,
        o.category,
        o.style,
        o.image,
        f.body_type AS saved_body_type,
        f.created_at

    FROM favorites f

    INNER JOIN outfits o
        ON f.outfit_id = o.outfit_id

    WHERE f.user_id = ?

    ORDER BY f.created_at DESC
");


if ($stmt) {

    $stmt->bind_param(
        "i",
        $user_id
    );

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {

        $outfits[] = $row;
    }

    $stmt->close();
}


/* =========================================================
   ORGANIZE BY CATEGORY
========================================================= */

$favorite_categories = [

    'Dress' => [],

    'Top' => [],

    'Bottom' => []

];


foreach ($outfits as $outfit) {

    $category =
        $outfit['category'] ?? '';

    if (
        isset(
            $favorite_categories[$category]
        )
    ) {

        $favorite_categories[$category][] =
            $outfit;
    }
}


/* =========================================================
   CATEGORY TITLES
========================================================= */

$category_names = [

    'Dress' =>
        'Favorite Dresses',

    'Top' =>
        'Favorite Tops',

    'Bottom' =>
        'Favorite Bottoms'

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

<title>Siloura — My Favorites</title>


<!-- =====================================================
     GOOGLE FONTS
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


<!-- =====================================================
     FONT AWESOME
====================================================== -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
>


<style>

/* =========================================================
   VARIABLES
========================================================= */

:root {

    --pink:
        #d95b7d;

    --pink-dark:
        #bd4567;

    --pink-light:
        #f9e8ed;

    --background:
        #fdf7f7;

    --white:
        #ffffff;

    --dark:
        #292225;

    --muted:
        #8f8588;

    --border:
        #eee1e5;

    --serif:
        'Playfair Display',
        Georgia,
        serif;

    --sans:
        'DM Sans',
        sans-serif;
}


/* =========================================================
   GLOBAL
========================================================= */

* {

    box-sizing:
        border-box;
}


html {

    scroll-behavior:
        smooth;
}


body {

    margin:
        0;

    background:
        linear-gradient(
            180deg,
            #fffafb 0%,
            #fdf6f7 100%
        );

    color:
        var(--dark);

    font-family:
        var(--sans);

    line-height:
        1.6;
}


/* =========================================================
   HERO
========================================================= */

.recommendation-hero {

    max-width:
        1160px;

    margin:
        0 auto;

    padding:
        50px
        24px
        28px;
}


.hero-card {

    position:
        relative;

    overflow:
        hidden;

    background:
        linear-gradient(
            120deg,
            #ffffff 0%,
            #fff8f9 100%
        );

    border:
        1px solid
        var(--border);

    border-radius:
        30px;

    padding:
        48px
        52px;

    box-shadow:
        0 20px 50px
        rgba(
            94,
            44,
            58,
            0.07
        );
}


/* =========================================================
   HERO DECORATION
========================================================= */

.hero-card::before {

    content:
        "";

    position:
        absolute;

    width:
        310px;

    height:
        310px;

    border-radius:
        50%;

    background:
        rgba(
            217,
            91,
            125,
            0.08
        );

    right:
        -120px;

    top:
        -140px;
}


.hero-card::after {

    content:
        "";

    position:
        absolute;

    width:
        130px;

    height:
        130px;

    border-radius:
        50%;

    background:
        rgba(
            217,
            91,
            125,
            0.05
        );

    right:
        180px;

    bottom:
        -90px;
}


.hero-content {

    position:
        relative;

    z-index:
        2;
}


/* =========================================================
   HERO TAG
========================================================= */

.hero-tag {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        7px;

    background:
        var(--pink-light);

    color:
        var(--pink);

    padding:
        7px
        14px;

    border-radius:
        30px;

    font-size:
        11px;

    font-weight:
        700;

    letter-spacing:
        1.3px;

    text-transform:
        uppercase;

    margin-bottom:
        18px;
}


/* =========================================================
   HERO TITLE
========================================================= */

.hero-card h1 {

    font-family:
        var(--serif);

    font-size:
        clamp(
            2.2rem,
            5vw,
            3.4rem
        );

    font-weight:
        500;

    line-height:
        1.15;

    margin:
        0
        0
        15px;

    max-width:
        760px;
}


.hero-card h1 span {

    color:
        var(--pink);

    font-style:
        italic;
}


.hero-subtitle {

    font-family:
        var(--serif);

    color:
        var(--pink);

    font-size:
        1rem;

    margin-bottom:
        8px;
}


.hero-description {

    max-width:
        730px;

    color:
        var(--muted);

    font-size:
        0.92rem;

    line-height:
        1.8;

    margin:
        0;
}


/* =========================================================
   CATEGORY SECTION
========================================================= */

.recommendation-section {

    max-width:
        1160px;

    margin:
        0 auto;

    padding:
        20px
        24px
        25px;
}


/* =========================================================
   SECTION HEADING
========================================================= */

.section-heading {

    display:
        flex;

    align-items:
        flex-end;

    justify-content:
        space-between;

    margin-bottom:
        17px;
}


.heading-left {

    display:
        flex;

    align-items:
        center;

    gap:
        13px;
}


.category-number {

    width:
        38px;

    height:
        38px;

    flex:
        0 0 38px;

    border-radius:
        50%;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    background:
        var(--pink-light);

    color:
        var(--pink);

    font-family:
        var(--serif);

    font-size:
        16px;
}


.section-heading h2 {

    font-family:
        var(--serif);

    font-size:
        1.7rem;

    font-weight:
        500;

    margin:
        0;
}


.section-heading p {

    color:
        var(--muted);

    font-size:
        12px;

    margin:
        3px
        0
        0;
}


.item-count {

    color:
        var(--muted);

    font-size:
        12px;

    font-weight:
        600;
}


/* =========================================================
   HORIZONTAL OUTFIT SCROLL
========================================================= */

.outfit-scroll {

    display:
        flex;

    gap:
        18px;

    overflow-x:
        auto;

    overflow-y:
        hidden;

    padding:
        3px
        4px
        15px;

    scroll-snap-type:
        x mandatory;

    scrollbar-width:
        thin;

    scrollbar-color:
        #e4c5ce
        transparent;
}


.outfit-scroll::-webkit-scrollbar {

    height:
        6px;
}


.outfit-scroll::-webkit-scrollbar-track {

    background:
        transparent;
}


.outfit-scroll::-webkit-scrollbar-thumb {

    background:
        #e4c5ce;

    border-radius:
        20px;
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

    border-radius:
        18px;

    overflow:
        hidden;

    position:
        relative;

    flex:
        0 0 235px;

    scroll-snap-align:
        start;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;

    cursor:
        pointer;

    outline:
        none;
}


.outfit-card:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 15px 35px
        rgba(
            80,
            35,
            50,
            0.10
        );
}


.outfit-card:focus-visible {

    box-shadow:
        0 0 0 3px
        rgba(
            217,
            91,
            125,
            0.25
        );
}


/* =========================================================
   IMAGE
========================================================= */

.outfit-image {

    height:
        235px;

    position:
        relative;

    overflow:
        hidden;

    background:
        #f7eff1;
}


.outfit-image img {

    width:
        100%;

    height:
        100%;

    display:
        block;

    object-fit:
        cover;

    transition:
        transform 0.45s ease;
}


.outfit-card:hover
.outfit-image img {

    transform:
        scale(1.035);
}


/* =========================================================
   OUTFIT CONTENT
========================================================= */

.outfit-content {

    padding:
        14px
        15px
        16px;
}


/* =========================================================
   STYLE TAG
========================================================= */

.style-tag {

    display:
        inline-block;

    color:
        var(--pink);

    background:
        var(--pink-light);

    border-radius:
        30px;

    padding:
        4px
        9px;

    font-size:
        9px;

    font-weight:
        700;

    text-transform:
        uppercase;

    letter-spacing:
        0.8px;

    margin-bottom:
        7px;
}


/* =========================================================
   OUTFIT NAME + FAVORITE BUTTON
========================================================= */

.outfit-name-row {

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        8px;

    margin:
        0
        0
        5px;
}


.outfit-name {

    font-family:
        var(--serif);

    font-size:
        1.08rem;

    font-weight:
        500;

    line-height:
        1.3;

    margin:
        0;

    flex:
        1;

    min-width:
        0;
}


/* =========================================================
   FAVORITE BUTTON
========================================================= */

.favorite-button {

    flex:
        0 0 auto;

    width:
        30px;

    height:
        30px;

    border:
        none;

    border-radius:
        50%;

    background:
        var(--pink-light);

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    color:
        var(--pink);

    font-size:
        0.8rem;

    box-shadow:
        none;

    cursor:
        pointer;

    transition:
        transform 0.2s ease,
        background 0.2s ease,
        color 0.2s ease;

    z-index:
        20;
}


.favorite-button:hover {

    transform:
        scale(1.08);

    background:
        var(--pink);

    color:
        white;
}


.favorite-button.loading {

    opacity:
        0.6;

    pointer-events:
        none;
}


/* =========================================================
   OUTFIT TYPE
========================================================= */

.outfit-type {

    font-size:
        9px;

    color:
        var(--muted);

    text-transform:
        uppercase;

    letter-spacing:
        1px;

    font-weight:
        700;
}


/* =========================================================
   SAVED BODY TYPE
========================================================= */

.saved-body-type {

    margin-top:
        8px;

    font-size:
        10px;

    color:
        var(--muted);

    display:
        flex;

    align-items:
        center;

    gap:
        5px;

    line-height:
        1.4;
}


.saved-body-type i {

    color:
        var(--pink);

    font-size:
        10px;
}


.saved-body-type strong {

    color:
        var(--pink);

    font-weight:
        700;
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

    border-radius:
        18px;

    padding:
        55px
        25px;

    text-align:
        center;

    color:
        var(--muted);
}


.empty-card i {

    display:
        block;

    color:
        var(--pink);

    font-size:
        32px;

    margin-bottom:
        12px;
}


.empty-card strong {

    display:
        block;

    color:
        var(--dark);

    font-size:
        15px;

    margin-bottom:
        5px;
}


.empty-card p {

    font-size:
        12px;

    margin:
        0;
}


/* =========================================================
   BACK BUTTON
========================================================= */

.back-section {

    max-width:
        1160px;

    margin:
        20px
        auto
        65px;

    padding:
        0
        24px;
}


.back-button {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        7px;

    color:
        var(--pink);

    border:
        1px solid
        var(--pink);

    background:
        white;

    text-decoration:
        none;

    padding:
        10px
        17px;

    border-radius:
        10px;

    font-size:
        12px;

    font-weight:
        600;

    transition:
        all 0.2s ease;
}


.back-button:hover {

    background:
        var(--pink);

    color:
        white;
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 700px) {

    .recommendation-hero {

        padding-top:
            30px;
    }


    .hero-card {

        padding:
            35px
            25px;

        border-radius:
            23px;
    }


    .hero-card h1 {

        font-size:
            2.2rem;
    }


    .outfit-scroll {

        gap:
            12px;

        margin-right:
            -24px;

        padding-right:
            24px;
    }


    .outfit-card {

        flex-basis:
            190px;
    }


    .outfit-image {

        height:
            215px;
    }


    .section-heading {

        align-items:
            flex-start;
    }


    .item-count {

        display:
            none;
    }


    .outfit-name {

        font-size:
            1rem;
    }


    .favorite-button {

        width:
            28px;

        height:
            28px;

        font-size:
            0.75rem;
    }

}


@media (max-width: 400px) {

    .outfit-card {

        flex-basis:
            175px;
    }


    .outfit-image {

        height:
            200px;
    }

}

</style>

</head>


<body>


<!-- ======================================================
     NAVBAR
======================================================= -->

<?php include 'nav.php'; ?>


<!-- ======================================================
     HERO
======================================================= -->

<section class="recommendation-hero">

    <div class="hero-card">

        <div class="hero-content">

            <span class="hero-tag">

                <i class="fa-solid fa-heart"></i>

                My Collection

            </span>


            <h1>

                Your
                <span>Favorite</span>
                Looks.

            </h1>


            <div class="hero-subtitle">

                <span id="favoriteCount">

                    <?= count($outfits) ?>

                </span>


                <span id="favoriteCountText">

                    <?= count($outfits) === 1
                        ? 'look saved'
                        : 'looks saved'
                    ?>

                </span>

            </div>


            <p class="hero-description">

                Your favorite outfits are all in one place.
                Keep the looks you love and come back to
                them whenever you need inspiration.

            </p>

        </div>

    </div>

</section>


<!-- ======================================================
     FAVORITE OUTFITS
======================================================= -->

<?php if (!empty($outfits)): ?>


    <?php $section_number = 1; ?>


    <?php foreach (
        $category_names
        as $category => $category_title
    ): ?>


        <?php

        $items =
            $favorite_categories[$category];

        ?>


        <?php if (!empty($items)): ?>


            <section
                class="recommendation-section"
                data-category="<?= htmlspecialchars($category) ?>"
            >


                <!-- =================================================
                     SECTION HEADING
                ================================================== -->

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

                                Your saved
                                <?= strtolower(
                                    htmlspecialchars($category)
                                ) ?>
                                looks

                            </p>

                        </div>

                    </div>


                    <div
                        class="item-count"
                        data-item-count
                    >

                        <span class="category-count-number">

                            <?= count($items) ?>

                        </span>


                        <span class="category-count-text">

                            <?= count($items) === 1
                                ? 'look'
                                : 'looks'
                            ?>

                        </span>

                    </div>

                </div>


                <!-- =================================================
                     OUTFIT CARDS
                ================================================== -->

                <div class="outfit-scroll">


                    <?php foreach ($items as $outfit): ?>


                        <?php

                        $outfit_id =
                            (int)$outfit['outfit_id'];

                        $saved_body_type =
                            trim(
                                $outfit['saved_body_type']
                                ?? ''
                            );

                        ?>


                        <article
                            class="outfit-card"
                            data-outfit-id="<?= $outfit_id ?>"
                            tabindex="0"
                            role="link"
                            aria-label="View <?= htmlspecialchars($outfit['outfit_name']) ?>"
                        >


                            <!-- =================================================
                                 IMAGE
                            ================================================== -->

                            <div class="outfit-image">

                                <img
                                    src="images/<?= htmlspecialchars($outfit['image']) ?>"
                                    alt="<?= htmlspecialchars($outfit['outfit_name']) ?>"
                                    loading="lazy"
                                >

                            </div>


                            <!-- =================================================
                                 CONTENT
                            ================================================== -->

                            <div class="outfit-content">


                                <!-- =================================================
                                     STYLE
                                ================================================== -->

                                <span class="style-tag">

                                    <?= htmlspecialchars(
                                        $outfit['style']
                                    ) ?>

                                </span>


                                <!-- =================================================
                                     OUTFIT NAME + FAVORITE
                                ================================================== -->

                                <h3 class="outfit-name-row">

                                    <span class="outfit-name">

                                        <?= htmlspecialchars(
                                            $outfit['outfit_name']
                                        ) ?>

                                    </span>


                                    <button
                                        type="button"
                                        class="favorite-button"
                                        data-outfit-id="<?= $outfit_id ?>"
                                        title="Remove from favorites"
                                        aria-label="Remove from favorites"
                                    >

                                        <i class="fa-solid fa-heart"></i>

                                    </button>

                                </h3>


                                <!-- =================================================
                                     CATEGORY
                                ================================================== -->

                                <div class="outfit-type">

                                    <?= htmlspecialchars(
                                        $outfit['category']
                                    ) ?>

                                </div>


                                <!-- =================================================
                                     SAVED BODY TYPE
                                ================================================== -->

                                <div class="saved-body-type">

                                    <i class="fa-solid fa-user"></i>

                                    <span>

                                        Saved for:

                                        <?php if ($saved_body_type !== ''): ?>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $saved_body_type
                                                ) ?>

                                            </strong>

                                        <?php else: ?>

                                            <strong>

                                                Not recorded

                                            </strong>

                                        <?php endif; ?>

                                    </span>

                                </div>


                            </div>


                        </article>


                    <?php endforeach; ?>


                </div>


            </section>


            <?php $section_number++; ?>


        <?php endif; ?>


    <?php endforeach; ?>


<?php else: ?>


    <!-- ==================================================
         EMPTY FAVORITES
    =================================================== -->

    <section class="recommendation-section">

        <div class="empty-card">

            <i class="fa-regular fa-heart"></i>


            <strong>

                You haven't saved any outfits yet.

            </strong>


            <p>

                Explore your personalized recommendations
                and tap the heart to save your favorite looks.

            </p>


            <a
                href="recommendation.php"
                class="back-button"
                style="margin-top: 15px;"
            >

                <i class="fa-solid fa-sparkles"></i>

                Explore Recommendations

            </a>

        </div>

    </section>


<?php endif; ?>


<!-- ======================================================
     BACK BUTTON
======================================================= -->

<?php if (!empty($outfits)): ?>

    <div class="back-section">

        <a
            href="recommendation.php"
            class="back-button"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Recommendations

        </a>

    </div>

<?php endif; ?>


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
           ELEMENTS
        ================================================= */

        const favoriteCount =
            document.getElementById(
                'favoriteCount'
            );


        const favoriteCountText =
            document.getElementById(
                'favoriteCountText'
            );


        /* =================================================
           UPDATE TOTAL FAVORITE COUNT
        ================================================= */

        function updateTotalCount() {

            if (!favoriteCount) {
                return;
            }


            let count =
                parseInt(
                    favoriteCount.textContent
                ) || 0;


            count--;


            if (count < 0) {
                count = 0;
            }


            favoriteCount.textContent =
                count;


            if (favoriteCountText) {

                favoriteCountText.textContent =
                    count === 1
                        ? 'look saved'
                        : 'looks saved';

            }

        }


        /* =================================================
           UPDATE CATEGORY COUNT
        ================================================= */

        function updateCategoryCount(section) {

            if (!section) {
                return;
            }


            const countNumber =
                section.querySelector(
                    '.category-count-number'
                );


            const countText =
                section.querySelector(
                    '.category-count-text'
                );


            if (!countNumber) {
                return;
            }


            let count =
                parseInt(
                    countNumber.textContent
                ) || 0;


            count--;


            if (count < 0) {
                count = 0;
            }


            countNumber.textContent =
                count;


            if (countText) {

                countText.textContent =
                    count === 1
                        ? 'look'
                        : 'looks';

            }

        }


        /* =================================================
           REMOVE EMPTY SECTION
        ================================================= */

        function removeEmptySection(section) {

            if (!section) {
                return;
            }


            const remaining =
                section.querySelectorAll(
                    '.outfit-card'
                );


            if (
                remaining.length === 0
            ) {

                section.remove();

            }

        }


        /* =================================================
           CHECK IF ALL FAVORITES REMOVED
        ================================================= */

        function checkAllFavoritesRemoved() {

            const remainingCards =
                document.querySelectorAll(
                    '.outfit-card'
                );


            if (
                remainingCards.length === 0
            ) {

                window.location.reload();

            }

        }


        /* =================================================
           FAVORITE / REMOVE BUTTON
        ================================================= */

        const favoriteButtons =
            document.querySelectorAll(
                '.favorite-button'
            );


        favoriteButtons.forEach(
            function (button) {


                button.addEventListener(
                    'click',
                    function (event) {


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

                            return;

                        }


                        const confirmRemove =
                            window.confirm(
                                'Remove this outfit from your favorites?'
                            );


                        if (!confirmRemove) {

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


                        /* =================================================
                           SEND REQUEST
                        ================================================= */

                        fetch(
                            'save_favorite.php',
                            {

                                method:
                                    'POST',

                                body:
                                    formData,

                                credentials:
                                    'same-origin',

                                headers: {

                                    'Accept':
                                        'application/json'

                                }

                            }
                        )


                        .then(
                            function (response) {

                                return response
                                    .text()
                                    .then(
                                        function (text) {


                                            console.log(
                                                'save_favorite.php:',
                                                text
                                            );


                                            if (
                                                !response.ok
                                            ) {

                                                throw new Error(
                                                    'HTTP ' +
                                                    response.status
                                                );

                                            }


                                            try {

                                                return JSON.parse(
                                                    text
                                                );

                                            }

                                            catch (error) {

                                                throw new Error(
                                                    'Invalid JSON response.'
                                                );

                                            }

                                        }
                                    );

                            }
                        )


                        .then(
                            function (data) {


                                /* =================================================
                                   SUCCESSFULLY REMOVED
                                ================================================= */

                                if (
                                    data.status ===
                                    'removed'
                                ) {


                                    const card =
                                        button.closest(
                                            '.outfit-card'
                                        );


                                    const section =
                                        button.closest(
                                            '.recommendation-section'
                                        );


                                    if (card) {


                                        card.style.transition =
                                            'opacity 0.25s ease, transform 0.25s ease';


                                        card.style.opacity =
                                            '0';


                                        card.style.transform =
                                            'scale(0.95)';


                                        setTimeout(
                                            function () {


                                                card.remove();


                                                updateTotalCount();


                                                updateCategoryCount(
                                                    section
                                                );


                                                removeEmptySection(
                                                    section
                                                );


                                                checkAllFavoritesRemoved();


                                            },
                                            250
                                        );

                                    }

                                }


                                else {

                                    throw new Error(
                                        data.message ||
                                        'Could not remove favorite.'
                                    );

                                }

                            }
                        )


                        .catch(
                            function (error) {

                                console.error(
                                    'Favorite error:',
                                    error
                                );


                                alert(
                                    'Unable to remove favorite.\n\n' +
                                    error.message
                                );

                            }
                        )


                        .finally(
                            function () {

                                button.classList.remove(
                                    'loading'
                                );

                            }
                        );

                    }
                );

            }
        );


        /* =================================================
           OUTFIT CARD CLICK
        ================================================= */

        document
            .querySelectorAll(
                '.outfit-card'
            )
            .forEach(
                function (card) {


                    card.addEventListener(
                        'click',
                        function (event) {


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


                    /* =================================================
                       KEYBOARD ACCESSIBILITY
                    ================================================= */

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
                            window.innerWidth <= 992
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

<?php include 'footer.php'; ?>
</body>

</html>