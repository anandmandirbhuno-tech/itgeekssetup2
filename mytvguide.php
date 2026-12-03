<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Learn how to connect a smart TV or streaming device to your account, find its activation code, and complete device registration.">
  <title>How to Register a Smart TV or Streaming Device | itgeekssetup.online</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f6f9fe;
      --panel: #ffffff;
      --ink: #2a2142;
      --soft: #5b5478;
      --line: #d8ddf0;
      --band: #4a2c84;
      --band-ink: #f5f2fc;
      --grey: #dff0fb;
      --accent: #6d44bb;
      --sky: #bfe3f8;
      --content-width: 1180px;
    }

    * { box-sizing: border-box; min-width: 0; }
    html { scroll-behavior: smooth; scroll-padding-top: 24px; }
    body {
      margin: 0;
      background: var(--bg);
      color: var(--ink);
      font: 17px/1.65 "Source Sans 3", system-ui, sans-serif;
      overflow-x: clip;
    }
    a { color: inherit; text-underline-offset: 3px; }
    a:focus-visible, button:focus-visible {
      outline: 3px solid var(--accent);
      outline-offset: 3px;
      border-radius: 4px;
    }
    h1, h2, h3 {
      font-family: Manrope, system-ui, sans-serif;
      line-height: 1.15;
      letter-spacing: -.02em;
      text-wrap: balance;
    }
    p { margin: 0 0 1em; }
    .wrap {
      width: min(var(--content-width), calc(100% - 48px));
      margin-inline: auto;
    }

    .top {
      background: var(--band);
      color: var(--band-ink);
      padding: 14px max(4vw, 16px);
    }
    .top .wrap {
      width: min(var(--content-width), 100%);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px 24px;
    }
    .logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--band-ink);
      font: 800 20px Manrope, sans-serif;
      text-decoration: none;
      white-space: nowrap;
    }
    .logo svg { width: 30px; height: 30px; flex: 0 0 auto; }
    .nav { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
    .nav a {
      color: var(--band-ink);
      text-decoration: none;
      padding: 10px 12px;
      border-radius: 6px;
      font-weight: 600;
      font-size: 16px;
      transition: background .2s ease, color .2s ease;
    }
    .nav a:hover, .nav a:focus-visible { background: #ffffff1c; }
    .nav a[aria-current="page"] { background: #ffffff26; }

    main {
      min-height: 650px;
      padding: clamp(42px, 6vw, 76px) 0 clamp(54px, 7vw, 90px);
      background: var(--bg);
    }
    .article {
      max-width: 1200px;
      margin: 0 auto;
      padding: clamp(24px, 4vw, 46px);
      background: var(--panel);
      border: 1px solid var(--line);
      border-top: 5px solid var(--sky);
      border-radius: 12px;
      box-shadow: 0 12px 34px rgba(42, 33, 66, .06);
    }
    .article h1 {
      color: var(--ink);
      font-size: clamp(30px, 4vw, 44px);
      font-weight: 800;
      margin: 0 0 14px;
    }
    .article .intro {
      color: var(--soft);
      font-size: 18px;
      line-height: 1.7;
      margin: 0 0 30px;
      padding: 18px 20px;
      background: var(--grey);
      border-left: 4px solid var(--accent);
      border-radius: 7px;
    }
    .step {
      margin: 0 0 22px;
      padding: 0 0 18px;
      border-bottom: 1px solid var(--line);
    }
    .step:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: 0; }
    .step h2 {
      color: var(--accent);
      font-size: clamp(19px, 2.5vw, 23px);
      font-weight: 800;
      margin: 0 0 10px;
    }
    .step p {
      color: var(--soft);
      margin: 5px 0;
      padding-left: 3px;
      font-size: 17px;
    }
    .bullet {
      display: inline-block;
      color: var(--accent);
      font-weight: 800;
      margin-right: 10px;
    }

    /* Footer – matching the main website's purple footer */
    .foot {
      background: var(--band);
      color: var(--band-ink);
      padding: clamp(32px, 5vw, 58px) max(4vw, 16px) 26px;
    }
    .foot .wrap {
      display: grid;
      grid-template-columns: 1.5fr .8fr .8fr;
      gap: 30px;
    }
    .foot b {
      display: block;
      color: #fff;
      font: 800 17px Manrope, sans-serif;
      margin-bottom: 12px;
    }
    .foot p { color: #e3daf5; margin: 0; }
    .foot a {
      display: block;
      width: fit-content;
      color: #f5f2fc;
      margin: 5px 0;
      text-decoration: none;
    }
    .foot a:hover { text-decoration: underline; }
    .foot .small {
      grid-column: 1 / -1;
      border-top: 1px solid #ffffff35;
      padding-top: 20px;
      margin-top: 8px;
      font-size: 14px;
      line-height: 1.7;
      color: #e3daf5;
    }
    .foot .small a { display: inline; text-decoration: underline; }
    .copyright {
      background: #2b1a50;
      color: #e3daf5;
      text-align: center;
      padding: 13px 16px;
      font-size: 14px;
    }
    .back-to-top {
      position: fixed;
      right: 20px;
      bottom: 20px;
      width: 44px;
      height: 44px;
      border: 0;
      border-radius: 50%;
      background: var(--accent);
      color: #fff;
      font-size: 25px;
      line-height: 1;
      cursor: pointer;
      box-shadow: 0 5px 18px rgba(42, 33, 66, .2);
    }
    .back-to-top:hover { background: var(--band); }

    @media (max-width: 760px) {
      .wrap { width: min(var(--content-width), calc(100% - 32px)); }
      .top { padding: 13px 16px; }
      .top .wrap { align-items: flex-start; flex-direction: column; gap: 10px; }
      .nav { width: 100%; gap: 3px; }
      .nav a { padding: 8px 9px; font-size: 14px; }
      main { min-height: 0; padding: 34px 0 48px; }
      .article { padding: 22px 18px; }
      .article .intro { padding: 14px; font-size: 16px; }
      .step p { font-size: 16px; }
      .foot .wrap { grid-template-columns: 1fr 1fr; gap: 24px 18px; }
      .foot .wrap > div:first-child { grid-column: 1 / -1; }
      .foot .small { grid-column: 1 / -1; }
    }
    @media (max-width: 420px) {
      .logo { font-size: 18px; }
      .nav a { padding: 7px 8px; font-size: 13px; }
      .foot .wrap { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body class="mytvguide-page">
  <?php
  $header_candidates = ['header.php', 'includes/header.php', 'inc/header.php'];
  $header_file = null;
  foreach ($header_candidates as $candidate) {
      if (is_file(__DIR__ . '/' . $candidate)) { $header_file = __DIR__ . '/' . $candidate; break; }
  }
  if ($header_file) { include $header_file; } else {
  ?>
  <header class="top">
    <div class="wrap">
      <a class="logo" href="index.php#home">
        <svg viewBox="0 0 32 32" aria-hidden="true">
          <rect x="3" y="6" width="26" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="2.4"></rect>
          <path d="M12 27h8M16 22v5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"></path>
        </svg>
        itgeekssetup.online
      </a>
      <nav class="nav" aria-label="Main">
        <a href="index.php#home">Home</a>
        <a href="index.php#guides">Guides</a>
        <a href="/mytvguide.php">MYTV Guide</a>
        <a href="index.php#safety">Safety</a>
        <a href="index.php#faq">FAQ</a>
        <a href="index.php#about">About</a>
        <a href="index.php#contact">Contact</a>
      </nav>
    </div>
  </header>
  <?php } ?>

  <main>
    <div class="wrap">
      <article class="article">
        <h1>How to Register a Smart TV or Streaming Device</h1>
        <p class="intro">
          Setting up a new television or streaming player often involves linking it with an online account. The exact screens may differ between devices, but the process usually follows these steps. Use the instructions displayed on your device whenever they differ from this general guide.
        </p>

        <section class="step">
          <h2>1. Turn On Your Device and Get Online</h2>
          <p><span class="bullet">*</span>Switch on your smart TV, streaming player, or console and wait for the home screen to load.</p>
          <p><span class="bullet">*</span>Open the network settings and join your home Wi-Fi, or connect the device to your router with an Ethernet cable.</p>
        </section>

        <section class="step">
          <h2>2. Open the Account or Activation Menu</h2>
          <p><span class="bullet">*</span>Look in the device settings for a section named Account, Profile, Sign In, or Device Setup.</p>
          <p><span class="bullet">*</span>Select the option to register, activate, or sign in. The label can vary depending on the manufacturer and service.</p>
        </section>

        <section class="step">
          <h2>3. Find the Code Shown on Your Screen</h2>
          <p><span class="bullet">*</span>If the service uses code-based activation, a registration code should appear on the television or connected device.</p>
          <p><span class="bullet">*</span>Keep the screen open and make a note of the code. It may contain numbers, letters, or a combination of both.</p>
        </section>

        <section class="step">
          <h2>4. Open the Activation Link</h2>
          <p><span class="bullet">*</span>Using a separate phone, tablet, or computer, launch a web browser.</p>
          <p><span class="bullet">*</span>Type the activation address displayed by your device into the browser's address bar. Check the address carefully before continuing.</p>
        </section>

        <section class="step">
          <h2>5. Sign In to the Correct Account</h2>
          <p><span class="bullet">*</span>Enter the login details for the account associated with the app or service you want to use.</p>
          <p><span class="bullet">*</span>If you do not have an account, follow the service provider's official sign-up instructions first.</p>
        </section>

        <section class="step">
          <h2>6. Submit the Code and Finish Setup</h2>
          <p><span class="bullet">*</span>Enter the code exactly as it appears on your TV, then select the on-screen option to continue or confirm.</p>
          <p><span class="bullet">*</span>Wait for the confirmation message. Once the link is successful, return to your device and open the service.</p>
        </section>
      </article>
    </div>
  </main>

  <?php
  $footer_candidates = ['footer.php', 'includes/footer.php', 'inc/footer.php'];
  $footer_file = null;
  foreach ($footer_candidates as $candidate) {
      if (is_file(__DIR__ . '/' . $candidate)) { $footer_file = __DIR__ . '/' . $candidate; break; }
  }
  if ($footer_file) { include $footer_file; } else {
  ?>
  <footer class="foot band">
    <div class="wrap">
      <div>
        <b>itgeekssetup.online</b>
        <p>Independent help with TV wall mounting, cable management, soundbar installation and home-entertainment setup. Not affiliated with any TV manufacturer or brand.</p>
      </div>
      <div>
        <b>Learn</b>
        <a href="index.php#guides">All guides</a>
        <a href="index.php#safety">Safety first</a>
        <a href="index.php#faq">Common questions</a>
      </div>
      <div>
        <b>Site</b>
        <a href="index.php#about">About us</a>
        <a href="index.php#contact">Contact</a>
        <a href="index.php#privacy">Privacy policy</a>
        <a href="index.php#terms">Terms of use</a>
        <a href="index.php#cookies">Cookie policy</a>
        <a href="index.php#disclaimer">Disclaimer</a>
      </div>
      <p class="small">
        © <span id="yr">2026</span> itgeekssetup.online, managed by IT GEEKS DIGITAL. itgeekssetup.online is an independent third-party service provider and is not affiliated with, endorsed by or connected to any television manufacturer, brand or streaming platform. All trademarks belong to their owners. Guidance on this site is for general information only.
        <a href="index.php#disclaimer">Read the full disclaimer</a>.
      </p>
    </div>
  </footer>
  <?php } ?>

  <div class="copyright">
    © <span id="copyright-year">2026</span> itgeekssetup.online | All rights reserved
  </div>

  <button class="back-to-top" type="button" aria-label="Back to top" title="Back to top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">⌃</button>

  <script>
    const currentYear = new Date().getFullYear();
    const footerYear = document.getElementById('yr');
    const copyrightYear = document.getElementById('copyright-year');
    if (footerYear) footerYear.textContent = currentYear;
    if (copyrightYear) copyrightYear.textContent = currentYear;
  </script>
</body>
</html>
