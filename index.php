<?php
session_start();
require_once 'db.php';

// Fetch updated body_type if logged in
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT body_type FROM users WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $stmt->bind_result($db_body_type);

        if ($stmt->fetch()) {
            $_SESSION['body_type'] = $db_body_type;
        }

        $stmt->close();
    }
}

$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['username'] ?? '';
$user_email = $_SESSION['email'] ?? '';
$user_body_type = $_SESSION['body_type'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0"
  >

  <title>Siloura — Fashion Guidance</title>


  <!-- =====================================================
       GOOGLE FONTS
  ====================================================== -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link
      rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin
  >

  <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap"
      rel="stylesheet"
  >


  <!-- =====================================================
       BOOTSTRAP 5
       Same setup as favorite.php
  ====================================================== -->

  <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
  >


  <!-- =====================================================
       BOOTSTRAP ICONS
  ====================================================== -->

  <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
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

    :root {
      --primary-pink: #e8537a;
      --primary-hover: #d44268;
      --bg-pink: #fbf0f3;
      --card-bg: #ffffff;
      --text-dark: #231d20;
      --text-muted: #8c8286;
      --border-color: #f1e6e9;
      --font-serif: 'Playfair Display', Georgia, serif;
      --font-sans: 'Plus Jakarta Sans', sans-serif;
    }


    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }


    html {
      scroll-behavior: smooth;
    }


    body {
      font-family: var(--font-sans);
      background-color: var(--bg-pink);
      color: var(--text-dark);
      line-height: 1.6;
      overflow-x: hidden;
    }


    /* =====================================================
       SCROLL ANIMATION
    ====================================================== */

    .reveal {
      opacity: 0;
      transform: translateY(30px) scale(0.98);
      transition:
        all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }


    .reveal.active {
      opacity: 1;
      transform: translateY(0) scale(1);
    }


    /* =====================================================
       BUTTONS
    ====================================================== */

    .btn-primary {
      background-color: var(--primary-pink);
      color: #fff !important;
      padding: 0.65rem 1.4rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      text-align: center;
    }


    .btn-primary:hover {
      background-color: var(--primary-hover);
      transform: translateY(-2px);
    }


    .btn-secondary {
      background-color: transparent;
      color: var(--text-dark);
      padding: 0.65rem 1.4rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      border: 1.5px solid var(--border-color);
      transition: all 0.2s;
      display: inline-block;
      text-align: center;
    }


    .btn-secondary:hover {
      border-color: var(--primary-pink);
      color: var(--primary-pink);
    }


    /* =====================================================
       HERO
    ====================================================== */

    .hero-section {
      max-width: 1200px;
      margin: 0 auto;
      padding: 3rem 1.5rem;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2.5rem;
      align-items: center;
    }


    .hero-tag {
      font-size: 0.75rem;
      letter-spacing: 1.5px;
      font-weight: 700;
      color: var(--primary-pink);
      background: rgba(232, 83, 122, 0.1);
      padding: 0.4rem 0.8rem;
      border-radius: 50px;
      display: inline-block;
      margin-bottom: 1rem;
    }


    .welcome-banner {
      background: #ffffff;
      border: 1px solid var(--border-color);
      padding: 0.8rem 1.2rem;
      border-radius: 16px;
      margin-bottom: 1.2rem;
      box-shadow: 0 4px 15px rgba(232, 83, 122, 0.08);
    }


    .welcome-banner p {
      margin: 0;
      font-size: 0.98rem;
      color: var(--text-dark);
    }


    .welcome-banner strong {
      color: var(--primary-pink);
    }


    .hero-title {
      font-family: var(--font-serif);
      font-size: 3.2rem;
      line-height: 1.15;
      font-weight: 500;
      margin-bottom: 1.2rem;
    }


    .hero-desc {
      color: var(--text-muted);
      font-size: 1.05rem;
      margin-bottom: 1.8rem;
      max-width: 480px;
    }


    .hero-actions {
      display: flex;
      gap: 0.8rem;
      flex-wrap: wrap;
    }


    .hero-right {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
    }


    .hero-img-box {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }


    .hero-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }


    .hero-img-1 {
      height: 240px;
    }


    .hero-img-2 {
      height: 290px;
      margin-top: -20px;
    }


    .hero-img-3 {
      height: 220px;
      margin-top: -30px;
      grid-column: span 2;
    }


    /* =====================================================
       SECTIONS
    ====================================================== */

    section {
      max-width: 1200px;
      margin: 0 auto;
      padding: 3rem 1.5rem;
    }


    .section-tag {
      font-size: 0.75rem;
      letter-spacing: 1.5px;
      font-weight: 700;
      color: var(--text-muted);
      display: block;
      margin-bottom: 0.5rem;
      text-transform: uppercase;
    }


    .section-title {
      font-family: var(--font-serif);
      font-size: 2.2rem;
      line-height: 1.25;
      margin-bottom: 2rem;
    }


    /* =====================================================
       SHAPES
    ====================================================== */

    .shape-selector-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }


    .shape-btn {
      background: var(--card-bg);
      border: 1.5px solid var(--border-color);
      border-radius: 16px;
      padding: 1.2rem 1rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.25s ease;
    }


    .shape-btn:hover,
    .shape-btn.active {
      border-color: var(--primary-pink);
      background: #fff;
      box-shadow: 0 8px 20px rgba(232, 83, 122, 0.12);
    }


    .shape-svg {
      width: 40px;
      height: 40px;
      fill: none;
      stroke: var(--text-dark);
      stroke-width: 2;
      margin-bottom: 0.5rem;
    }


    .shape-btn.active .shape-svg {
      stroke: var(--primary-pink);
    }


    .shape-btn h4 {
      font-size: 0.95rem;
      font-weight: 600;
    }


    .shape-btn p {
      font-size: 0.75rem;
      color: var(--text-muted);
    }


    .shape-detail-box {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 2rem;
      border: 1px solid var(--border-color);
      display: none;
      grid-template-columns: 1.2fr 1fr;
      gap: 2rem;
      margin-top: 1.5rem;
    }


    .shape-detail-box.active {
      display: grid;
    }


    .rules-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      margin-top: 1rem;
    }


    .rules-list li {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.92rem;
    }


    .badge-num {
      background: var(--bg-pink);
      color: var(--primary-pink);
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.75rem;
      flex-shrink: 0;
    }


    .tip-card {
      background: var(--bg-pink);
      padding: 0.9rem;
      border-radius: 12px;
      margin-bottom: 0.75rem;
      display: flex;
      gap: 0.75rem;
      align-items: center;
      font-size: 0.88rem;
    }


    /* =====================================================
       AESTHETICS
    ====================================================== */

    .aesthetics-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1.2rem;
    }


    .aesthetic-card {
      background: var(--card-bg);
      border-radius: 20px;
      border: 1px solid var(--border-color);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      text-decoration: none;
      color: inherit;
      transition:
        transform 0.3s,
        box-shadow 0.3s;
    }


    .aesthetic-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }


    .aesthetic-img-wrapper {
      height: 220px;
      overflow: hidden;
      position: relative;
    }


    .aesthetic-img-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }


    .aesthetic-card:hover img {
      transform: scale(1.05);
    }


    .aesthetic-content {
      padding: 1.2rem;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }


    .aesthetic-content h3 {
      font-family: var(--font-serif);
      font-size: 1.2rem;
      margin-bottom: 0.3rem;
    }


    .aesthetic-content p {
      color: var(--text-muted);
      font-size: 0.85rem;
      margin-bottom: 0.8rem;
      flex-grow: 1;
    }


    .aesthetic-tag {
      font-size: 0.7rem;
      font-weight: 700;
      color: var(--primary-pink);
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin-bottom: 0.3rem;
      display: block;
    }


    /* =====================================================
       STEPS
    ====================================================== */

    .steps-grid {
      display: grid;
      grid-template-columns:
        repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.2rem;
    }


    .step-card {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 1.5rem;
      border: 1px solid var(--border-color);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }


    .step-num {
      font-family: 'Fira Code', monospace;
      color: var(--primary-pink);
      font-weight: 600;
      font-size: 0.85rem;
      margin-bottom: 0.8rem;
    }


    .step-card h3 {
      font-family: var(--font-serif);
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
    }


    .step-card p {
      color: var(--text-muted);
      font-size: 0.88rem;
      margin-bottom: 1rem;
    }


    .card-link {
      color: var(--primary-pink);
      text-decoration: none;
      font-weight: 600;
      font-size: 0.88rem;
    }


    /* =====================================================
       ABOUT
    ====================================================== */

    .about-box {
      background: var(--card-bg);
      border-radius: 24px;
      padding: 2.5rem 2rem;
      border: 1px solid var(--border-color);
      margin-bottom: 1.5rem;
    }


    .about-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 2rem;
      align-items: center;
      margin-bottom: 2rem;
    }


    .about-text h3 {
      font-family: var(--font-serif);
      font-size: 1.8rem;
      margin-bottom: 0.8rem;
    }


    .about-text p {
      color: var(--text-muted);
      font-size: 0.92rem;
      margin-bottom: 1rem;
      line-height: 1.6;
    }


    .why-choose-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
    }


    .why-card {
      background: var(--bg-pink);
      padding: 1.2rem;
      border-radius: 16px;
    }


    .why-card h4 {
      color: var(--primary-pink);
      font-size: 0.98rem;
      font-weight: 700;
      margin-bottom: 0.3rem;
    }


    .why-card p {
      font-size: 0.82rem;
      color: var(--text-dark);
      margin: 0;
      line-height: 1.4;
    }


    /* =====================================================
       QUIZZES
    ====================================================== */

    .quizzes-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }


    .quiz-card {
      position: relative;
      height: 300px;
      border-radius: 20px;
      overflow: hidden;
      text-decoration: none;
      color: #fff;
    }


    .quiz-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }


    .quiz-overlay {
      position: absolute;
      inset: 0;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      background:
        linear-gradient(
          to top,
          rgba(0,0,0,0.85),
          rgba(0,0,0,0.1)
        );
    }


    /* =====================================================
       CTA BANNER
    ====================================================== */

    .cta-banner {
      background:
        linear-gradient(
          135deg,
          #231d20,
          #3d2d34
        );

      color: #fff;

      border-radius: 24px;

      padding: 2.5rem 2.5rem;

      display: flex;

      flex-direction: row;

      justify-content: space-between;

      align-items: center;

      gap: 2rem;
    }


    .cta-content {
      flex: 1;
    }


    .cta-banner h2 {
      font-family: var(--font-serif);
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }


    .cta-banner p {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.95rem;
      margin: 0;
    }


    .cta-btn-wrapper {
      flex-shrink: 0;
      display: flex;
      gap: 0.8rem;
      flex-wrap: wrap;
    }


    /* =====================================================
       MODAL
    ====================================================== */

    .mobile-modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(4px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      padding: 1.2rem;
    }


    .mobile-modal.active {
      display: flex;
    }


    .mobile-modal-content {
      background: #fff;
      border-radius: 20px;
      padding: 1.8rem;
      max-width: 500px;
      width: 100%;
      max-height: 85vh;
      overflow-y: auto;
      position: relative;
    }


    .modal-close-btn {
      position: absolute;
      top: 0.8rem;
      right: 1rem;
      background: none;
      border: none;
      font-size: 1.6rem;
      cursor: pointer;
      color: var(--text-muted);
    }


    /* =====================================================
       RESPONSIVE BREAKPOINTS
    ====================================================== */

    @media (max-width: 992px) {

      .hero-section,
      .about-grid {
        grid-template-columns: 1fr;
      }


      .aesthetics-grid,
      .why-choose-grid {
        grid-template-columns: repeat(2, 1fr);
      }


      .shape-selector-grid {
        grid-template-columns: repeat(2, 1fr);
      }


      .cta-banner {
        flex-direction: column;
        text-align: center;
      }


      .quizzes-grid {
        grid-template-columns: 1fr;
      }

    }


    @media (max-width: 768px) {

      .hero-right {
        display: none !important;
      }


      .hero-title {
        font-size: 2.4rem;
      }


      .shape-detail-box {
        display: none !important;
      }


      .shape-selector-grid {
        grid-template-columns: repeat(2, 1fr);
      }


      .why-choose-grid {
        grid-template-columns: 1fr;
      }


      .aesthetics-grid {
        grid-template-columns: 1fr;
      }


      .about-box {
        padding: 1.5rem;
      }


      .cta-banner {
        padding: 2rem 1.5rem;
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
       1. HERO SECTION
  ======================================================= -->

  <section class="hero-section reveal">

    <div class="hero-left">

      <span class="hero-tag">
        ✨ BODY-FIRST FASHION
      </span>


      <?php if ($is_logged_in): ?>

        <div class="welcome-banner">

          <p>

            Welcome back,

            <strong>
              <?php echo htmlspecialchars($user_name); ?>
            </strong>!

            <?php if ($user_body_type): ?>

              Your saved body type is

              <strong>
                <?php echo htmlspecialchars($user_body_type); ?>
              </strong>

            <?php else: ?>

              You haven't completed your body analysis yet.

            <?php endif; ?>

          </p>

        </div>

      <?php endif; ?>


      <?php if ($user_body_type): ?>

        <h1 class="hero-title">

          Your body type is

          <br>

          <i>
            <?php echo htmlspecialchars($user_body_type); ?>
          </i>

        </h1>


        <p class="hero-desc">

          Explore tailored outfit curation,
          flattering necklines, and proportion guides
          designed specifically for your silhouette.

        </p>


        <div class="hero-actions">

          <a
              href="recommendation.php"
              class="btn-primary"
          >
            Show Recommendations &rarr;
          </a>


          <a
              href="measurement.php"
              class="btn-secondary"
          >
            Recalculate
          </a>

        </div>


      <?php else: ?>

        <h1 class="hero-title">

          Dress for the

          <br>

          <i>body</i> you have,

          <br>

          today.

        </h1>


        <p class="hero-desc">

          Discover curated outfits and styling principles
          tailored precisely to your unique silhouette —
          no filters, no guesswork.

        </p>


        <div class="hero-actions">

          <a
              href="<?php echo $is_logged_in ? 'measurement.php' : 'login.php?redirect=measurement.php'; ?>"
              class="btn-primary"
          >
            Start Assessment &rarr;
          </a>


          <a
              href="#quizzes-section"
              class="btn-secondary"
          >
            Take a Style Quiz
          </a>

        </div>

      <?php endif; ?>

    </div>


    <div class="hero-right">

      <div class="hero-img-box hero-img-1">

        <img
            src="Index images/img4.avif"
            alt="Hero1"
        >

      </div>


      <div class="hero-img-box hero-img-2">

        <img
            src="Index images/img2.avif"
            alt="Hero2"
        >

      </div>


      <div class="hero-img-box hero-img-3">

        <img
            src="Index images/img1.avif"
            alt="Hero3"
        >

      </div>

    </div>

  </section>


  <!-- ======================================================
       2. HOW IT WORKS SECTION
  ======================================================= -->

  <section
      id="how-it-works"
      class="reveal"
  >

    <span class="section-tag">
      HOW IT WORKS
    </span>


    <h2 class="section-title">

      Four steps to your

      <br>

      <i>perfect wardrobe.</i>

    </h2>


    <div class="steps-grid">


      <div class="step-card">

        <div>

          <div class="step-num">
            01
          </div>


          <h3>
            Complete Body Assessment
          </h3>


          <p>
            Input your measurements or complete our rapid
            questionnaire to accurately calculate your
            silhouette without guesswork.
          </p>

        </div>


        <a
            href="<?php echo $is_logged_in ? 'measurement.php' : 'login.php?redirect=measurement.php'; ?>"
            class="card-link"
        >
          Start Assessment &rarr;
        </a>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            02
          </div>


          <h3>
            Receive Personal Recommendations
          </h3>


          <p>
            Get curated clothing cuts, flattering neckline
            guides, and outfit pairings selected specifically
            for your proportions.
          </p>

        </div>


        <a
            href="<?php echo $is_logged_in && $user_body_type ? 'recommendation.php' : '#body-types'; ?>"
            class="card-link"
        >
          View Looks &rarr;
        </a>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            03
          </div>


          <h3>
            Explore Styles & Body Types
          </h3>


          <p>
            Browse diverse aesthetic categories—from
            Minimalist to Old Money—and learn proportional
            styling tips for every silhouette.
          </p>

        </div>


        <a
            href="#aesthetics"
            class="card-link"
        >
          Explore Aesthetics &rarr;
        </a>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            04
          </div>


          <h3>
            Quizzes & Saved Outfits
          </h3>


          <p>
            Take personality quizzes to define your fashion
            archetype, save your top picks, and assemble
            your dream wardrobe.
          </p>

        </div>


        <a
            href="#quizzes-section"
            class="card-link"
        >
          Take Quiz & Save &rarr;
        </a>

      </div>


    </div>

  </section>


  <!-- ======================================================
       3. EXPLORE BODY TYPES SECTION
  ======================================================= -->

  <section
      id="body-types"
      class="reveal"
  >

    <span class="section-tag">
      BODY TYPES
    </span>


    <h2 class="section-title">
      Explore every silhouette
    </h2>


    <div class="shape-selector-grid">


      <div
          class="shape-btn active"
          onclick="handleShapeClick('hourglass', this)"
      >

        <svg
            class="shape-svg"
            viewBox="0 0 100 100"
        >
          <path
              d="M30 20 C 50 45, 50 45, 30 80 C 45 80, 55 80, 70 80 C 50 45, 50 45, 70 20 Z"
          />
        </svg>


        <h4>
          Hourglass
        </h4>


        <p>
          Balanced & Defined
        </p>

      </div>


      <div
          class="shape-btn"
          onclick="handleShapeClick('pear', this)"
      >

        <svg
            class="shape-svg"
            viewBox="0 0 100 100"
        >
          <path
              d="M42 20 C 42 35, 30 60, 30 80 C 45 82, 55 82, 70 80 C 70 60, 58 35, 58 20 Z"
          />
        </svg>


        <h4>
          Pear
        </h4>


        <p>
          Full Hip & Narrow Shoulder
        </p>

      </div>


      <div
          class="shape-btn"
          onclick="handleShapeClick('rectangle', this)"
      >

        <svg
            class="shape-svg"
            viewBox="0 0 100 100"
        >
          <rect
              x="35"
              y="20"
              width="30"
              height="60"
              rx="3"
          />
        </svg>


        <h4>
          Rectangle
        </h4>


        <p>
          Straight & Athletic
        </p>

      </div>


      <div
          class="shape-btn"
          onclick="handleShapeClick('inverted-triangle', this)"
      >

        <svg
            class="shape-svg"
            viewBox="0 0 100 100"
        >
          <path
              d="M25 20 L75 20 L55 80 L45 80 Z"
          />
        </svg>


        <h4>
          Inverted Triangle
        </h4>


        <p>
          Broad Shoulder & Narrow Hip
        </p>

      </div>


    </div>


    <div
        class="shape-detail-box active"
        id="shape-detail-content"
    ></div>

  </section>


  <!-- ======================================================
       4. DYNAMIC CTA BANNER
  ======================================================= -->

  <section class="reveal">

    <div class="cta-banner">


      <div class="cta-content">

        <?php if ($user_body_type): ?>

          <h2>

            ✨ Your body type is

            <?php echo htmlspecialchars($user_body_type); ?>.

            Want to recalculate?

          </h2>


          <p>

            You can re-enter your dimensions at any time
            to adjust your silhouette calculations and
            refresh your tailored fits.

          </p>


        <?php else: ?>

          <h2>
            ✨ Ready for your personalized fit?
          </h2>


          <p>
            Please enter your measurements and get a
            curated wardrobe built exactly for your body.
          </p>

        <?php endif; ?>

      </div>


      <div class="cta-btn-wrapper">


        <?php if ($user_body_type): ?>

          <a
              href="recommendation.php"
              class="btn-primary"
              style="padding: 0.8rem 1.6rem;"
          >
            Show Recommendations &rarr;
          </a>


          <a
              href="measurement.php"
              class="btn-secondary"
              style="padding: 0.8rem 1.6rem; color: #fff; border-color: rgba(255,255,255,0.4);"
          >
            Recalculate
          </a>


        <?php else: ?>

          <a
              href="<?php echo $is_logged_in ? 'measurement.php' : 'login.php?redirect=measurement.php'; ?>"
              class="btn-primary"
              style="padding: 1rem 2rem;"
          >
            🚀 Start Assessment &rarr;
          </a>

        <?php endif; ?>


      </div>

    </div>

  </section>


  <!-- ======================================================
       5. EXPLORE FASHION STYLES SECTION
  ======================================================= -->

  <section
      id="aesthetics"
      class="reveal"
  >

    <span class="section-tag">
      FASHION STYLES
    </span>


    <h2 class="section-title">

      Explore fashion

      <i>aesthetics</i>

    </h2>


    <div class="aesthetics-grid">


      <a
          href="Minimalistic.php"
          class="aesthetic-card"
      >

        <div class="aesthetic-img-wrapper">

          <img
              src="minimalisticlink.jpg"
              alt="Minimalistic"
          >

        </div>


        <div class="aesthetic-content">

          <span class="aesthetic-tag">
            Less is more
          </span>


          <h3>
            Minimalistic
          </h3>


          <p>
            Clean lines, neutral palette, intentional
            silhouettes. Every piece earns its place.
          </p>


          <span class="card-link">
            Explore &rarr;
          </span>

        </div>

      </a>


      <a
          href="Casual.php"
          class="aesthetic-card"
      >

        <div class="aesthetic-img-wrapper">

          <img
              src="causual link.jpg"
              alt="Casual Chic"
          >

        </div>


        <div class="aesthetic-content">

          <span class="aesthetic-tag">
            Effortless
          </span>


          <h3>
            Casual Chic
          </h3>


          <p>
            The art of looking stylish without trying.
            Relaxed silhouettes elevated by a perfect detail.
          </p>


          <span class="card-link">
            Explore &rarr;
          </span>

        </div>

      </a>


      <a
          href="Street.php"
          class="aesthetic-card"
      >

        <div class="aesthetic-img-wrapper">

          <img
              src="https://i.pinimg.com/736x/33/dd/60/33dd602681714b7edd402424317f9a99.jpg"
              alt="Street"
          >

        </div>


        <div class="aesthetic-content">

          <span class="aesthetic-tag">
            Bold & Urban
          </span>


          <h3>
            Street
          </h3>


          <p>
            Fashion as self-expression. Inspired by music,
            culture, and the city.
          </p>


          <span class="card-link">
            Explore &rarr;
          </span>

        </div>

      </a>


      <a
          href="oldmoney.php"
          class="aesthetic-card"
      >

        <div class="aesthetic-img-wrapper">

          <img
              src="https://www.myfashionlife.com/wp-content/uploads/2025/01/oldmoneyspring_5-823x1024.jpg"
              alt="Old Money"
          >

        </div>


        <div class="aesthetic-content">

          <span class="aesthetic-tag">
            Timeless
          </span>


          <h3>
            Old Money
          </h3>


          <p>
            The aesthetic of inherited elegance. Heritage
            fabrics, muted tones, effortless polish.
          </p>


          <span class="card-link">
            Explore &rarr;
          </span>

        </div>

      </a>


    </div>

  </section>


  <!-- ======================================================
       6. STYLE QUIZZES SECTION
  ======================================================= -->

  <section id="quizzes-section" class="reveal">
    <span class="section-tag">STYLE QUIZZES</span>
    <h2 class="section-title">Discover your style identity</h2>
    <div class="quizzes-grid">
      <a href="personality.php" class="quiz-card">
        <img src="Quizz/img for quizz(1).jpg" alt="Style Quiz">
        <div class="quiz-overlay">
          <span style="font-size:0.7rem; letter-spacing:1px; font-weight:700; background:var(--primary-pink); padding:0.2rem 0.6rem; border-radius:20px; width:fit-content; margin-bottom:0.5rem;">FREE QUIZ</span>
          <h3>Style Personality Quiz</h3>
          <p>5 quick questions. Discover your fashion archetype.</p>
          <span style="margin-top:0.5rem; font-weight:600; font-size:0.9rem; color:#fff;">Take the quiz &rarr;</span>
        </div>
      </a>

      <a href="scenario.php" class="quiz-card">
        <img src="Quizz/img for quizz(2).jpg" alt="Scenario Quiz">
        <div class="quiz-overlay">
          <span style="font-size:0.7rem; letter-spacing:1px; font-weight:700; background:var(--primary-pink); padding:0.2rem 0.6rem; border-radius:20px; width:fit-content; margin-bottom:0.5rem;">FREE QUIZ</span>
          <h3>Scenario Style Quiz</h3>
          <p>5 real-life moments. See how you naturally dress.</p>
          <span style="margin-top:0.5rem; font-weight:600; font-size:0.9rem; color:#fff;">Start now &rarr;</span>
        </div>
      </a>
    </div>
  </section>

  <!-- ======================================================
       7. GENERAL TIPS
  ======================================================= -->

  <section class="reveal">

    <span class="section-tag">
      UNIVERSAL PRINCIPLES
    </span>


    <h2 class="section-title">

      General outfit tips

      <br>

      <i>for every body.</i>

    </h2>


    <div class="steps-grid">


      <div class="step-card">

        <div>

          <div class="step-num">
            01
          </div>


          <h3>
            Silhouette First
          </h3>


          <p>
            Every styling choice starts with how a garment
            interacts with your shape. Colour and trend
            come after.
          </p>

        </div>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            02
          </div>


          <h3>
            Proportion Play
          </h3>


          <p>
            Balance fitted with relaxed, and short with long.
            Visual harmony doesn't require perfection —
            just intention.
          </p>

        </div>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            03
          </div>


          <h3>
            The Power of a Belt
          </h3>


          <p>
            A single belt at the waist transforms almost
            any outfit. It's the fastest way to create
            definition and polish.
          </p>

        </div>

      </div>


      <div class="step-card">

        <div>

          <div class="step-num">
            04
          </div>


          <h3>
            Vertical Lines Elongate
          </h3>


          <p>
            V-necks, vertical stripes, long cardigans —
            anything that draws the eye up and down
            adds height.
          </p>

        </div>

      </div>


    </div>

  </section>


  <!-- ======================================================
       8. ABOUT US & WHY CHOOSE US
  ======================================================= -->

  <section
      id="about-us"
      class="reveal"
  >

    <div class="about-box">


      <div class="about-grid">


        <div class="about-text">

          <span class="section-tag">
            ABOUT SILOURA
          </span>


          <h3>
            Proportional styling tailored to your true shape
          </h3>


          <p>
            At Siloura, we replace transient fast-fashion
            trends with proportional styling logic. Our
            mission is to guide individuals toward dressing
            confidently according to their real body dimensions.
          </p>

        </div>


        <div>

          <img
              src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&q=80&w=600"
              alt="About SILOURA"
              style="
                width: 100%;
                border-radius: 16px;
              "
          >

        </div>


      </div>


      <hr
          style="
            border: 0;
            border-top: 1px solid var(--border-color);
            margin-bottom: 2.5rem;
          "
      >


      <span class="section-tag">
        WHY CHOOSE OUR WEBSITE
      </span>


      <h3
          style="
            font-family: var(--font-serif);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
          "
      >
        The SILOURA Advantage
      </h3>


      <div class="why-choose-grid">


        <div class="why-card">

          <h4>
            Personalized Recommendations
          </h4>


          <p>
            Clothing guides based on your exact body
            proportions, not generic rules.
          </p>

        </div>


        <div class="why-card">

          <h4>
            Fashion Style Knowledge
          </h4>


          <p>
            Learn why specific cuts work so you can
            style yourself for any occasion.
          </p>

        </div>


        <div class="why-card">

          <h4>
            Easy To Use
          </h4>


          <p>
            Intuitive tools that deliver clear,
            actionable fashion advice instantly.
          </p>

        </div>


        <div class="why-card">

          <h4>
            Body Type Analysis
          </h4>


          <p>
            Algorithmic calculation that takes the
            guesswork out of finding your shape.
          </p>

        </div>


      </div>


    </div>

  </section>


  <!-- ======================================================
       MOBILE MODAL
  ======================================================= -->

  <div
      class="mobile-modal"
      id="shapeModal"
  >

    <div class="mobile-modal-content">

      <button
          class="modal-close-btn"
          onclick="closeModal()"
      >
        &times;
      </button>


      <div id="modal-body-content"></div>

    </div>

  </div>


  <!-- ======================================================
       FOOTER
  ======================================================= -->

  <?php include 'footer.php'; ?>

  <!-- ======================================================
       BOOTSTRAP JS
  ======================================================= -->

  <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>


  <!-- ======================================================
       MAIN JAVASCRIPT
  ======================================================= -->

  <script>

    const shapeData = {

      'hourglass': {

        title: 'Hourglass',

        desc:
          'Shoulders and hips are roughly equal width with a well-defined waist. The goal is to accentuate your natural curves while maintaining balanced proportions.',

        rules: [
          'Wrap dresses and tops that cinch at the waist',
          'Fitted blazers and tailored jackets',
          'High-waisted trousers and skirts',
          'Bodycon silhouettes in structured fabrics',
          'Belt any oversized piece at the natural waist'
        ],

        tips: [
          {
            icon: '👗',
            text: 'Wrap silhouettes are your best friend — they mirror your shape.'
          },
          {
            icon: '👖',
            text: 'High-waisted bottoms define your waist even further.'
          },
          {
            icon: '🧥',
            text: 'Tailored blazers that nip in at the waist look effortless on you.'
          }
        ]

      },


      'pear': {

        title: 'Pear',

        desc:
          'Hips and thighs are wider than the shoulders and bust. The goal is to draw attention upward and balance your lower half.',

        rules: [
          'Statement tops with ruffles or bold sleeves',
          'A-line skirts that flare out gently',
          'Dark-colored bottoms to streamline your lower half',
          'Boat neck and off-the-shoulder necklines',
          'Structured shoulders to balance hip width'
        ],

        tips: [
          {
            icon: '👚',
            text: 'Bright or patterned tops bring focus to your upper body.'
          },
          {
            icon: '👗',
            text: 'A-line cuts drape over hips smoothly without clinging.'
          }
        ]

      },


      'rectangle': {

        title: 'Rectangle',

        desc:
          'Bust, waist, and hips are similar in width. The goal is to create curves and define a waistline through strategic layers.',

        rules: [
          'Belts worn over coats, dresses, and cardigans',
          'Ruffled or textured tops to add volume',
          'Pleated or flared skirts',
          'Cropped jackets that end at the waist',
          'Scoop and sweetheart necklines'
        ],

        tips: [
          {
            icon: '🧥',
            text: 'Cropped jackets visually break up your torso.'
          },
          {
            icon: '👗',
            text: 'Peplum tops create an instant illusion of hips.'
          }
        ]

      },


      'inverted-triangle': {

        title: 'Inverted Triangle',

        desc:
          'Shoulders and chest are broader than the hips and waist. The goal is to add volume to your lower body to match your shoulders.',

        rules: [
          'Wide-leg trousers and flared jeans',
          'A-line and pleated skirts to add bottom volume',
          'V-neck and scoop neck tops',
          'Darker colors on top, lighter colors on bottom',
          'Unstructured shoulder cuts like raglan sleeves'
        ],

        tips: [
          {
            icon: '👖',
            text: 'Wide-leg trousers instantly balance broader shoulders.'
          },
          {
            icon: '👗',
            text: 'Printed skirts add volume to your lower half.'
          }
        ]

      }

    };


    /* =====================================================
       RENDER SHAPE CONTENT
    ====================================================== */

    function renderShapeContent(shapeKey) {

      const data = shapeData[shapeKey];


      let rulesHtml =
        data.rules
          .map(
            (rule, idx) =>
              `<li>
                <span class="badge-num">
                  ${idx + 1}
                </span>
                ${rule}
              </li>`
          )
          .join('');


      let tipsHtml =
        data.tips
          .map(
            tip =>
              `<div class="tip-card">
                <span class="tip-icon">
                  ${tip.icon}
                </span>

                <span>
                  ${tip.text}
                </span>
              </div>`
          )
          .join('');


      return `

        <div class="shape-info">

          <h3
              style="
                font-family: var(--font-serif);
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
              "
          >
            ${data.title}
          </h3>


          <p
              style="
                color: var(--text-muted);
                margin-bottom: 1.2rem;
              "
          >
            ${data.desc}
          </p>


          <ul class="rules-list">
            ${rulesHtml}
          </ul>

        </div>


        <div class="quick-tips">

          <h4
              style="
                font-size: 0.8rem;
                letter-spacing: 1px;
                color: var(--text-muted);
                margin-bottom: 1rem;
                text-transform: uppercase;
              "
          >
            QUICK TIPS
          </h4>


          ${tipsHtml}

        </div>

      `;

    }


    /* =====================================================
       HANDLE SHAPE CLICK
    ====================================================== */

    function handleShapeClick(shapeKey, btnEl) {

      document
        .querySelectorAll('.shape-btn')
        .forEach(
          b => b.classList.remove('active')
        );


      btnEl.classList.add('active');


      const content =
        renderShapeContent(shapeKey);


      if (window.innerWidth <= 768) {

        document.getElementById(
          'modal-body-content'
        ).innerHTML = content;


        document.getElementById(
          'shapeModal'
        ).classList.add('active');

      }

      else {

        const detailBox =
          document.getElementById(
            'shape-detail-content'
          );


        detailBox.innerHTML =
          content;


        detailBox.classList.add(
          'active'
        );

      }

    }


    /* =====================================================
       CLOSE MODAL
    ====================================================== */

    function closeModal() {

      document
        .getElementById('shapeModal')
        .classList.remove('active');

    }


    /* =====================================================
       DOM READY
    ====================================================== */

    document.addEventListener(
      'DOMContentLoaded',
      () => {


        /* =================================================
           SCROLL ANIMATIONS
        ================================================= */

        const observer =
          new IntersectionObserver(
            (entries) => {

              entries.forEach(
                e => {

                  if (
                    e.isIntersecting
                  ) {

                    e.target.classList.add(
                      'active'
                    );

                  }

                }
              );

            },
            {
              threshold: 0.1
            }
          );


        document
          .querySelectorAll('.reveal')
          .forEach(
            el => observer.observe(el)
          );


        /* =================================================
           DEFAULT SHAPE
        ================================================= */

        const detailBox =
          document.getElementById(
            'shape-detail-content'
          );


        if (detailBox) {

          detailBox.innerHTML =
            renderShapeContent(
              'hourglass'
            );

        }


        /* =================================================
           MOBILE MENU TOGGLE
           SAME BEHAVIOR AS FAVORITE.PHP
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
            (e) => {

              e.stopPropagation();


              navMenu.classList.toggle(
                'active'
              );

            }
          );


          /* =================================================
             CLOSE MOBILE NAVBAR OUTSIDE CLICK
          ================================================= */

          document.addEventListener(
            'click',
            (e) => {

              if (
                !navMenu.contains(
                  e.target
                ) &&
                !menuToggle.contains(
                  e.target
                )
              ) {

                navMenu.classList.remove(
                  'active'
                );

              }

            }
          );


          /* =================================================
             MOBILE DROPDOWN
             SAME AS FAVORITE.PHP
          ================================================= */

          document
            .querySelectorAll(
              '.dropdown-trigger, .user-dropdown .btn-profile'
            )
            .forEach(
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

      }
    );

  </script>


</body>

</html>