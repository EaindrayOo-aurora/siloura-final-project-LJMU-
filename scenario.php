
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Siloura — Scenario Style Quiz</title>

<!-- Bootstrap -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<!-- Forma Global Navbar -->
<link rel="stylesheet" href="nav.css">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
    rel="stylesheet"
>


<style>

/* =========================================================
   FORMA SCENARIO QUIZ
   Clean Scenario-Based Fashion Quiz
========================================================= */

:root {

    --quiz-bg: #fbf0f3;

    --quiz-card: #ffffff;

    --quiz-text: #231d20;

    --quiz-muted: #837276;

    --quiz-pink: #e8537a;

    --quiz-pink-dark: #d44268;

    --quiz-border: #eadfe2;

}


* {
    box-sizing: border-box;
}


html {
    scroll-behavior: smooth;
}


body {

    margin: 0;

    background: var(--quiz-bg);

    color: var(--quiz-text);

    font-family:
        'Plus Jakarta Sans',
        sans-serif;

}


/* =========================================================
   MAIN CONTAINER
========================================================= */

.main-container {

    width: 100%;

    max-width: 1280px;

    margin: 0 auto;

    padding:
        24px 24px 40px;

}


/* =========================================================
   SCREEN
========================================================= */

.screen {
    display: none;
}


.screen.active {
    display: block;
}


/* =========================================================
   TOP NAVIGATION
========================================================= */

.top-navigation {

    margin-bottom: 20px;

}


.nav-back-btn {

    border: none;

    background: transparent;

    color: var(--quiz-muted);

    font-size: 0.78rem;

    font-weight: 600;

    padding: 5px 0;

    cursor: pointer;

    transition:
        color 0.2s ease;

}


.nav-back-btn:hover {

    color: var(--quiz-pink);

}


.back-arrow {

    margin-right: 6px;

    font-size: 0.95rem;

}


/* =========================================================
   QUIZ INTRO
========================================================= */

.quiz-intro {

    max-width: 780px;

    margin:
        0 auto 23px;

    text-align: center;

}


.meta-tag-label {

    display: inline-block;

    color: var(--quiz-pink);

    font-size: 0.66rem;

    font-weight: 700;

    letter-spacing: 1.5px;

    text-transform: uppercase;

    margin-bottom: 8px;

}


.quiz-title {

    margin:
        0 0 8px;

    font-family:
        'Playfair Display',
        serif;

    font-size:
        clamp(2rem, 3.2vw, 2.7rem);

    line-height: 1.15;

    font-weight: 600;

    color: var(--quiz-text);

}


.quiz-intro-text {

    max-width: 650px;

    margin: 0 auto;

    color: var(--quiz-muted);

    font-size: 0.81rem;

    line-height: 1.5;

}


/* =========================================================
   PROGRESS
========================================================= */

.progress-container {

    width: 100%;

    max-width: 1180px;

    margin:
        0 auto 20px;

}


.meta-info {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 6px;

    color: var(--quiz-muted);

    font-size: 0.66rem;

    font-weight: 600;

}


.progress-bar-bg {

    width: 100%;

    height: 5px;

    background: #eadfe2;

    border-radius: 50px;

    overflow: hidden;

}


.progress-bar-fill {

    height: 100%;

    width: 0;

    background: var(--quiz-pink);

    border-radius: 50px;

    transition:
        width 0.3s ease;

}


/* =========================================================
   SCENARIO CONTEXT
========================================================= */

.scenario-banner {

    width: 100%;

    max-width: 1180px;

    margin:
        0 auto 18px;

    padding:
        16px 24px 17px;

    background:
        rgba(255, 255, 255, 0.78);

    border:
        1px solid var(--quiz-border);

    border-radius: 15px;

    text-align: center;

    box-shadow:
        0 5px 18px rgba(90, 55, 65, 0.035);

}


/* Scenario label */

.scenario-label {

    display: block;

    margin-bottom: 5px;

    color: var(--quiz-pink);

    font-size: 0.59rem;

    font-weight: 700;

    letter-spacing: 1.6px;

    text-transform: uppercase;

}


/* Scenario title */

.scenario-banner h2 {

    margin:
        0 0 5px;

    font-family:
        'Playfair Display',
        serif;

    font-size:
        clamp(1.15rem, 1.8vw, 1.45rem);

    line-height: 1.25;

    font-weight: 600;

    color: var(--quiz-text);

}


/* Scenario description */

.scenario-banner p {

    max-width: 760px;

    margin: 0 auto;

    color: var(--quiz-muted);

    font-size: 0.71rem;

    line-height: 1.45;

}


/* =========================================================
   QUESTION HEADER
========================================================= */

.question-header {

    width: 100%;

    max-width: 1050px;

    margin:
        0 auto 17px;

    text-align: center;

}


.question-kicker {

    display: block;

    margin-bottom: 4px;

    color: var(--quiz-pink);

    font-size: 0.62rem;

    font-weight: 700;

    letter-spacing: 1.5px;

    text-transform: uppercase;

}


.question-heading {

    margin:
        0 auto 4px;

    font-family:
        'Playfair Display',
        serif;

    font-size:
        clamp(1.4rem, 2.2vw, 1.8rem);

    line-height: 1.2;

    font-weight: 600;

    color: var(--quiz-text);

}


.question-hint {

    margin: 0;

    color: var(--quiz-muted);

    font-size: 0.69rem;

    line-height: 1.4;

}


/* =========================================================
   OPTIONS GRID
========================================================= */

.options-grid {

    width: 100%;

    max-width: 1180px;

    margin: 0 auto;

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 14px;

}


/* =========================================================
   OPTION CARD
========================================================= */

.option-card {

    position: relative;

    min-width: 0;

    aspect-ratio: 0.82;

    overflow: hidden;

    border-radius: 15px;

    background:
        var(--quiz-card);

    border:
        1px solid var(--quiz-border);

    cursor: pointer;

    box-shadow:
        0 6px 18px
        rgba(90, 55, 65, 0.055);

    transition:
        transform 0.22s ease,
        box-shadow 0.22s ease,
        border-color 0.22s ease;

}


.option-card:hover {

    transform:
        translateY(-3px);

    border-color:
        rgba(232, 83, 122, 0.45);

    box-shadow:
        0 10px 24px
        rgba(90, 55, 65, 0.10);

}


.option-card.selected {

    border:
        2px solid var(--quiz-pink);

    box-shadow:
        0 9px 24px
        rgba(232, 83, 122, 0.18);

}


.option-card:focus {

    outline:
        2px solid
        rgba(232, 83, 122, 0.45);

    outline-offset: 2px;

}


.option-card img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

}


/* =========================================================
   CARD OVERLAY
========================================================= */

.option-card::after {

    content: "";

    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            to top,
            rgba(20, 14, 16, 0.86) 0%,
            rgba(20, 14, 16, 0.58) 24%,
            rgba(20, 14, 16, 0.16) 53%,
            transparent 72%
        );

    pointer-events: none;

}


.overlay {

    position: absolute;

    z-index: 2;

    left: 0;

    right: 0;

    bottom: 0;

    padding:
        16px 14px 14px;

    color: #ffffff;

}


.overlay h3 {

    margin:
        0 0 5px;

    font-family:
        'Playfair Display',
        serif;

    font-size: 1rem;

    line-height: 1.2;

    font-weight: 600;

}


.overlay p {

    margin: 0;

    font-size: 0.65rem;

    line-height: 1.4;

    color:
        rgba(255, 255, 255, 0.91);

}


/* =========================================================
   BOTTOM NAVIGATION
========================================================= */

.bottom-navigation {

    width: 100%;

    max-width: 1180px;

    margin:
        13px auto 0;

    display: flex;

    justify-content: flex-start;

}


.btn-secondary {

    border:
        1px solid var(--quiz-border);

    background: #ffffff;

    color: var(--quiz-text);

    padding:
        8px 16px;

    border-radius: 50px;

    font-size: 0.69rem;

    font-weight: 600;

    cursor: pointer;

    transition:
        color 0.2s ease,
        border-color 0.2s ease,
        background 0.2s ease,
        transform 0.2s ease;

}


.btn-secondary:hover {

    color: var(--quiz-pink);

    border-color:
        rgba(232, 83, 122, 0.35);

    background: #fff8fa;

}


/* =========================================================
   RESULT SCREEN
========================================================= */

.results-header {

    max-width: 760px;

    margin:
        20px auto 25px;

    text-align: center;

}


.sparkle-icon {

    width: 70px;

    height: 70px;

    margin:
        0 auto 12px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #ffffff;

    border:
        1px dashed
        rgba(232, 83, 122, 0.35);

    font-size: 1.8rem;

    box-shadow:
        0 8px 22px
        rgba(90, 55, 65, 0.06);

}


.result-title {

    margin:
        0 0 8px;

    font-family:
        'Playfair Display',
        serif;

    font-size:
        clamp(2rem, 4vw, 2.8rem);

    line-height: 1.15;

    font-weight: 600;

}


.result-subtitle {

    max-width: 650px;

    margin: 0 auto;

    color: var(--quiz-muted);

    font-size: 0.82rem;

    line-height: 1.55;

}


/* =========================================================
   RESULT CARDS
========================================================= */

.results-cards-grid {

    max-width: 1000px;

    margin: 0 auto;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 15px;

}


.result-card {

    background: #ffffff;

    border:
        1px solid var(--quiz-border);

    border-radius: 18px;

    padding: 21px;

    box-shadow:
        0 8px 25px
        rgba(90, 55, 65, 0.05);

}


.card-label {

    display: block;

    margin-bottom: 11px;

    color: var(--quiz-pink);

    font-size: 0.66rem;

    font-weight: 700;

    letter-spacing: 1.3px;

}


.result-card h2 {

    margin-top: 12px;

    margin-bottom: 12px;

    font-family:
        'Playfair Display',
        serif;

    font-size: 24px;

    font-weight: 500;

    line-height: 1.3;

}


.traits-list {

    margin: 0;

    padding-left: 17px;

    color: var(--quiz-muted);

    font-size: 0.78rem;

    line-height: 1.7;

}


.wardrobe-text {

    margin: 0;

    color: var(--quiz-muted);

    font-size: 0.78rem;

    line-height: 1.65;

}


/* =========================================================
   SCENARIO SUMMARY
========================================================= */

.scenario-summary-list {

    display: flex;

    flex-direction: column;

    gap: 12px;

}


.summary-item {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 10px;

    background: #fff8fa;

    border:
        1px solid var(--quiz-border);

    border-radius: 13px;

}


.summary-thumb {

    width: 72px;

    height: 82px;

    flex-shrink: 0;

    object-fit: cover;

    border-radius: 9px;

    background: #f3e9ec;

}


.summary-content {

    min-width: 0;

}


.summary-scenario {

    margin-bottom: 3px;

    color: var(--quiz-muted);

    font-size: 0.61rem;

    font-weight: 600;

    line-height: 1.3;

}


.summary-choice {

    margin-bottom: 4px;

    color: var(--quiz-text);

    font-family:
        'Playfair Display',
        serif;

    font-size: 0.95rem;

    font-weight: 600;

    line-height: 1.25;

}


.summary-desc {

    color: var(--quiz-muted);

    font-size: 0.65rem;

    line-height: 1.4;

}


/* =========================================================
   RESULT BUTTONS
========================================================= */

.results-actions {

    max-width: 1000px;

    margin:
        20px auto 0;

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 9px;

    flex-wrap: wrap;

}


.results-actions
.btn-secondary,
.results-actions
.btn-primary {

    padding:
        9px 18px;

    border-radius: 50px;

    font-size: 0.74rem;

    font-weight: 600;

}


.btn-primary {

    border: none;

    background:
        var(--quiz-pink);

    color: #ffffff !important;

    cursor: pointer;

    box-shadow:
        0 5px 16px
        rgba(232, 83, 122, 0.25);

    transition:
        all 0.2s ease;

}


.btn-primary:hover {

    background:
        var(--quiz-pink-dark);

    transform:
        translateY(-2px);

    box-shadow:
        0 7px 20px
        rgba(232, 83, 122, 0.32);

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    .main-container {

        padding-left: 20px;

        padding-right: 20px;

    }


    .options-grid {

        gap: 11px;

    }


    .overlay {

        padding:
            13px 11px 12px;

    }


    .overlay h3 {

        font-size: 0.9rem;

    }


    .overlay p {

        font-size: 0.61rem;

    }

}


/* =========================================================
   SMALL TABLET
========================================================= */

@media (max-width: 760px) {

    .main-container {

        padding:
            20px 17px 35px;

    }


    .options-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 12px;

    }


    .option-card {

        aspect-ratio: 0.82;

    }


    .scenario-banner {

        padding:
            14px 17px;

    }


    .scenario-banner h2 {

        font-size: 1.25rem;

    }


    .results-cards-grid {

        grid-template-columns: 1fr;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 480px) {

    .main-container {

        padding:
            18px 13px 30px;

    }


    .quiz-intro {

        margin-bottom: 20px;

    }


    .quiz-title {

        font-size: 1.85rem;

    }


    .quiz-intro-text {

        font-size: 0.75rem;

        line-height: 1.5;

    }


    .progress-container {

        margin-bottom: 17px;

    }


    .scenario-banner {

        padding:
            13px 13px 14px;

        border-radius: 13px;

    }


    .scenario-banner h2 {

        font-size: 1.18rem;

    }


    .scenario-banner p {

        font-size: 0.66rem;

        line-height: 1.45;

    }


    .question-header {

        margin-bottom: 14px;

    }


    .question-heading {

        font-size: 1.3rem;

    }


    .question-hint {

        font-size: 0.67rem;

    }


    .options-grid {

        grid-template-columns: 1fr;

        gap: 12px;

    }


    .option-card {

        aspect-ratio: 1.12;

    }


    .overlay {

        padding:
            16px 14px 14px;

    }


    .overlay h3 {

        font-size: 1rem;

    }


    .overlay p {

        font-size: 0.68rem;

    }


    .bottom-navigation {

        margin-top: 12px;

    }


    .summary-item {

        align-items: flex-start;

    }


    .summary-thumb {

        width: 62px;

        height: 72px;

    }


    .results-actions {

        flex-direction: column;

        width: 100%;

    }


    .results-actions button {

        width: 100%;

    }

}

</style>

</head>


<body>


<?php include 'nav.php'; ?>


<main class="main-container">


<!-- =========================================================
     QUIZ SCREEN
========================================================= -->

<section
    id="quiz-screen"
    class="screen active"
>


    <!-- BACK -->

    <div class="top-navigation">

        <button
            id="back-to-home"
            class="nav-back-btn"
            type="button"
        >

            <span class="back-arrow">
                ←
            </span>

            <span>
                Back to Home
            </span>

        </button>

    </div>


    <!-- INTRO -->

    <div class="quiz-intro">

        <span class="meta-tag-label">
            FORMA SCENARIO STYLE QUIZ
        </span>


        <h1 class="quiz-title">
            Discover Your Style in Real Life
        </h1>


        <p class="quiz-intro-text">

            Imagine yourself in different moments
            and choose the look you would naturally
            reach for. Your choices reveal the fashion
            style that feels most authentic to you.

        </p>

    </div>


    <!-- PROGRESS -->

    <div class="progress-container">

        <div class="meta-info">

            <span id="question-tracker">
                Question 1 of 10
            </span>


            <span id="progress-percentage">
                20%
            </span>

        </div>


        <div class="progress-bar-bg">

            <div
                id="progress-bar-fill"
                class="progress-bar-fill"
            ></div>

        </div>

    </div>


    <!-- =====================================================
         SCENARIO
    ====================================================== -->

    <div
        id="scenario-banner"
        class="scenario-banner"
    >

        <span class="scenario-label">
            SCENARIO
        </span>


        <h2 id="scenario-title">
            Loading scenario...
        </h2>


        <p id="scenario-text"></p>

    </div>


    <!-- =====================================================
         QUESTION
    ====================================================== -->

    <div class="question-header">

        <span class="question-kicker">
            YOUR CHOICE
        </span>


        <h2 class="question-heading">
            What would you naturally wear?
        </h2>


        <p class="question-hint">
            Choose the outfit that feels most like you.
        </p>

    </div>


    <!-- OPTIONS -->

    <div
        id="options-grid"
        class="options-grid"
    ></div>


    <!-- PREVIOUS -->

    <div class="bottom-navigation">

        <button
            id="prev-btn"
            class="btn-secondary"
            type="button"
            style="visibility: hidden;"
        >

            ← Previous

        </button>

    </div>

</section>



<!-- =========================================================
     RESULT SCREEN
========================================================= -->

<section
    id="scenario-result-screen"
    class="screen"
>


    <!-- RESULT HEADER -->

    <div class="results-header">

        <div
            class="sparkle-icon"
            id="res-icon"
        >
            ✨
        </div>


        <span class="meta-tag-label">
            YOUR FASHION STYLIST PROFILE
        </span>


        <h1
            class="result-title"
            id="res-title"
        >
            Your Fashion Style
        </h1>


        <p
            class="result-subtitle"
            id="res-desc"
        >

            Your choices reveal the way you naturally
            express yourself through fashion.

        </p>

    </div>



    <!-- STYLE PROFILE -->

    <div class="results-cards-grid">


        <!-- PERSONALITY -->

        <div class="result-card">

            <span class="card-label">
                YOUR STYLE PERSONALITY
            </span>


            <h2 id="res-personality">
                —
            </h2>


            <p
                id="res-personality-desc"
                class="wardrobe-text"
            >
                —
            </p>

        </div>


        <!-- SIGNATURE -->

        <div class="result-card">

            <span class="card-label">
                YOUR FASHION SIGNATURE
            </span>


            <p
                id="res-signature"
                class="wardrobe-text"
            >
                —
            </p>

        </div>

    </div>



    <!-- =====================================================
         STYLE TRAITS
    ====================================================== -->

    <div
        class="result-card"
        style="
            max-width: 1000px;
            margin: 24px auto 0;
        "
    >

        <span class="card-label">
            WHAT DEFINES YOUR STYLE
        </span>


        <ul
            class="traits-list"
            id="res-traits"
        ></ul>

    </div>



    <!-- =====================================================
         SCENARIO SUMMARY
    ====================================================== -->

    <div
        class="result-card"
        style="
            max-width: 1000px;
            margin: 24px auto 0;
        "
    >

        <span class="card-label">
            YOUR STYLE ACROSS DIFFERENT MOMENTS
        </span>


        <div
            id="scenario-summary-list"
            class="scenario-summary-list"
            style="margin-top: 20px;"
        ></div>

    </div>



    <!-- ACTIONS -->

    <div class="results-actions">

        <button
            id="retake-btn"
            class="btn-secondary"
            type="button"
        >
            Retake Scenario Quiz
        </button>


        <button
            id="home-btn"
            class="btn-primary"
            type="button"
        >
            Back to Home →
        </button>

    </div>

</section>


</main>



<script>

/* =========================================================
   SCENARIO QUESTION POOL
========================================================= */

const scenarioQuestionsPool = [

    {
        title: "First Day at a Creative Agency",

        context:
            "Business casual dress code. You want to make a polished impression without looking stiff.",

        options: [

            {
                type: "minimalist",

                label: "Clean Tailoring",

                desc:
                    "High-waisted charcoal trousers + fitted white crewneck + mules",

                img:
                    "Quizz/pho/clean_tailoring.jpg"
            },


            {
                type: "classic",

                label: "Smart Blazer",

                desc:
                    "Navy structured blazer + silk cami + dark slim trousers",

                img:
                    "Quizz/pho/smart_blazer.jpg"
            },


            {
                type: "streetwear",

                label: "Casual Edge",

                desc:
                    "Wide-leg pleated pants + oversized button-down + crisp retro sneakers",

                img:
                    "Quizz/pho/casual_edge.jpg"
            },


            {
                type: "relaxed",

                label: "Linen Ease",

                desc:
                    "Draped monochrome matching co-ord + minimalist leather tote",

                img:
                    "Quizz/pho/linen_ease.jpg"
            }

        ]
    },


    {
        title: "Romantic Dinner Date",

        context:
            "Atmospheric candlelit bistro. You want to look effortlessly alluring.",

        options: [

            {
                type: "minimalist",

                label: "The Silk Slip",

                desc:
                    "Black silk slip dress + delicate gold chain + minimal sandals",

                img:
                    "Quizz/pho/thesilkslip.jpg"
            },


            {
                type: "classic",

                label: "Little Black Dress",

                desc:
                    "Fitted structured sheath dress + pointed toe heels",

                img:
                    "Quizz/pho/little_black_dress.jpg"
            },


            {
                type: "streetwear",

                label: "Modern Statement",

                desc:
                    "Leather trousers + asymmetrical off-shoulder top + strappy heels",

                img:
                    "Quizz/pho/modern_statement.jpg"
            },


            {
                type: "relaxed",

                label: "Soft Knit Dress",

                desc:
                    "Ribbed body-skimming midi dress + low block heel",

                img:
                    "Quizz/pho/soft_knit_dress.jpg"
            }

        ]
    },


    {
        title: "Weekend Farmers Market",

        context:
            "Sunny morning with artisan stalls and walking. Comfort and style are balanced.",

        options: [

            {
                type: "minimalist",

                label: "Crisp Shirt & Shorts",

                desc:
                    "White poplin button-down + tailored linen shorts + leather slides",

                img:
                    "Quizz/pho/crisp_shirt_&_shorts.jpg"
            },


            {
                type: "classic",

                label: "Denim & Breton",

                desc:
                    "Striped tee + straight-leg jeans + raffia tote + espadrilles",

                img:
                    "Quizz/pho/denim_&_breton.jpg"
            },


            {
                type: "streetwear",

                label: "Utility Fit",

                desc:
                    "Relaxed denim overalls or cargos + tank + canvas bucket hat",

                img:
                    "Quizz/pho/utility_fit.jpg"
            },


            {
                type: "relaxed",

                label: "Breezy Maxi",

                desc:
                    "Cotton tiered sundress + woven market basket + sunnies",

                img:
                    "Quizz/pho/breezy_maxi.jpg"
            }

        ]
    },


    {
        title: "Outdoor Summer Wedding",

        context:
            "Warm vineyard ceremony. You want to celebrate without clashing or overheating.",

        options: [

            {
                type: "minimalist",

                label: "Monochrome Column",

                desc:
                    "Sleek pastel column dress + architectural earrings",

                img:
                    "Quizz/pho/monochrome_column.jpg"
            },


            {
                type: "classic",

                label: "Floral A-Line",

                desc:
                    "Subtle floral midi dress + low block heel + clutch",

                img:
                    "Quizz/pho/floral_a_line.jpg"
            },


            {
                type: "streetwear",

                label: "Chic Jumpsuit",

                desc:
                    "Tailored wide-leg jumpsuit with metallic belt and clutch",

                img:
                    "Quizz/pho/chic_jumpsuit.jpg"
            },


            {
                type: "relaxed",

                label: "Tiered Chiffon",

                desc:
                    "Soft draped wrap maxi dress + wedge espadrilles",

                img:
                    "Quizz/pho/tiered_chiffon.jpg"
            }

        ]
    },


    {
        title: "Gallery Opening / Creative Networking",

        context:
            "Evening cocktail event with curators and artists. Polished and individual.",

        options: [

            {
                type: "minimalist",

                label: "All-Black Geometry",

                desc:
                    "Wide-leg culottes + asymmetric top + sculptural jewelry",

                img:
                    "Quizz/pho/all_black_geometry.jpg"
            },


            {
                type: "classic",

                label: "Silk Blouse & Slacks",

                desc:
                    "Ivory silk button-down + high-rise wool trousers + pump",

                img:
                    "Quizz/pho/silk_blouse_and_slacks.jpg"
            },


            {
                type: "streetwear",

                label: "Blazer Dress + Boots",

                desc:
                    "Oversized tailored blazer worn as a dress + knee-high boots",

                img:
                    "Quizz/pho/blazer_dress_boots.jpg"
            },


            {
                type: "relaxed",

                label: "Draped Velvet / Satin",

                desc:
                    "Slip skirt + oversized chunky knit tucked casually",

                img:
                    "Quizz/pho/draped_velvet.jpg"
            }

        ]
    },


    {
        title: "Long-Haul Travel & Airport Look",

        context:
            "10-hour flight. Comfort is mandatory, but you still want to step off the plane looking put-together.",

        options: [

            {
                type: "minimalist",

                label: "Tailored Sweatpants & Trench",

                desc:
                    "Matching charcoal jersey set under a sharp structured trench",

                img:
                    "Quizz/pho/tailored_sweatpants_trench.jpg"
            },


            {
                type: "classic",

                label: "Cashmere Knit & Stretch Denim",

                desc:
                    "Soft crewneck sweater + dark stretch jeans + loafers",

                img:
                    "Quizz/pho/cashmere_knit_stretch_denim.jpg"
            },


            {
                type: "streetwear",

                label: "Oversized Hoodie & Track Pants",

                desc:
                    "Heavyweight boxy hoodie + sneakers + baseball cap",

                img:
                    "Quizz/pho/oversized_hoodie_track_pants.jpg"
            },


            {
                type: "relaxed",

                label: "Ribbed Lounge Set",

                desc:
                    "Wide-leg knit trousers + matching wrap top + slip-ons",

                img:
                    "Quizz/pho/ribbed_lounge_set.jpg"
            }

        ]
    },


    {
        title: "Sunday Brunch with Old Friends",

        context:
            "Lively outdoor patio brunch on a sunny afternoon.",

        options: [

            {
                type: "minimalist",

                label: "Linen Vest & Trousers",

                desc:
                    "Tailored linen vest worn as a top + matching wide-leg trousers",

                img:
                    "Quizz/pho/linenbags.webp"
            },


            {
                type: "classic",

                label: "Cardigan & Midi Skirt",

                desc:
                    "Fine-gauge cardigan with pearl buttons + pleated midi skirt",

                img:
                    "Quizz/pho/cardigan.webp"
            },


            {
                type: "streetwear",

                label: "Cropped Tee & Denim Midi",

                desc:
                    "Vintage baby tee + split-front denim skirt + platform sneakers",

                img:
                    "Quizz/pho/croppedtee.webp"
            },


            {
                type: "relaxed",

                label: "Boho Smocked Dress",

                desc:
                    "Easy printed smocked dress + woven crossbody bag",

                img:
                    "Quizz/pho/boho.webp"
            }

        ]
    },


    {
        title: "Important Business Presentation",

        context:
            "Executive boardroom meeting. You need authority, sharp lines, and focus.",

        options: [

            {
                type: "minimalist",

                label: "Modern Power Suit",

                desc:
                    "Monochrome slate gray suit + minimalist silk tank",

                img:
                    "Quizz/pho/modern_power_suit copy.jpg"
            },


            {
                type: "classic",

                label: "Navy Tailored Suit",

                desc:
                    "Classic tailored jacket + white collared shirt + leather pumps",

                img:
                    "Quizz/pho/navy_tailored_suit.jpg"
            },


            {
                type: "streetwear",

                label: "Deconstructed Blazer",

                desc:
                    "Oversized double-breasted jacket + cropped pants + modern loafers",

                img:
                    "Quizz/pho/deconstructedd_blazer.jpg"
            },


            {
                type: "relaxed",

                label: "Soft Draped Tailoring",

                desc:
                    "Fluid silk trousers + wrap blazer with soft belt",

                img:
                    "Quizz/pho/soft_draped_tailoring.jpg"
            }

        ]
    },


    {
        title: "Rainy Day Running Errands",

        context:
            "Gray skies and wet streets. Quick errands around the city.",

        options: [

            {
                type: "minimalist",

                label: "Clean Raincoat & Chelsea Boots",

                desc:
                    "Matte waterproof parka + black denim + sleek leather boots",

                img:
                    "Quizz/pho/clean_raincoat_and_chelsea_boots.jpg"
            },


            {
                type: "classic",

                label: "Heritage Trench & Umbrella",

                desc:
                    "Water-resistant beige trench + sweater + straight jeans",

                img:
                    "Quizz/pho/heritage_trench_and_umbrella.jpg"
            },


            {
                type: "streetwear",

                label: "Technical Shell & Chunky Boots",

                desc:
                    "Gore-Tex utility jacket + fleece + lug-sole boots",

                img:
                    "Quizz/pho/technical_shell_and_chunky_boots.jpg"
            },


            {
                type: "relaxed",

                label: "Cozy Knit & Duster",

                desc:
                    "Thick knit sweater + soft waterproof cape + comfortable boots",

                img:
                    "Quizz/pho/cozy_knit_and_duster.jpg"
            }

        ]
    },


    {
        title: "Holiday Resort Evening",

        context:
            "Sunset cocktails on a warm coastal getaway.",

        options: [

            {
                type: "minimalist",

                label: "Backless White Column",

                desc:
                    "Sculptural backless halter dress + leather flat sandals",

                img:
                    "Quizz/pho/backless_white_column.jpg"
            },


            {
                type: "classic",

                label: "Linen Shirt & Gold Jewels",

                desc:
                    "Oversized crisp linen shirt + white tailored shorts + fine gold",

                img:
                    "Quizz/pho/linen_shirt_and_gold_jewels.jpg"
            },


            {
                type: "streetwear",

                label: "Crochet Set & Slides",

                desc:
                    "Geometric knit matching top and skirt + bold sunglasses",

                img:
                    "Quizz/pho/crochet_set_and_slides.jpg"
            },


            {
                type: "relaxed",

                label: "Flowing Silk Caftan",

                desc:
                    "Airy silk caftan in terracotta + artisanal woven bag",

                img:
                    "Quizz/pho/flowing_silk_caften.jpg"
            }

        ]
    }

];



/* =========================================================
   STYLE PROFILES
========================================================= */

const styleProfiles = {


    minimalist: {

        title:
            "The Modern Minimalist",

        icon:
            "◻️",

        desc:
            "You style yourself with intention. You prefer clean silhouettes, refined details, and pieces that look effortlessly polished rather than overly decorated.",

        personality:
            "You are a refined and intentional dresser.",

        personalityDesc:
            "You naturally edit your outfits instead of adding more. Your confidence comes from strong proportions, quality pieces, and a clean overall appearance.",

        signature:
            "Clean tailoring, monochrome outfits, sculptural accessories, sleek footwear, and simple pieces that make a quiet statement.",

        traits: [

            "You prefer clean and structured silhouettes",

            "You naturally gravitate toward neutral and monochrome palettes",

            "You value quality and simplicity over excessive decoration",

            "You make polished outfits look effortless"

        ]

    },


    classic: {

        title:
            "The Timeless Stylist",

        icon:
            "🏛️",

        desc:
            "Your fashion choices show a strong appreciation for elegance, balance, and pieces that never really go out of style.",

        personality:
            "You are a polished and timeless dresser.",

        personalityDesc:
            "You understand that great style does not need to follow every trend. You build outfits around pieces that feel sophisticated, reliable, and effortlessly put together.",

        signature:
            "Tailored blazers, elegant dresses, refined knitwear, premium denim, classic footwear, and subtle jewellery.",

        traits: [

            "You prefer timeless pieces over short-lived trends",

            "You naturally choose polished and balanced outfits",

            "You appreciate tailoring and refined fabrics",

            "Your wardrobe has an elegant, sophisticated feeling"

        ]

    },


    streetwear: {

        title:
            "The Urban Trendsetter",

        icon:
            "⚡",

        desc:
            "You use fashion as a form of self-expression. You are comfortable experimenting with proportions, layers, statement pieces, and unexpected combinations.",

        personality:
            "You are a bold and expressive dresser.",

        personalityDesc:
            "You do not simply wear clothes — you use them to communicate your personality. You are willing to experiment and make an outfit feel distinctly yours.",

        signature:
            "Oversized silhouettes, statement outerwear, chunky footwear, bold accessories, unexpected layers, and contemporary street influences.",

        traits: [

            "You enjoy experimenting with silhouettes and proportions",

            "You are comfortable making a statement",

            "You mix casual and fashion-forward pieces",

            "You treat clothing as a form of personal expression"

        ]

    },


    relaxed: {

        title:
            "The Effortless Romantic",

        icon:
            "✨",

        desc:
            "Your style feels natural, comfortable, and softly feminine. You prefer pieces that move with you while still looking thoughtfully styled.",

        personality:
            "You are an effortless and comfort-conscious dresser.",

        personalityDesc:
            "You believe looking stylish should never mean feeling uncomfortable. Your outfits often have a relaxed quality, but there is always a deliberate sense of softness and harmony.",

        signature:
            "Flowing silhouettes, soft knits, breathable fabrics, earthy colours, relaxed dresses, woven accessories, and understated footwear.",

        traits: [

            "You prioritise comfort without sacrificing style",

            "You are drawn to soft and flowing silhouettes",

            "You appreciate natural textures and warm colours",

            "Your outfits feel relaxed but thoughtfully put together"

        ]

    }

};



/* =========================================================
   VARIABLES
========================================================= */

let currentQuizType = "scenario";

let activeQuestions = [];

let currentQuestionIndex = 0;

let userAnswers = [];



/* =========================================================
   SHUFFLE
========================================================= */

function shuffleArray(array) {

    const arr =
        JSON.parse(
            JSON.stringify(array)
        );


    for (
        let i = arr.length - 1;
        i > 0;
        i--
    ) {

        const j =
            Math.floor(
                Math.random() *
                (i + 1)
            );


        [
            arr[i],
            arr[j]
        ] =
        [
            arr[j],
            arr[i]
        ];

    }


    return arr;

}

/* =========================================================
   GET RANDOM TEN QUESTIONS
========================================================= */

function getRandomTenQuestions(pool) {

    const shuffled =
        shuffleArray(pool);

    // Slice 10 items instead of 5
    return shuffled.slice(0, 10);

}


/* =========================================================
   START QUIZ
========================================================= */

function startQuiz() {

    currentQuizType =
        "scenario";


    currentQuestionIndex =
        0;


    userAnswers = [];


    // Pass 10 questions to activeQuestions
    activeQuestions =
        getRandomTenQuestions(
            scenarioQuestionsPool
        );


    const quizScreen =
        document.getElementById(
            "quiz-screen"
        );


    if (quizScreen) {

        showScreen(
            quizScreen
        );


        loadQuestion(0);

    }

}


/* =========================================================
   LOAD QUESTION
========================================================= */

function loadQuestion(index) {

    const qData =
        activeQuestions[index];


    const total =
        activeQuestions.length;


    if (!qData) {
        return;
    }


    /* -----------------------------------------
       PROGRESS
    ----------------------------------------- */

    const pct =
        Math.round(
            ((index + 1) /
            total) *
            100
        );


    document.getElementById(
        "question-tracker"
    ).textContent =
        `Question ${index + 1} of ${total}`;


    document.getElementById(
        "progress-percentage"
    ).textContent =
        `${pct}%`;


    document.getElementById(
        "progress-bar-fill"
    ).style.width =
        `${pct}%`;


    /* -----------------------------------------
       SCENARIO
    ----------------------------------------- */

    document.getElementById(
        "scenario-title"
    ).textContent =
        qData.title;


    document.getElementById(
        "scenario-text"
    ).textContent =
        qData.context || "";


    /* -----------------------------------------
       OPTIONS
    ----------------------------------------- */

    const optionsGrid =
        document.getElementById(
            "options-grid"
        );


    optionsGrid.innerHTML = "";


    qData.options.forEach(
        (opt, idx) => {

            const card =
                document.createElement(
                    "div"
                );


            card.className =
                "option-card";


            card.setAttribute(
                "tabindex",
                "0"
            );


            card.setAttribute(
                "role",
                "button"
            );


            card.setAttribute(
                "aria-label",
                `${opt.label}: ${opt.desc}`
            );


            /* Restore selected answer */

            if (
                userAnswers[index] === idx
            ) {

                card.classList.add(
                    "selected"
                );

            }


            card.innerHTML = `

                <img
                    src="${opt.img}"
                    alt="${opt.label}"
                    loading="lazy"
                    onerror="this.style.display='none';"
                >

                <div class="overlay">

                    <h3>
                        ${opt.label}
                    </h3>

                    <p>
                        ${opt.desc}
                    </p>

                </div>

            `;


            /* Click */

            card.addEventListener(
                "click",
                () => {

                    handleOptionClick(
                        idx
                    );

                }
            );


            /* Keyboard */

            card.addEventListener(
                "keydown",
                (event) => {

                    if (
                        event.key === "Enter" ||
                        event.key === " "
                    ) {

                        event.preventDefault();


                        handleOptionClick(
                            idx
                        );

                    }

                }
            );


            optionsGrid.appendChild(
                card
            );

        }
    );


    /* -----------------------------------------
       PREVIOUS BUTTON
    ----------------------------------------- */

    const prevBtn =
        document.getElementById(
            "prev-btn"
        );


    prevBtn.style.visibility =
        index > 0
            ? "visible"
            : "hidden";

}



/* =========================================================
   HANDLE OPTION CLICK
========================================================= */

function handleOptionClick(selectedIdx) {

    userAnswers[
        currentQuestionIndex
    ] = selectedIdx;


    if (
        currentQuestionIndex <
        activeQuestions.length - 1
    ) {

        currentQuestionIndex++;


        loadQuestion(
            currentQuestionIndex
        );


        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    } else {

        finishQuiz();

    }

}



/* =========================================================
   FINISH QUIZ
========================================================= */

function finishQuiz() {

    const allAnswered =
        activeQuestions.every(
            (question, index) =>
                userAnswers[index] !== undefined
        );


    if (!allAnswered) {

        return;

    }


    document.getElementById(
        "progress-percentage"
    ).textContent =
        "100%";


    document.getElementById(
        "progress-bar-fill"
    ).style.width =
        "100%";


    renderScenarioResults();


    const resultScreen =
        document.getElementById(
            "scenario-result-screen"
        );


    showScreen(
        resultScreen
    );


    window.scrollTo({

        top: 0,

        behavior: "smooth"

    });

}



/* =========================================================
   FIND DOMINANT STYLE
========================================================= */

function getDominantStyle() {

    const counts = {

        minimalist: 0,

        classic: 0,

        streetwear: 0,

        relaxed: 0

    };


    activeQuestions.forEach(
        (question, index) => {

            const answerIndex =
                userAnswers[index];


            if (
                answerIndex === undefined
            ) {

                return;

            }


            const selectedOption =
                question.options[
                    answerIndex
                ];


            if (
                selectedOption &&
                selectedOption.type
            ) {

                counts[
                    selectedOption.type
                ]++;

            }

        }
    );


    let dominantType =
        "relaxed";


    let highestScore =
        -1;


    Object.entries(counts).forEach(
        ([type, score]) => {

            if (
                score >
                highestScore
            ) {

                highestScore =
                    score;

                dominantType =
                    type;

            }

        }
    );


    return {

        type:
            dominantType,

        score:
            highestScore,

        counts:
            counts

    };

}



/* =========================================================
   RENDER RESULTS
========================================================= */

function renderScenarioResults() {

    const result =
        getDominantStyle();


    const profile =
        styleProfiles[
            result.type
        ];


    if (!profile) {

        return;

    }


    document.getElementById(
        "res-icon"
    ).textContent =
        profile.icon;


    document.getElementById(
        "res-title"
    ).textContent =
        profile.title;


    document.getElementById(
        "res-desc"
    ).textContent =
        profile.desc;


    document.getElementById(
        "res-personality"
    ).textContent =
        profile.personality;


    document.getElementById(
        "res-personality-desc"
    ).textContent =
        profile.personalityDesc;


    document.getElementById(
        "res-signature"
    ).textContent =
        profile.signature;


    document.getElementById(
        "res-traits"
    ).innerHTML =
        profile.traits
            .map(
                trait =>
                    `<li>${trait}</li>`
            )
            .join("");


    renderScenarioSummary();

}



/* =========================================================
   SCENARIO SUMMARY
========================================================= */

function renderScenarioSummary() {

    const container =
        document.getElementById(
            "scenario-summary-list"
        );


    if (!container) {

        return;

    }


    container.innerHTML = "";


    activeQuestions.forEach(
        (q, idx) => {

            const answerIdx =
                userAnswers[idx];


            if (
                answerIdx === undefined
            ) {

                return;

            }


            const selectedOption =
                q.options[
                    answerIdx
                ];


            if (!selectedOption) {

                return;

            }


            const item =
                document.createElement(
                    "div"
                );


            item.className =
                "summary-item";


            item.innerHTML = `

                <img
                    class="summary-thumb"
                    src="${selectedOption.img}"
                    alt="${selectedOption.label}"
                    loading="lazy"
                    onerror="this.style.display='none';"
                >

                <div class="summary-content">

                    <div class="summary-scenario">
                        ${q.title}
                    </div>

                    <div class="summary-choice">
                        ${selectedOption.label}
                    </div>

                    <div class="summary-desc">
                        ${selectedOption.desc}
                    </div>

                </div>

            `;


            container.appendChild(
                item
            );

        }
    );

}



/* =========================================================
   SCREEN SWITCHING
========================================================= */

function showScreen(screenEl) {

    document
        .querySelectorAll(".screen")
        .forEach(
            screen => {

                screen.classList.remove(
                    "active"
                );

            }
        );


    if (screenEl) {

        screenEl.classList.add(
            "active"
        );

    }

}



/* =========================================================
   EVENT LISTENERS
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    () => {


        /* Start quiz */

        startQuiz();



        /* -----------------------------------------
           PREVIOUS
        ----------------------------------------- */

        document
            .getElementById(
                "prev-btn"
            )
            .addEventListener(
                "click",
                () => {

                    if (
                        currentQuestionIndex > 0
                    ) {

                        currentQuestionIndex--;


                        loadQuestion(
                            currentQuestionIndex
                        );


                        window.scrollTo({

                            top: 0,

                            behavior: "smooth"

                        });

                    }

                }
            );



        /* -----------------------------------------
           BACK TO HOME
        ----------------------------------------- */

        document
            .getElementById(
                "back-to-home"
            )
            .addEventListener(
                "click",
                () => {

                    window.location.href =
                        "index.php";

                }
            );



        /* -----------------------------------------
           RETAKE
        ----------------------------------------- */

        document
            .getElementById(
                "retake-btn"
            )
            .addEventListener(
                "click",
                () => {

                    startQuiz();


                    window.scrollTo({

                        top: 0,

                        behavior: "smooth"

                    });

                }
            );



        /* -----------------------------------------
           HOME
        ----------------------------------------- */

        document
            .getElementById(
                "home-btn"
            )
            .addEventListener(
                "click",
                () => {

                    window.location.href =
                        "index.php";

                }
            );

    }
);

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


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>
<?php include 'footer.php'; ?>

</body>
</html>
