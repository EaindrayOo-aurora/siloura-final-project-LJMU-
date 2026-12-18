<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forma — Body Assessment</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: var(--font-sans); background-color: var(--bg-pink); color: var(--text-dark); line-height: 1.6; min-height: 100vh; display: flex; flex-direction: column; }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.85rem 3rem;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(232, 83, 122, 0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .brand-logo {
      font-family: var(--font-serif);
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--text-dark);
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      gap: 1.8rem;
      list-style: none;
      align-items: center;
    }

    .nav-links a, .nav-links span {
      text-decoration: none;
      color: #5c5357;
      font-weight: 500;
      font-size: 0.92rem;
      transition: color 0.2s;
    }

    .nav-links a:hover, .nav-links a.active { color: var(--primary-pink); }
    .non-clickable { cursor: default; }

  
    .dropdown { position: relative; }
    .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      border: 1px solid var(--border-color);
      list-style: none;
      min-width: 180px;
      padding: 0.5rem 0;
      z-index: 10;
    }
    .dropdown:hover .dropdown-menu { display: block; }
    .dropdown-menu a {
      display: block;
      padding: 0.6rem 1.2rem;
      font-size: 0.88rem;
      color: var(--text-dark);
      text-decoration: none;
    }
    .dropdown-menu a:hover {
      background: var(--bg-pink);
      color: var(--primary-pink);
    }

    /* RIGHT ACTIONS & BUTTONS */
    .nav-right {
      display: flex;
      align-items: center;
      gap: 1.2rem;
    }

    .btn-profile {
      background-color: var(--primary-pink);
      color: white !important;
      padding: 0.5rem 1.3rem;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      transition: background-color 0.2s ease;
    }

    .btn-profile:hover { background-color: var(--primary-hover); }

    .btn-logout {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .btn-join-free {
      background-color: var(--primary-pink);
      color: #fff !important;
      padding: 0.5rem 1.2rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.88rem;
    }

    .mobile-menu-btn { display: none; background: none; border: none; font-size: 1.6rem; color: var(--text-dark); cursor: pointer; }


    .assessment-container { max-width: 1000px; margin: 3rem auto; padding: 0 2rem; flex: 1; }
    .sub-title { font-size: 0.75rem; letter-spacing: 1.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; display: block; }
    .main-heading { font-family: var(--font-serif); font-size: 2.8rem; font-weight: 500; margin-bottom: 0.8rem; }
    .main-heading em { font-style: italic; color: var(--primary-pink); }
    .desc-text { color: var(--text-muted); font-size: 1rem; max-width: 600px; margin-bottom: 2.5rem; }

    .cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
    .option-card { background: var(--card-bg); border-radius: 20px; overflow: hidden; border: 1px solid var(--border-color); display: flex; flex-direction: column; text-decoration: none; color: inherit; transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .option-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    
    .card-img-wrapper { height: 220px; width: 100%; overflow: hidden; }
    .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    
    .card-body { padding: 1.8rem; display: flex; flex-direction: column; flex-grow: 1; }
    .card-icon { font-size: 1.8rem; margin-bottom: 0.8rem; color: var(--primary-pink); }
    .card-title { font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 0.6rem; color: var(--text-dark); }
    .card-desc { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.5rem; flex-grow: 1; }
    .card-action { color: var(--primary-pink); font-weight: 600; font-size: 0.92rem; display: flex; align-items: center; gap: 0.4rem; }

    @media (max-width: 768px) {
      .mobile-menu-btn { display: block; }
      .nav-links { display: none; position: absolute; top: 100%; left: 0; right: 0; background: rgba(255, 255, 255, 0.98); flex-direction: column; padding: 1.5rem; box-shadow: 0 10px 25px rgba(0,0,0,0.08); border-bottom: 1px solid var(--border-color); gap: 1.2rem; }
      .nav-links.active { display: flex; }
      .cards-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>


  <nav class="navbar">
      <a href="index.php" class="brand-logo">Forma</a>
      <button class="mobile-menu-btn" id="menuToggle">☰</button>
      
      <ul class="nav-links" id="navLinks">
          <li><a href="index.php">Home</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
              <li><a href="body_accessment.php" class="active">Find My Type</a></li>
          <?php else: ?>
              <li><a href="login.php?redirect=body_accessment.php">Find My Type 🔒</a></li>
          <?php endif; ?>
          <li class="dropdown">
              <span class="non-clickable">Explore ▾</span>
              <ul class="dropdown-menu">
                  <li><a href="index.php#body-types">Explore Body Types</a></li>
                  <li><a href="index.php#aesthetics">Explore Styles</a></li>
              </ul>
          </li>
          <li><a href="index.php#quizzes-section">Style Quizzes</a></li>
          <li><a href="index.php#about-us">About Us</a></li>
      </ul>

      <div class="nav-right">
          <?php if (isset($_SESSION['user_id'])): ?>
              <div class="dropdown">
                  <a href="profile.php" class="btn-profile">
                      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                          <circle cx="12" cy="7" r="4"></circle>
                      </svg>
                      <?php echo htmlspecialchars($_SESSION['full_name']); ?> ▾
                  </a>
                  <ul class="dropdown-menu" style="right: 0; left: auto;">
                      <li><a href="profile.php">My Profile</a></li>
                      <li><a href="profile.php#body-type">✨ Your Body Type</a></li>
                      <li><a href="profile.php#favorites">❤️ Save Favorite</a></li>
                  </ul>
              </div>
              <a href="logout.php" class="btn-logout">Logout</a>
          <?php else: ?>
              <a href="login.php" style="text-decoration:none; color:var(--primary-pink); font-weight:600; font-size:0.95rem;">Log in</a>
              <a href="reg.php" class="btn-join-free">Join free</a>
          <?php endif; ?>
      </div>
  </nav>


  <div class="assessment-container">
    <span class="sub-title">BODY ASSESSMENT</span>
    <h1 class="main-heading">How would you like to <em>find your type?</em></h1>
    <p class="desc-text">Both paths lead to the same personalised recommendations — pick what feels easier.</p>

    <div class="cards-grid">
      <!-- MEASUREMENT FORM CARD -->
      <a href="measurement.php" class="option-card">
        <div class="card-img-wrapper">
          <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&q=80&w=800" alt="Measurement Form">
        </div>
        <div class="card-body">
          <div class="card-icon">📐</div>
          <h2 class="card-title">Measurement Form</h2>
          <p class="card-desc">Enter your bust, waist, and hip measurements in inches or cm. Instant, precise calculation.</p>
          <div class="card-action">Use Measurements &rarr;</div>
        </div>
      </a>

   
      <a href="picture_quiz.php" class="option-card">
        <div class="card-img-wrapper">
          <img src="https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&q=80&w=800" alt="Picture Quiz">
        </div>
        <div class="card-body">
          <div class="card-icon">🧠</div>
          <h2 class="card-title">Picture Quiz</h2>
          <p class="card-desc">Answer 4 visual questions by choosing outfit photos. No tape measure needed.</p>
          <div class="card-action">Start Quiz &rarr;</div>
        </div>
      </a>
    </div>
  </div>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    if (menuToggle) {
      menuToggle.addEventListener('click', () => navLinks.classList.toggle('active'));
    }
  </script>
</body>
</html>