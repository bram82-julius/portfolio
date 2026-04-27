<?php
// Main entry point – loads all sections via PHP include()
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Julius Bram – Full Stack Developer</title>
  <link rel="stylesheet" href="style.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- ── Scrolling News Ticker ── -->
  <div class="ticker-wrap">
    <div class="ticker-track">
      <span class="ticker-item">Welcome to my portfolio &nbsp;•&nbsp; Julius Bram – Full Stack Developer &nbsp;•&nbsp; Based in Rwanda &nbsp;•&nbsp; Available for freelance projects &nbsp;•&nbsp; Welcome to my portfolio &nbsp;•&nbsp; Julius Bram – Full Stack Developer &nbsp;•&nbsp; Based in Rwanda &nbsp;•&nbsp; Available for freelance projects &nbsp;•&nbsp;</span>
    </div>
  </div>

  <!-- ── Navigation ── -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="#hero" class="nav-logo">JB<span class="dot">.</span></a>
      <ul class="nav-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ── Sections ── -->
  <main>
    <?php include 'heroSection.php'; ?>
    <?php include 'about.php'; ?>
    <?php include 'work.php'; ?>
    <?php include 'contact.php'; ?>
  </main>

  <!-- ── Footer ── -->
  <footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Julius Bram. Crafted with passion in Rwanda.</p>
  </footer>

  <!-- ── Scripts ── -->
  <script>
    // Sticky navbar shadow on scroll
    window.addEventListener('scroll', () => {
      document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 40);
    });

    // Hamburger toggle
    document.getElementById('navToggle').addEventListener('click', () => {
      document.querySelector('.nav-links').classList.toggle('open');
    });

    // Smooth close menu on link click (mobile)
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.querySelector('.nav-links').classList.remove('open');
      });
    });

    // Reveal sections on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('visible');
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>
</body>
</html><?php
// Main entry point – loads all sections via PHP include()
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Julius Bram – Full Stack Developer</title>
  <link rel="stylesheet" href="style.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- ── Scrolling News Ticker ── -->
  <div class="ticker-wrap">
    <div class="ticker-track">
      <span class="ticker-item">Welcome to my portfolio &nbsp;•&nbsp; Julius Bram – Full Stack Developer &nbsp;•&nbsp; Based in Rwanda &nbsp;•&nbsp; Available for freelance projects &nbsp;•&nbsp; Welcome to my portfolio &nbsp;•&nbsp; Julius Bram – Full Stack Developer &nbsp;•&nbsp; Based in Rwanda &nbsp;•&nbsp; Available for freelance projects &nbsp;•&nbsp;</span>
    </div>
  </div>

  <!-- ── Navigation ── -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="#hero" class="nav-logo">JB<span class="dot">.</span></a>
      <ul class="nav-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ── Sections ── -->
  <main>
    <?php include 'heroSection.php'; ?>
    <?php include 'about.php'; ?>
    <?php include 'work.php'; ?>
    <?php include 'contact.php'; ?>
  </main>

  <!-- ── Footer ── -->
  <footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Julius Bram. Crafted with passion in Rwanda.</p>
  </footer>

  <!-- ── Scripts ── -->
  <script>
    // Sticky navbar shadow on scroll
    window.addEventListener('scroll', () => {
      document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 40);
    });

    // Hamburger toggle
    document.getElementById('navToggle').addEventListener('click', () => {
      document.querySelector('.nav-links').classList.toggle('open');
    });

    // Smooth close menu on link click (mobile)
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.querySelector('.nav-links').classList.remove('open');
      });
    });

    // Reveal sections on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('visible');
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>
</body>
</html>