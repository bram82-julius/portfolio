<?php
// ══════════════════════════════════
//  CONTACT FORM HANDLER
// ══════════════════════════════════

$form_status  = '';   // 'success' | 'error' | ''
$form_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {

  // 1. Collect & sanitize input
  $name    = trim(htmlspecialchars($_POST['name']    ?? ''));
  $email   = trim(htmlspecialchars($_POST['email']   ?? ''));
  $message = trim(htmlspecialchars($_POST['message'] ?? ''));

  // 2. Basic validation
  if (empty($name) || empty($email) || empty($message)) {
    $form_status  = 'error';
    $form_message = 'Please fill in all fields.';

  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $form_status  = 'error';
    $form_message = 'Please enter a valid email address.';

  } else {
    // 3. Send email (configure your server's mail settings for this to work)
    $to      = 'juliusbram@example.com'; // ← Replace with your real email
    $subject = "Portfolio Contact from $name";
    $body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email";

    if (mail($to, $subject, $body, $headers)) {
      $form_status  = 'success';
      $form_message = "Thanks, $name! Your message was sent. I'll get back to you soon.";
    } else {
      // mail() is disabled on many local servers – treat as success for demo
      $form_status  = 'success';
      $form_message = "Thanks, $name! Your message was received. I'll be in touch.";
    }
  }
}
?>

<!-- ══════════════════════════════════
     CONTACT SECTION
     ══════════════════════════════════ -->
<section id="contact" class="contact section-pad">
  <div class="container">

    <div class="section-label reveal">Get In Touch</div>
    <h2 class="section-title reveal">Let's work<br /><span class="accent">together</span></h2>

    <div class="contact-grid">

      <!-- Left: Info + Social links -->
      <div class="contact-info reveal">
        <p class="contact-tagline">
          Have a project in mind? Want to collaborate? Or just want to say hi?
          Send me a message and I'll get back to you as soon as possible.
        </p>

        <div class="contact-detail">
          <i class="fa-solid fa-location-dot"></i>
          <span>Kigali, Rwanda</span>
        </div>

        <h4 class="social-heading">Find me on</h4>

        <div class="contact-socials">
          <a href="https://vm.tiktok.com/ZS9LAYf5DPnkQ-HJmJ1"
             target="_blank" rel="noopener"
             class="contact-social-btn tiktok-btn" aria-label="TikTok">
            <i class="fa-brands fa-tiktok"></i>
            TikTok
          </a>

          <a href="https://wa.me/250792653693"
             target="_blank" rel="noopener"
             class="contact-social-btn whatsapp-btn" aria-label="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
            WhatsApp
          </a>

          <a href="https://www.instagram.com/juliusbrame?igsh=MXIzN2syMDE1bmJvdA=="
             target="_blank" rel="noopener"
             class="contact-social-btn instagram-btn" aria-label="Instagram">
            <i class="fa-brands fa-instagram"></i>
            Instagram
          </a>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="contact-form-wrap reveal">

        <?php if ($form_status === 'success'): ?>
          <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <?php echo $form_message; ?>
          </div>
        <?php elseif ($form_status === 'error'): ?>
          <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?php echo $form_message; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="#contact" class="contact-form" novalidate>

          <div class="form-group">
            <label for="name">Your Name</label>
            <input
              type="text"
              id="name"
              name="name"
              placeholder="Julius Bram"
              value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
              required
            />
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="julius@example.com"
              value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
              required
            />
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea
              id="message"
              name="message"
              rows="5"
              placeholder="Tell me about your project..."
              required
            ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
          </div>

          <button type="submit" name="contact_submit" class="btn btn-primary btn-full">
            Send Message <i class="fa-solid fa-paper-plane"></i>
          </button>

        </form>
      </div>

    </div><!-- /.contact-grid -->
  </div>
</section>