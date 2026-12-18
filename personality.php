<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Siloura — Personality Quiz</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Forma Global Navbar -->
    <link rel="stylesheet" href="nav.css">

    <!-- Personality Quiz CSS -->
    <link rel="stylesheet" href="Quizz/style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        /* =========================================================
           FORMA PERSONALITY QUIZ
           Fully Responsive Fluid Design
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


        body {
            margin: 0;
            background: var(--quiz-bg);
            color: var(--quiz-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }


        /* =========================================================
           MAIN CONTAINER
        ========================================================= */

        .main-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px 20px 45px;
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
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 0;
            cursor: pointer;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
        }


        .nav-back-btn:hover {
            color: var(--quiz-pink);
        }


        .back-arrow {
            margin-right: 6px;
            font-size: 1.1rem;
            line-height: 1;
        }


        /* =========================================================
           INTRO
        ========================================================= */

        .quiz-intro {
            max-width: 780px;
            margin: 0 auto 25px;
            text-align: center;
        }


        .meta-tag-label {
            display: inline-block;
            color: var(--quiz-pink);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }


        .quiz-title {
            margin: 0 0 10px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.7rem);
            line-height: 1.2;
            font-weight: 600;
            color: var(--quiz-text);
        }


        .quiz-intro-text {
            max-width: 650px;
            margin: 0 auto;
            color: var(--quiz-muted);
            font-size: clamp(0.85rem, 1.5vw, 0.92rem);
            line-height: 1.55;
        }


        /* =========================================================
           PROGRESS
        ========================================================= */

        .progress-container {
            max-width: 1150px;
            margin: 0 auto 25px;
        }


        .meta-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            color: var(--quiz-muted);
            font-size: 0.75rem;
            font-weight: 600;
        }


        .progress-bar-bg {
            width: 100%;
            height: 6px;
            background: #eadfe2;
            border-radius: 50px;
            overflow: hidden;
        }


        .progress-bar-fill {
            height: 100%;
            width: 0;
            background: var(--quiz-pink);
            border-radius: 50px;
            transition: width 0.3s ease;
        }


        /* =========================================================
           QUESTION HEADER
        ========================================================= */

        .question-header {
            max-width: 1050px;
            margin: 0 auto 20px;
            text-align: center;
        }


        .question-kicker {
            display: block;
            margin-bottom: 6px;
            color: var(--quiz-pink);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.4px;
        }


        .question-heading {
            margin: 0 auto 6px;
            max-width: 950px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.3rem, 2.5vw, 1.8rem);
            line-height: 1.25;
            font-weight: 600;
            color: var(--quiz-text);
        }


        .question-hint {
            margin: 0;
            color: var(--quiz-muted);
            font-size: 0.8rem;
            line-height: 1.4;
        }


        /* =========================================================
           OPTIONS GRID & CARDS
        ========================================================= */

        .options-grid {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }


        .option-card {
            position: relative;
            min-width: 0;
            aspect-ratio: 0.78;
            overflow: hidden;
            border-radius: 16px;
            background: var(--quiz-card);
            border: 1px solid var(--quiz-border);
            cursor: pointer;
            box-shadow: 0 7px 20px rgba(90, 55, 65, 0.06);
            transition:
                transform 0.22s ease,
                box-shadow 0.22s ease,
                border-color 0.22s ease;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }


        .option-card:hover {
            transform: translateY(-3px);
            border-color: rgba(232, 83, 122, 0.45);
            box-shadow: 0 11px 25px rgba(90, 55, 65, 0.11);
        }


        .option-card.selected {
            border: 2.5px solid var(--quiz-pink);
            box-shadow: 0 10px 25px rgba(232, 83, 122, 0.22);
        }


        .option-card img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center;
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
                    rgba(15, 10, 12, 0.92) 0%,
                    rgba(15, 10, 12, 0.65) 45%,
                    rgba(15, 10, 12, 0.15) 75%,
                    transparent 100%
                );
            pointer-events: none;
            z-index: 1;
        }


        .overlay {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 16px 14px;
            color: #ffffff;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }


        .overlay h3 {
            margin: 0 0 5px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(0.95rem, 1.2vw, 1.1rem);
            line-height: 1.25;
            font-weight: 600;
            color: #ffffff;
            text-shadow: 0 1px 3px rgba(0,0,0,0.4);
        }


        .overlay p {
            margin: 0;
            font-size: clamp(0.72rem, 0.9vw, 0.82rem);
            line-height: 1.35;
            color: rgba(255, 255, 255, 0.92);
            text-shadow: 0 1px 2px rgba(0,0,0,0.4);
        }


        /* =========================================================
           BOTTOM NAVIGATION
        ========================================================= */

        .bottom-navigation {
            max-width: 1280px;
            margin: 20px auto 0;
            display: flex;
            justify-content: flex-start;
        }


        .btn-secondary {
            border: 1px solid var(--quiz-border);
            background: #ffffff;
            color: var(--quiz-text);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }


        .btn-secondary:hover {
            color: var(--quiz-pink);
            border-color: rgba(232, 83, 122, 0.35);
            background: #fff8fa;
        }


        /* =========================================================
           RESULT SCREEN
        ========================================================= */

        .results-header {
            max-width: 760px;
            margin: 10px auto 25px;
            text-align: center;
        }


        .sparkle-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #ffffff;
            border: 1px dashed rgba(232, 83, 122, 0.35);
            font-size: 1.8rem;
            box-shadow: 0 8px 22px rgba(90, 55, 65, 0.06);
        }


        .result-title {
            margin: 0 0 10px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            line-height: 1.15;
            color: var(--quiz-text);
        }


        .result-subtitle {
            max-width: 650px;
            margin: 0 auto;
            color: var(--quiz-muted);
            font-size: clamp(0.82rem, 1.2vw, 0.92rem);
            line-height: 1.6;
        }


        /* =========================================================
           RESULT CARDS
        ========================================================= */

        .results-cards-grid {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }


        .result-card {
            background: #ffffff;
            border: 1px solid var(--quiz-border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 25px rgba(90, 55, 65, 0.05);
        }


        .card-label {
            display: block;
            margin-bottom: 12px;
            color: var(--quiz-pink);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.3px;
        }


        .traits-list {
            margin: 0;
            padding-left: 18px;
            color: var(--quiz-muted);
            font-size: 0.85rem;
            line-height: 1.7;
        }


        .wardrobe-text {
            margin: 0;
            color: var(--quiz-muted);
            font-size: 0.85rem;
            line-height: 1.65;
        }


        /* =========================================================
           RESULT BUTTONS
        ========================================================= */

        .results-actions {
            max-width: 1000px;
            margin: 24px auto 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }


        .results-actions .btn-secondary,
        .results-actions .btn-primary {
            padding: 12px 22px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 600;
        }


        .btn-primary {
            border: none;
            background: var(--quiz-pink);
            color: #ffffff !important;
            cursor: pointer;
            box-shadow: 0 5px 16px rgba(232, 83, 122, 0.25);
            transition: all 0.2s ease;
        }


        .btn-primary:hover {
            background: var(--quiz-pink-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(232, 83, 122, 0.32);
        }


        /* =========================================================
           RESPONSIVE BREAKPOINTS
        ========================================================= */

        /* Desktop & Large Tablet (1024px - 1200px) */
        @media (max-width: 1200px) {
            .options-grid {
                gap: 14px;
            }
        }

        /* Medium Tablet (768px - 1024px) */
        @media (max-width: 1024px) {
            .main-container {
                padding: 20px 20px 40px;
            }

            .options-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .option-card {
                aspect-ratio: 1.05;
            }

            .overlay {
                padding: 14px 12px;
            }
        }

        /* Small Tablet & Mobile Landscape (576px - 768px) */
        @media (max-width: 768px) {
            .main-container {
                padding: 16px 16px 35px;
            }

            .options-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .option-card {
                aspect-ratio: 0.95;
            }

            .results-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Mobile Devices (<576px) */
        @media (max-width: 576px) {
            .main-container {
                padding: 12px 12px 30px;
            }

            .quiz-intro {
                margin-bottom: 18px;
            }

            .progress-container {
                margin-bottom: 18px;
            }

            .question-header {
                margin-bottom: 16px;
            }

            .options-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .option-card {
                aspect-ratio: 1.35;
                border-radius: 14px;
            }

            .overlay {
                padding: 14px 12px;
            }

            .overlay h3 {
                font-size: 1.05rem;
                margin-bottom: 4px;
            }

            .overlay p {
                font-size: 0.8rem;
                line-height: 1.4;
            }

            .results-actions {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }

            .results-actions button {
                width: 100%;
                text-align: center;
                justify-content: center;
            }

            .bottom-navigation {
                justify-content: center;
                width: 100%;
            }

            .btn-secondary {
                width: 100%;
                text-align: center;
            }
        }

        /* Extra Small Mobile (<380px) */
        @media (max-width: 380px) {
            .option-card {
                aspect-ratio: 1.2;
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

    <section id="quiz-screen" class="screen active">


        <!-- BACK -->

        <div class="top-navigation">

            <button
                id="back-to-home"
                class="nav-back-btn"
                type="button"
            >
                <span class="back-arrow">←</span>
                <span>Back to Home</span>
            </button>

        </div>


        <!-- INTRO -->

        <div class="quiz-intro">

            <span class="meta-tag-label">
                FORMA PERSONALITY QUIZ
            </span>

            <h1 class="quiz-title">
                Discover Your Style Personality
            </h1>

            <p class="quiz-intro-text">
                Choose the look that feels most like you.
                There are no right or wrong answers — simply follow
                your instinct and let your personal style speak for itself.
            </p>

        </div>


        <!-- PROGRESS -->

        <div class="progress-container">

            <div class="meta-info">

                <span id="question-tracker">
                    Question 1 of 10
                </span>

                <span id="progress-percentage">
                    0%
                </span>

            </div>

            <div class="progress-bar-bg">

                <div
                    id="progress-bar-fill"
                    class="progress-bar-fill"
                ></div>

            </div>

        </div>


        <!-- QUESTION -->

        <div class="question-header">

            <span class="question-kicker">
                YOUR CHOICE
            </span>

            <h2
                id="question-title"
                class="question-heading"
            >
                Loading question...
            </h2>

            <p class="question-hint">
                Choose the option that feels most like you.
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
        id="result-screen"
        class="screen"
    >

        <div class="results-header">

            <div
                class="sparkle-icon"
                id="result-icon"
            >
                ✨
            </div>

            <span class="meta-tag-label">
                YOUR PERSONALITY
            </span>

            <h1
                class="result-title"
                id="result-title"
            >
                The Intentional Thinker
            </h1>

            <p
                class="result-subtitle"
                id="result-description"
            ></p>

        </div>


        <div class="results-cards-grid">


            <!-- PERSONALITY TRAITS -->

            <div class="result-card">

                <span class="card-label">
                    YOUR PERSONALITY TRAITS
                </span>

                <ul
                    class="traits-list"
                    id="result-traits"
                ></ul>

            </div>


            <!-- APPROACH TO LIFE -->

            <div class="result-card">

                <span class="card-label">
                    YOUR APPROACH TO LIFE
                </span>

                <p
                    class="wardrobe-text"
                    id="result-life"
                ></p>

            </div>

        </div>


        <div class="results-actions">

            <button
                id="retake-btn"
                class="btn-secondary"
                type="button"
            >
                Retake Quiz
            </button>

            <button
                id="scenario-btn"
                class="btn-primary"
                type="button"
            >
                Discover Your Fashion Persona
                <span>→</span>
            </button>

        </div>

    </section>

</main>


<script>

/* =========================================================
   PERSONALITY QUESTIONS (10 QUESTIONS)
========================================================= */

const personalityQuestions = [

    {
        title: "You’re heading out for a morning coffee. Which look would you wear?",

        options: [

            {
                type: "intentional",
                label: "Clean Minimalist",
                desc: "Structured monochrome tee + tailored linen trousers",
                img: "Quizz/photo/structured monochrome tee + tailored linen trousers_files.jpg"
            },

            {
                type: "traditional",
                label: "Timeless Classic",
                desc: "Striped boatneck knit + classic straight-leg denim",
                img: "Quizz/photo/striped boatneck knit + classic straight-leg denim.jpg"
            },

            {
                type: "expressive",
                label: "Urban Edge",
                desc: "Graphic boxy tee + cargo pants + retro sneakers",
                img: "Quizz/photo/graphic boxy tee + cargo pants + retro sneaker.jpg"
            },

            {
                type: "free_spirit",
                label: "Relaxed Luxe",
                desc: "Oversized knit cardigan + silk pull-on pants",
                img: "Quizz/photo/oversize knit cardigan + silk pull-on pants.jpg"
            }

        ]
    },


    {
        title: "You only have five minutes to get dressed. Which outfit would you reach for?",

        options: [

            {
                type: "intentional",
                label: "Architectural Shift",
                desc: "Crisp oversized white shirt dress + clean mules",
                img: "Quizz/photo/crisp oversized white skirt dress + clean mules.jpg"
            },

            {
                type: "traditional",
                label: "Fitted Blazer & Jeans",
                desc: "Navy structured blazer + white crew tee + loafers",
                img: "Quizz/photo/Navy structured blazer + white crew tee + loafers.jpg"
            },

            {
                type: "expressive",
                label: "Sporty Statement",
                desc: "Hoodie under leather jacket + chunky boots",
                img: "Quizz/photo/hoodie under leather jacket + chunky boots.jpg"
            },

            {
                type: "free_spirit",
                label: "Linen Co-ord",
                desc: "Breezy matching monochrome lounge set",
                img: "Quizz/photo/breezy matching monochrome lounge set.jpg"
            }

        ]
    },


    {
        title: "Which colour palette feels most like your wardrobe?",

        options: [

            {
                type: "intentional",
                label: "Monochrome & Slate",
                desc: "Pure black, optic white, slate gray, and concrete",
                img: "Quizz/photo/PureBlackOpticWhite.webp"
            },

            {
                type: "traditional",
                label: "Heritage Neutrals",
                desc: "Navy, camel, crisp ivory, and houndstooth",
                img: "Quizz/photo/Navy,camel,crisp_ivory.jpg"
            },

            {
                type: "expressive",
                label: "High Contrast",
                desc: "Vibrant accent tones, metallics, and dark denim",
                img: "Quizz/photo/Vibrant accent tones.webp"
            },

            {
                type: "free_spirit",
                label: "Earthy & Warm",
                desc: "Oatmeal, olive, terracotta, and washed linen",
                img: "Quizz/photo/Oatmeal,olive,terracotta.jpg"
            }

        ]
    },


    {
        title: "Which outerwear piece feels most like your style?",

        options: [

            {
                type: "intentional",
                label: "Collarless Long Coat",
                desc: "Sleek straight lines with zero unnecessary hardware",
                img: "Quizz/photo/collarless long coat.jpg"
            },

            {
                type: "traditional",
                label: "Double-Breasted Trench",
                desc: "Classic belted trench coat in refined beige",
                img: "Quizz/photo/double -breasted trench.jpg"
            },

            {
                type: "expressive",
                label: "Vintage Bomber / Puffer",
                desc: "Oversized utility silhouette with industrial details",
                img: "Quizz/photo/vintage bomber.jpg"
            },

            {
                type: "free_spirit",
                label: "Draped Wool Cardigan",
                desc: "Unstructured wrap coat that feels like a soft blanket",
                img: "Quizz/photo/Draped wool cardigan.jpg"
            }

        ]
    },


    {
        title: "Which shoes would you happily wear every day?",

        options: [

            {
                type: "intentional",
                label: "Pointed Leather Mules",
                desc: "Sculptural, clean, and modern",
                img: "Quizz/photo/pointed leather mules.jpg"
            },

            {
                type: "traditional",
                label: "Penny Loafers / Ballet Flats",
                desc: "Heritage leather with timeless charm",
                img: "Quizz/photo/penny loafers.jpg"
            },

            {
                type: "expressive",
                label: "Chunky Platform Sneakers",
                desc: "Technical sole, bold and functional",
                img: "Quizz/photo/chunky platform sneakers.jpg"
            },

            {
                type: "free_spirit",
                label: "Soft Suede Slides / Chelsea Boots",
                desc: "Lived-in comfort with effortless polish",
                img: "Quizz/photo/soft suede slides-chelsea boots.jpg"
            }

        ]
    },


    {
        title: "You’re meeting friends for dinner. Which look would you choose?",

        options: [

            {
                type: "intentional",
                label: "Silk Slip & Sculptural Ring",
                desc: "One fluid black piece with restraint",
                img: "Quizz/photo/silk slip & sculptural ring.jpg"
            },

            {
                type: "traditional",
                label: "Fitted Knit + Tailored Trousers",
                desc: "Fitted mock-neck, pleated pants, and gold hoops",
                img: "Quizz/photo/fitted knit + tailored trousers.jpg"
            },

            {
                type: "expressive",
                label: "Statement Denim + Heels",
                desc: "Deconstructed jacket with sleek strappy heels",
                img: "Quizz/photo/statement denim + heels.jpg"
            },

            {
                type: "free_spirit",
                label: "Flowy Tiered Maxi",
                desc: "Effortless printed silk dress with low stacked boots",
                img: "Quizz/photo/flowy tieredcmaxi.jpg"
            }

        ]
    },


    {
        title: "How do you like to style your accessories?",

        options: [

            {
                type: "intentional",
                label: "Single Gold Wire / Bare",
                desc: "Subtle elegance with maximum impact",
                img: "Quizz/photo/single gold wire-bare.jpg"
            },

            {
                type: "traditional",
                label: "Pearls & Leather Watch",
                desc: "Heritage heirlooms that never date",
                img: "Quizz/photo/pearls & leather watch.jpg"
            },

            {
                type: "expressive",
                label: "Chunky Chains & Sunglasses",
                desc: "Heavy metallic hardware and bold frames",
                img: "Quizz/photo/chunky chains & sunglesses.jpg"
            },

            {
                type: "free_spirit",
                label: "Woven Tote & Silk Scarf",
                desc: "Natural textures and artisanal charm",
                img: "Quizz/photo/woven tote & silk scarf.jpg"
            }

        ]
    },


    {
        title: "Which fabrics do you naturally gravitate towards?",

        options: [

            {
                type: "intentional",
                label: "Structured Poplin & Crepe",
                desc: "Smooth, crisp, and holds clean form",
                img: "Quizz/photo/structured poplin & crepe.jpg"
            },

            {
                type: "traditional",
                label: "Pure Silk & Merino Wool",
                desc: "Durable, high-grade heritage weaving",
                img: "Quizz/photo/pure silk & merino wool.jpg"
            },

            {
                type: "expressive",
                label: "Heavyweight Cotton & Leather",
                desc: "Raw denim, sturdy canvas, and vegan leather",
                img: "Quizz/photo/heavyweight cotton & leather.jpg"
            },

            {
                type: "free_spirit",
                label: "Cashmere & Raw Linen",
                desc: "Soft, breathable, and gracefully draped",
                img: "Quizz/photo/cashmere & raw linen.jpg"
            }

        ]
    },


    {
        title: "Which statement best describes your fashion philosophy?",

        options: [

            {
                type: "intentional",
                label: "Fewer, Better Things",
                desc: "Eliminate clutter, celebrate purity",
                img: "Quizz/photo/Fewer, Better things.jpg"
            },

            {
                type: "traditional",
                label: "Elegance is Timeless",
                desc: "Trends come and go; true cut remains",
                img: "Quizz/photo/Elegant is timeless.jpg"
            },

            {
                type: "expressive",
                label: "Self Expression Always",
                desc: "Fashion is your personal voice",
                img: "Quizz/photo/Self expression always.jpg"
            },

            {
                type: "free_spirit",
                label: "Comfort is Luxury",
                desc: "If you cannot move freely, it is not chic",
                img: "Quizz/photo/Comfort is luxury.jpg"
            }

        ]
    },


    {
        title: "Which city best matches the way you would love to dress?",

        options: [

            {
                type: "intentional",
                label: "Tokyo / Stockholm",
                desc: "Modern proportions and architectural tailoring",
                img: "Quizz/photo/Tokyo-stockholm.jpg"
            },

            {
                type: "traditional",
                label: "Paris / London",
                desc: "Trench coats, neat blazers, and timeless streets",
                img: "Quizz/photo/Paris and London.jpg"
            },

            {
                type: "expressive",
                label: "New York / Seoul",
                desc: "Bold layered silhouettes and culture-forward edge",
                img: "Quizz/photo/Newyork and Soeul.png"
            },

            {
                type: "free_spirit",
                label: "Copenhagen / Amalfi",
                desc: "Effortless flowing linens and cozy oversized knits",
                img: "Quizz/photo/Copenhagen and Amalfi.jpg"
            }

        ]
    }

];


/* =========================================================
   PERSONALITY PROFILES
========================================================= */

const personalityProfiles = {

    intentional: {

        title: "The Intentional Thinker",

        icon: "◻️",

        description:
            "You are thoughtful, deliberate, and highly aware of your surroundings. You rarely choose something simply because everyone else is doing it. You prefer to understand what works, remove unnecessary distractions, and make choices that feel purposeful.",

        traits: [
            "Thoughtful and observant",
            "Independent decision-maker",
            "Values quality over quantity",
            "Calm, organised, and purposeful"
        ],

        life:
            "You tend to think before you act. You appreciate simplicity because it gives you space to focus on what genuinely matters. Rather than constantly chasing something new, you prefer making a few meaningful choices and doing them well."

    },


    traditional: {

        title: "The Grounded Classic",

        icon: "🏛️",

        description:
            "You are dependable, composed, and grounded. You appreciate things that have proven their value over time and tend to trust consistency more than temporary excitement.",

        traits: [
            "Reliable and dependable",
            "Emotionally grounded",
            "Appreciates tradition and stability",
            "Naturally polished and composed"
        ],

        life:
            "You like having a sense of familiarity and structure around you. You do not necessarily need to follow every new trend or idea. Once you find something that genuinely works for you, you are comfortable staying loyal to it."

    },


    expressive: {

        title: "The Bold Individual",

        icon: "⚡",

        description:
            "You are expressive, confident, and naturally curious. You enjoy experimenting, standing apart from the crowd, and letting your personality be visible rather than hiding behind convention.",

        traits: [
            "Confident and expressive",
            "Creative and adventurous",
            "Comfortable taking risks",
            "Enjoys individuality and self-expression"
        ],

        life:
            "You are unlikely to feel satisfied living according to someone else's expectations. You enjoy trying different things, discovering what feels authentic, and allowing your personality to influence the choices you make."

    },


    free_spirit: {

        title: "The Free Spirit",

        icon: "✨",

        description:
            "You are warm, intuitive, and freedom-loving. You value experiences, comfort, emotional connection, and authenticity more than rigid rules or expectations.",

        traits: [
            "Warm and emotionally intuitive",
            "Values freedom and comfort",
            "Naturally adaptable",
            "Authentic and easy-going"
        ],

        life:
            "You prefer going with the flow rather than forcing everything into a strict plan. You value how something feels just as much as how it looks, and you tend to seek environments where you can be comfortable being yourself."

    }

};


/* =========================================================
   QUIZ VARIABLES
========================================================= */

let questions = [];

let currentQuestion = 0;

let answers = [];


/* =========================================================
   SHUFFLE
========================================================= */

function shuffleArray(array) {

    const copy = [...array];

    for (let i = copy.length - 1; i > 0; i--) {

        const j =
            Math.floor(
                Math.random() * (i + 1)
            );

        [
            copy[i],
            copy[j]
        ] = [
            copy[j],
            copy[i]
        ];

    }

    return copy;
}


/* =========================================================
   START QUIZ
========================================================= */

function startQuiz() {

    questions =
        shuffleArray(
            personalityQuestions
        );

    currentQuestion = 0;

    answers = [];

    showScreen(
        document.getElementById("quiz-screen")
    );

    loadQuestion();

}


/* =========================================================
   LOAD QUESTION
========================================================= */

function loadQuestion() {

    const question =
        questions[currentQuestion];

    const total =
        questions.length;

    const percentage =
        Math.round(
            (currentQuestion / total) * 100
        );


    document.getElementById(
        "question-tracker"
    ).textContent =
        `Question ${currentQuestion + 1} of ${total}`;


    document.getElementById(
        "progress-percentage"
    ).textContent =
        `${percentage}%`;


    document.getElementById(
        "progress-bar-fill"
    ).style.width =
        `${percentage}%`;


    document.getElementById(
        "question-title"
    ).textContent =
        question.title;


    const grid =
        document.getElementById(
            "options-grid"
        );

    grid.innerHTML = "";


    question.options.forEach(
        (option, index) => {

            const card =
                document.createElement("div");

            card.className =
                "option-card";


            if (
                answers[currentQuestion] === index
            ) {

                card.classList.add("selected");

            }


            card.innerHTML = `

                <img
                    src="${option.img}"
                    alt="${option.label}"
                    loading="lazy"
                >

                <div class="overlay">

                    <h3>
                        ${option.label}
                    </h3>

                    <p>
                        ${option.desc}
                    </p>

                </div>

            `;


            card.addEventListener(
                "click",
                () => {
                    selectAnswer(index);
                }
            );


            grid.appendChild(card);

        }
    );


    const previous =
        document.getElementById(
            "prev-btn"
        );


    previous.style.visibility =
        currentQuestion > 0
            ? "visible"
            : "hidden";

}


/* =========================================================
   SELECT ANSWER
========================================================= */

function selectAnswer(index) {

    answers[currentQuestion] =
        index;


    if (
        currentQuestion <
        questions.length - 1
    ) {

        currentQuestion++;

        loadQuestion();

    } else {

        showResult();

    }

}


/* =========================================================
   SHOW RESULT
========================================================= */

function showResult() {

    const scores = {

        intentional: 0,

        traditional: 0,

        expressive: 0,

        free_spirit: 0

    };


    questions.forEach(
        (question, index) => {

            const answerIndex =
                answers[index];


            if (
                answerIndex === undefined
            ) {

                return;

            }


            const selected =
                question.options[
                    answerIndex
                ];


            scores[
                selected.type
            ]++;

        }
    );


    let winningType =
        "intentional";

    let highest =
        -1;


    Object.entries(scores).forEach(
        ([type, score]) => {

            if (
                score > highest
            ) {

                highest =
                    score;

                winningType =
                    type;

            }

        }
    );


    const profile =
        personalityProfiles[
            winningType
        ];


    document.getElementById(
        "result-icon"
    ).textContent =
        profile.icon;


    document.getElementById(
        "result-title"
    ).textContent =
        profile.title;


    document.getElementById(
        "result-description"
    ).textContent =
        profile.description;


    document.getElementById(
        "result-life"
    ).textContent =
        profile.life;


    document.getElementById(
        "result-traits"
    ).innerHTML =
        profile.traits
            .map(
                trait =>
                    `<li>${trait}</li>`
            )
            .join("");


    showScreen(
        document.getElementById(
            "result-screen"
        )
    );


    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

}


/* =========================================================
   SCREEN SWITCH
========================================================= */

function showScreen(screen) {

    document
        .querySelectorAll(".screen")
        .forEach(
            item => {

                item.classList.remove(
                    "active"
                );

            }
        );


    screen.classList.add(
        "active"
    );

}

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

/* =========================================================
   DOM EVENTS
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    () => {

        startQuiz();


        document
            .getElementById("prev-btn")
            .addEventListener(
                "click",
                () => {

                    if (
                        currentQuestion > 0
                    ) {

                        currentQuestion--;

                        loadQuestion();

                    }

                }
            );


        document
            .getElementById("retake-btn")
            .addEventListener(
                "click",
                startQuiz
            );


        document
            .getElementById("back-to-home")
            .addEventListener(
                "click",
                () => {

                    window.location.href =
                        "index.php";

                }
            );


        document
            .getElementById("scenario-btn")
            .addEventListener(
                "click",
                () => {

                    window.location.href =
                        "scenario.php";

                }
            );

    }
);

</script>


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
<?php include 'footer.php'; ?>
</body>
</html>