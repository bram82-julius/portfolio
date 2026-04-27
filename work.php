<!-- ══════════════════════════════════
     WORK SECTION
     ══════════════════════════════════ -->
<section id="work" class="work section-pad">
  <div class="container">

    <div class="section-label reveal">My Work</div>
    <h2 class="section-title reveal">Things I've<br /><span class="accent">built</span></h2>

    <p class="work-intro reveal">
      I've worked on web systems, websites, and mobile applications.
      Here are some of my projects — each one a chance to learn and grow.
    </p>

    <?php
      // Project data – add more projects here any time
      $projects = [
        [
          'title'    => 'Custom Web System',
          'category' => 'Web System',
          'icon'     => 'fa-solid fa-server',
          'color'    => 'card-blue',
          'desc'     => 'I build powerful, fully custom web systems tailored to any need — from data management and user authentication to admin dashboards and automated workflows.',
          'tags'     => ['PHP', 'MySQL', 'HTML', 'CSS'],
        ],
        [
          'title'    => 'Professional Website',
          'category' => 'Web Design',
          'icon'     => 'fa-solid fa-globe',
          'color'    => 'card-green',
          'desc'     => 'I design and develop clean, responsive websites for businesses, individuals, and organizations — focused on great user experience and modern aesthetics.',
          'tags'     => ['HTML', 'CSS', 'PHP'],
        ],
        [
          'title'    => 'Mobile Application',
          'category' => 'Mobile Dev',
          'icon'     => 'fa-solid fa-mobile-screen',
          'color'    => 'card-purple',
          'desc'     => 'I build functional mobile applications designed for real users — intuitive interfaces, smooth performance, and features that solve everyday problems.',
          'tags'     => ['Mobile', 'UI/UX'],
        ],
      ];
    ?>

    <div class="work-grid">
      <?php foreach ($projects as $index => $project): ?>
      <div class="project-card <?php echo $project['color']; ?> reveal" style="animation-delay: <?php echo $index * 0.1; ?>s">
        <div class="card-icon">
          <i class="<?php echo $project['icon']; ?>"></i>
        </div>
        <div class="card-category"><?php echo $project['category']; ?></div>
        <h3 class="card-title"><?php echo $project['title']; ?></h3>
        <p class="card-desc"><?php echo $project['desc']; ?></p>
        <div class="card-tags">
          <?php foreach ($project['tags'] as $tag): ?>
            <span class="tag"><?php echo $tag; ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>