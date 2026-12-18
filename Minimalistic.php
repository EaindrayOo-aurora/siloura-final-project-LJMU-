<?php
session_start();


$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['username'] ?? '';
$user_email = $_SESSION['email'] ?? '';
$user_body_type = $_SESSION['body_type'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minimalistic — Siloura</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <!-- Navbar CSS -->
    <link rel="stylesheet" href="nav.css">


    <style>

        :root {
            --bg-color: #fbf0f3;
            --text-main: #2C221E;
            --text-muted: #6B5B53;
            --accent-color: #8C7048;
            --card-bg: #FFFFFF;
            --tag-bg: #F3EFEA;
            --border-color: #f1e6e9;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }


        h1,
        h2,
        h3,
        .serif {
            font-family: 'Playfair Display', serif;
        }


        /* =====================================================
           HERO
        ===================================================== */

        .hero {
            position: relative;
            height: 85vh;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.28),
                    rgba(0, 0, 0, 0.55)
                ),
                url('minimalistic hero.jpg')
                center/cover no-repeat;

            display: flex;
            flex-direction: column;
            justify-content: flex-end;

            padding: 4rem 8%;

            color: white;
            font-style: oblique;
        }


        .hero-nav {
            position: absolute;

            top: 40px;
            left: 8%;

            display: flex;
            align-items: center;
            gap: 15px;
        }


        .back-btn {
            color: white;
            text-decoration: none;

            font-size: 0.9rem;
            font-weight: 500;

            display: flex;
            align-items: center;
            gap: 8px;

            opacity: 0.9;

            transition: opacity 0.3s ease;
        }


        .back-btn:hover {
            opacity: 1;
        }


        .style-badge {
            background: rgba(140, 112, 72, 0.85);

            padding: 6px 16px;

            border-radius: 20px;

            font-size: 0.85rem;

            backdrop-filter: blur(5px);
        }


        .hero-content {
            max-width: 850px;
        }


        .hero-content h1 {
            font-size: 5rem;
            font-weight: 400;

            margin-bottom: 0.5rem;

            letter-spacing: -1px;
        }


        .hero-content p {
            font-size: 1.5rem;

            font-style: italic;

            font-family: 'Playfair Display', serif;

            opacity: 0.95;
        }


        /* =====================================================
           MAIN CONTAINER
        ===================================================== */

        .container {
            max-width: 1300px;

            margin: 0 auto;

            padding: 6rem 5%;
        }


        /* =====================================================
           SECTION TAG
        ===================================================== */

        .section-tag {
            font-size: 0.75rem;

            letter-spacing: 2px;

            text-transform: uppercase;

            color: var(--accent-color);

            font-weight: 600;

            margin-bottom: 1.2rem;

            display: block;
        }


        /* =====================================================
           ABOUT
        ===================================================== */

        .about-section {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 4rem;

            align-items: start;

            margin-bottom: 6rem;
        }


        .about-text p {
            color: var(--text-muted);

            font-size: 1.05rem;

            line-height: 1.9;

            text-align: justify;
        }


        .about-right {
            display: flex;

            flex-direction: column;

            gap: 1.5rem;
        }


        .about-images {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 15px;
        }


        .about-images img {
            width: 100%;

            height: 300px;

            object-fit: cover;

            border-radius: 16px;

            transition:
                transform 0.3s ease,
                opacity 0.3s ease;
        }


        .about-images img:hover {
            transform: scale(1.04);

            opacity: 0.92;
        }


        /* =====================================================
           STYLE ICONS
        ===================================================== */

        .style-icons-container {
            margin-top: 0.5rem;
        }


        .pill-group {
            display: flex;

            flex-wrap: wrap;

            gap: 10px;

            margin-top: 0.5rem;
        }


        .pill {
            background: #FAEEED;

            color: #7A4F4A;

            padding: 8px 18px;

            border-radius: 30px;

            font-size: 0.85rem;

            border: 1px solid #F3DCDB;

            display: inline-block;
        }


        /* =====================================================
           KEY PIECES
        ===================================================== */

        .key-pieces-card {
            background-color: var(--card-bg);

            border-radius: 24px;

            padding: 3.5rem;

            margin-bottom: 6rem;

            border: 1px solid var(--border-color);

            box-shadow:
                0 12px 35px rgba(44, 34, 30, 0.035);
        }


        .pieces-grid {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 2.5rem;

            margin-top: 2rem;
        }


        .piece-item {
            display: flex;

            align-items: center;

            gap: 1.2rem;
        }


        .piece-number {
            background-color: var(--accent-color);

            color: white;

            width: 34px;
            height: 34px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 0.9rem;

            font-weight: 600;

            flex-shrink: 0;
        }


        .piece-item span:not(.piece-number) {
            font-size: 0.95rem;

            color: var(--text-main);

            font-weight: 500;

            line-height: 1.6;
        }


        /* =====================================================
           PALETTE
        ===================================================== */

        .palette-section {
            margin-bottom: 6rem;
        }


        .palette-row {
            display: flex;

            gap: 25px;

            margin-top: 1.5rem;

            flex-wrap: wrap;
        }


        .palette-item {
            display: flex;

            flex-direction: column;

            gap: 8px;
        }


        .color-circle {
            width: 75px;
            height: 75px;

            border-radius: 50%;

            border: 1px solid rgba(0, 0, 0, 0.08);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .color-circle:hover {
            transform: translateY(-4px);

            box-shadow:
                0 8px 18px rgba(0, 0, 0, 0.12);
        }


        .color-code {
            font-size: 0.8rem;

            color: var(--accent-color);

            font-weight: 600;

            text-align: center;
        }


        /* =====================================================
           DO / AVOID
        ===================================================== */

        .rules-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 2.5rem;

            margin-bottom: 6rem;
        }


        .rule-box {
            background: #FFFDF9;

            border: 1px solid #F5EBE6;

            border-radius: 20px;

            padding: 2.5rem;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }


        .rule-box:hover {
            transform: translateY(-3px);

            box-shadow:
                0 12px 30px rgba(44, 34, 30, 0.05);
        }


        .rule-box h3 {
            font-size: 0.85rem;

            letter-spacing: 2px;

            text-transform: uppercase;

            color: var(--accent-color);

            margin-bottom: 1.8rem;
        }


        .rule-list {
            list-style: none;

            display: flex;

            flex-direction: column;

            gap: 1.2rem;
        }


        .rule-list li {
            display: flex;

            align-items: center;

            gap: 12px;

            font-size: 0.95rem;

            color: var(--text-main);

            line-height: 1.5;
        }


        .rule-list li i {
            width: 24px;
            height: 24px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 0.75rem;

            flex-shrink: 0;
        }


        .do-icon {
            background-color: var(--accent-color);

            color: white;
        }


        .avoid-icon {
            background-color: #F8D7DA;

            color: #842029;
        }


        /* =====================================================
           EXPLORE MORE STYLES
           ONLY CARD ACCENT COLORS CHANGED TO PINK
        ===================================================== */

        .explore-more-section {
            margin-bottom: 2rem;
        }


        .explore-more-title {
            font-family: 'Playfair Display', serif;

            font-size: 2.2rem;

            line-height: 1.25;

            margin-bottom: 2rem;

            font-weight: 400;
        }


        .explore-more-title i {
            font-style: italic;
        }


        .explore-more-grid {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 1.2rem;
        }


        .explore-style-card {
            background: var(--card-bg);

            border-radius: 20px;

            border: 1px solid var(--border-color);

            overflow: hidden;

            display: flex;

            flex-direction: column;

            text-decoration: none;

            color: inherit;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }


        .explore-style-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 12px 28px rgba(0, 0, 0, 0.07);
        }


        .explore-style-img {
            height: 250px;

            overflow: hidden;

            position: relative;
        }


        .explore-style-img img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            display: block;

            transition:
                transform 0.4s ease;
        }


        .explore-style-card:hover
        .explore-style-img img {
            transform: scale(1.05);
        }


        .explore-style-content {
            padding: 1.2rem;

            display: flex;

            flex-direction: column;

            flex-grow: 1;
        }


        /* PINK - matches first image */
        .explore-style-tag {
            font-size: 0.7rem;

            font-weight: 700;

            color: #FF477E;

            text-transform: uppercase;

            letter-spacing: 0.8px;

            margin-bottom: 0.3rem;

            display: block;
        }


        /* DARK HEADING - unchanged */
        .explore-style-content h3 {
            font-family: 'Playfair Display', serif;

            font-size: 1.2rem;

            font-weight: 500;

            margin-bottom: 0.3rem;

            color: var(--text-main);
        }


        /* MUTED DESCRIPTION - unchanged */
        .explore-style-content p {
            color: var(--text-muted);

            font-size: 0.85rem;

            line-height: 1.6;

            margin-bottom: 0.8rem;

            flex-grow: 1;
        }


        /* PINK EXPLORE - matches first image */
        .explore-style-link {
            color: #FF477E;

            text-decoration: none;

            font-weight: 600;

            font-size: 0.88rem;

            transition:
                transform 0.2s ease;
        }


        .explore-style-card:hover
        .explore-style-link {
            transform: translateX(4px);
        }


       
        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1100px) {

            .explore-more-grid {
                grid-template-columns: repeat(3, 1fr);
            }

        }


        @media (max-width: 1024px) {

            .about-section,
            .rules-grid {
                grid-template-columns: 1fr;

                gap: 3rem;
            }


            .pieces-grid {
                grid-template-columns: repeat(2, 1fr);
            }


            .hero-content h1 {
                font-size: 3.8rem;
            }

        }


        @media (max-width: 900px) {

            .explore-more-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 768px) {

            .explore-more-grid,
            .pieces-grid,
            .about-images {
                grid-template-columns: 1fr;
            }


            .key-pieces-card {
                padding: 2rem 1.5rem;
            }


            .hero {
                height: 75vh;

                padding: 3rem 6%;
            }


            .hero-nav {
                top: 25px;

                left: 6%;
            }


            .hero-content h1 {
                font-size: 3rem;
            }


            .hero-content p {
                font-size: 1.2rem;
            }


            .explore-more-title {
                font-size: 1.8rem;
            }


            .explore-style-img {
                height: 280px;
            }


            .footer-inner {
                flex-direction: column;

                text-align: center;
            }

        }


        @media (max-width: 480px) {

            .container {
                padding: 4rem 5%;
            }


            .hero-content h1 {
                font-size: 2.5rem;
            }


            .about-text p {
                font-size: 0.95rem;
            }


            .rules-grid {
                gap: 1.5rem;
            }


            .rule-box {
                padding: 1.8rem;
            }


            .palette-row {
                gap: 15px;
            }


            .color-circle {
                width: 65px;

                height: 65px;
            }


            .explore-more-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


    <!-- =====================================================
         NAVBAR
    ===================================================== -->

    <?php include 'nav.php'; ?>


    <!-- =====================================================
         HERO
    ===================================================== -->

    <header class="hero">

        <div class="hero-nav">

            <a href="index.php" class="back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Explore

            </a>


            <span class="style-badge">
                Fashion Style
            </span>

        </div>


        <div class="hero-content">

            <h1>
                Minimalistic
            </h1>

            <p>
                Less is more, always.
            </p>

        </div>

    </header>


    <main class="container">


        <!-- =====================================================
             ABOUT THIS STYLE
        ===================================================== -->

        <section class="about-section">

            <div class="about-text">

                <span class="section-tag">
                    About This Style
                </span>


                <p>
                    Minimalist fashion centers on the philosophy of
                    <b>"less is more"</b>, relying on clean lines,
                    neutral colors, and timeless silhouettes over loud
                    trends. By focusing on a simple color palette of
                    black, white, beige, and gray, it creates a polished
                    look through monochrome pairings and clean tailoring.
                    Without busy prints or bold logos, the focus shifts
                    to high-quality fabrics and great fit, using versatile
                    staples like tailored blazers, crisp white shirts,
                    and straight-leg trousers that effortlessly mix and match.
                </p>

            </div>


            <div class="about-right">

                <div class="about-images">

                    <img
                        src="../Fashion/Fashion Styles Images/casual and minimalistic img/6.jpg"
                        alt="Minimalistic Style Look 1"
                    >

                    <img
                        src="../Fashion/Fashion Styles Images/casual and minimalistic img/01.jpg"
                        alt="Minimalistic Style Look 2"
                    >

                    <img
                        src="../Fashion/Fashion Styles Images/casual and minimalistic img/02.jpg"
                        alt="Minimalistic Style Look 3"
                    >

                </div>


                <div class="style-icons-container">

                    <span class="section-tag">
                        Style Icons
                    </span>


                    <div class="pill-group">

                        <span class="pill">
                            Sofia Richie Grainge
                        </span>

                        <span class="pill">
                            Princess Diana
                        </span>

                        <span class="pill">
                            Carolyn Bessette-Kennedy
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- =====================================================
             KEY PIECES
        ===================================================== -->

        <section class="key-pieces-card">

            <span class="section-tag">
                Key Pieces
            </span>


            <div class="pieces-grid">

                <div class="piece-item">

                    <div class="piece-number">
                        1
                    </div>

                    <span>
                        A structured jacket in black, beige, or gray
                        that instantly pulls any outfit together.
                    </span>

                </div>


                <div class="piece-item">

                    <div class="piece-number">
                        2
                    </div>

                    <span>
                        A classic, clean shirt that pairs with everything.
                    </span>

                </div>


                <div class="piece-item">

                    <div class="piece-number">
                        3
                    </div>

                    <span>
                        A simple, stylish coat that adds instant polish.
                    </span>

                </div>


                <div class="piece-item">

                    <div class="piece-number">
                        4
                    </div>

                    <span>
                        High-waisted, straight, or wide-leg pants
                        in neutral colors.
                    </span>

                </div>


                <div class="piece-item">

                    <div class="piece-number">
                        5
                    </div>

                    <span>
                        A clean, simple dress that works for day or night.
                    </span>

                </div>


                <div class="piece-item">

                    <div class="piece-number">
                        6
                    </div>

                    <span>
                        Simple leather loafers, clean white sneakers,
                        or basic ankle boots.
                    </span>

                </div>

            </div>

        </section>


        <!-- =====================================================
             SIGNATURE PALETTE
        ===================================================== -->

        <section class="palette-section">

            <span class="section-tag">
                Signature Palette
            </span>


            <div class="palette-row">

                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #FAF9F6;"
                    ></div>

                    <span class="color-code">
                        #FAF9F6
                    </span>

                </div>


                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #FFFDD0;"
                    ></div>

                    <span class="color-code">
                        #FFFDD0
                    </span>

                </div>


                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #9CAF88;"
                    ></div>

                    <span class="color-code">
                        #9CAF88
                    </span>

                </div>


                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #36454F;"
                    ></div>

                    <span class="color-code">
                        #36454F
                    </span>

                </div>


                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #3D2314;"
                    ></div>

                    <span class="color-code">
                        #3D2314
                    </span>

                </div>


                <div class="palette-item">

                    <div
                        class="color-circle"
                        style="background-color: #000000;"
                    ></div>

                    <span class="color-code">
                        #000000
                    </span>

                </div>

            </div>

        </section>


        <!-- =====================================================
             DO / AVOID
        ===================================================== -->

        <section class="rules-grid">

            <div class="rule-box">

                <h3>
                    Do
                </h3>


                <ul class="rule-list">

                    <li>
                        <i class="fa-solid fa-check do-icon"></i>

                        Choose tailored cuts that drape and fit
                        your body well.
                    </li>


                    <li>
                        <i class="fa-solid fa-check do-icon"></i>

                        Build around black, white, cream,
                        navy, and earth tones.
                    </li>


                    <li>
                        <i class="fa-solid fa-check do-icon"></i>

                        Invest in one or two heritage-style accessories.
                    </li>


                    <li>
                        <i class="fa-solid fa-check do-icon"></i>

                        Opt for clean footwear, structured bags,
                        and delicate jewelry.
                    </li>

                </ul>

            </div>


            <div class="rule-box">

                <h3>
                    Avoid
                </h3>


                <ul class="rule-list">

                    <li>
                        <i class="fa-solid fa-xmark avoid-icon"></i>

                        Skip visible brand names, graphic prints,
                        and big slogans.
                    </li>


                    <li>
                        <i class="fa-solid fa-xmark avoid-icon"></i>

                        Avoid bright florals, neon colors,
                        and loud geometric prints.
                    </li>


                    <li>
                        <i class="fa-solid fa-xmark avoid-icon"></i>

                        Avoid over-accessorizing or wearing
                        too many layers at once.
                    </li>

                </ul>

            </div>

        </section>


        <!-- =====================================================
             EXPLORE MORE STYLES
        ===================================================== -->

        <section id="explore-more" class="explore-more-section">

            <span class="section-tag">
                EXPLORE MORE STYLES
            </span>


            <h2 class="explore-more-title">
                Discover your next
                <i>fashion aesthetic</i>
            </h2>


            <div class="explore-more-grid">


                <!-- =================================================
                     CASUAL CHIC
                ================================================== -->

                <a
                    href="Casual.php"
                    class="explore-style-card"
                >

                    <div class="explore-style-img">

                        <img
                            src="causual link.jpg"
                            alt="Casual Chic"
                        >

                    </div>


                    <div class="explore-style-content">

                        <span class="explore-style-tag">
                            Effortless
                        </span>


                        <h3>
                            Casual Chic
                        </h3>


                        <p>
                            The art of looking stylish without trying.
                            Relaxed silhouettes elevated by a perfect detail.
                        </p>


                        <span class="explore-style-link">
                            Explore &rarr;
                        </span>

                    </div>

                </a>


                <!-- =================================================
                     STREET
                ================================================== -->

                <a
                    href="Street.php"
                    class="explore-style-card"
                >

                    <div class="explore-style-img">

                        <img
                            src="https://i.pinimg.com/736x/33/dd/60/33dd602681714b7edd402424317f9a99.jpg"
                            alt="Street Style"
                        >

                    </div>


                    <div class="explore-style-content">

                        <span class="explore-style-tag">
                            Bold & Urban
                        </span>


                        <h3>
                            Street
                        </h3>


                        <p>
                            Fashion as self-expression.
                            Inspired by music, culture,
                            and the city.
                        </p>


                        <span class="explore-style-link">
                            Explore &rarr;
                        </span>

                    </div>

                </a>


                <!-- =================================================
                     OLD MONEY
                ================================================== -->

                <a
                    href="oldmoney.php"
                    class="explore-style-card"
                >

                    <div class="explore-style-img">

                        <img
                            src="https://www.myfashionlife.com/wp-content/uploads/2025/01/oldmoneyspring_5-823x1024.jpg"
                            alt="Old Money"
                        >

                    </div>


                    <div class="explore-style-content">

                        <span class="explore-style-tag">
                            Timeless
                        </span>


                        <h3>
                            Old Money
                        </h3>


                        <p>
                            The aesthetic of understated elegance.
                            Heritage fabrics, muted tones,
                            and effortless polish.
                        </p>


                        <span class="explore-style-link">
                            Explore &rarr;
                        </span>

                    </div>

                </a>


            </div>

        </section>

    </main>


    <?php include 'footer.php'; ?>


    <!-- =====================================================
         NAVBAR MOBILE SCRIPT
    ===================================================== -->

    <script>

        document.addEventListener('DOMContentLoaded', () => {

            const menuToggle =
                document.getElementById('menuToggle');

            const navMenu =
                document.getElementById('navMenu');


            /* MOBILE MENU */

            if (menuToggle && navMenu) {

                menuToggle.addEventListener('click', (e) => {

                    e.stopPropagation();

                    navMenu.classList.toggle('active');

                });


                document.addEventListener('click', (e) => {

                    if (
                        !navMenu.contains(e.target) &&
                        !menuToggle.contains(e.target)
                    ) {

                        navMenu.classList.remove('active');

                    }

                });

            }


            /* MOBILE DROPDOWN */

            const dropdownTriggers =
                document.querySelectorAll(
                    '.dropdown-trigger, .user-dropdown .btn-profile'
                );


            dropdownTriggers.forEach(trigger => {

                trigger.addEventListener('click', function(e) {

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

                });

            });

        });

    </script>


</body>

</html>